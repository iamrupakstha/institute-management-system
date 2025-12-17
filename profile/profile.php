<?php
// Start session at the very top
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

// Database connection
$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_institute";

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$errors = [];
$update_success = false;
$user = [];
$profile_image_path = '';

// Function to generate initials from username
function getInitials($name) {
    $initials = '';
    $words = preg_split('/\s+/', $name);
    
    foreach ($words as $word) {
        if (!empty($word)) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
    }
    
    return substr($initials, 0, 2);
}

// Get current user data
try {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT id, username, email, profile_image FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $user_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user === null) {
        throw new Exception("User not found");
    }
    
    // Set profile image path or default
    if (!empty($user['profile_image'])) {
        $profile_image_path = 'uploads/profile_images/' . $user['profile_image'];
        if (!file_exists($profile_image_path)) {
            $profile_image_path = '';
            $user['profile_image'] = '';
        }
    }
    
    $stmt->close();
} catch (Exception $e) {
    $errors['database'] = "Database error: " . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $new_username = $conn->real_escape_string($_POST['username'] ?? '');
        $new_email = $conn->real_escape_string($_POST['email'] ?? '');
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $is_altering = isset($_POST['is_altering']);
        
        // Handle file upload
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/profile_images/';
            
            if (!file_exists($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    throw new Exception("Failed to create upload directory");
                }
            }
            
            $file_ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (!in_array($file_ext, $allowed_ext)) {
                throw new Exception("Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.");
            }
            
            if ($_FILES['profile_image']['size'] > 2000000) { // 2MB limit
                throw new Exception("File size too large. Maximum 2MB allowed.");
            }
            
            // Generate unique filename
            $new_filename = 'user_' . $user_id . '_' . time() . '.' . $file_ext;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
                // Delete old image if it exists
                if (!empty($user['profile_image']) && file_exists($upload_dir . $user['profile_image'])) {
                    unlink($upload_dir . $user['profile_image']);
                }
                
                $user['profile_image'] = $new_filename;
                $profile_image_path = $upload_path;
            } else {
                throw new Exception("Failed to upload image.");
            }
        }

        // Only validate security fields if in alter mode
        if ($is_altering) {
            // Verify current password
            $check_password = "SELECT password FROM users WHERE id = ?";
            $stmt = $conn->prepare($check_password);
            
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            $stmt->bind_param("i", $user_id);
            
            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }
            
            $result = $stmt->get_result();
            $db_password = $result->fetch_assoc()['password'];
            
            if (!password_verify($current_password, $db_password)) {
                $errors['password'] = "Current password is incorrect.";
            }

            // Validate new password if provided
            if (!empty($new_password)) {
                if (strlen($new_password) < 6) {
                    $errors['password'] = "Password must be at least 6 characters.";
                } elseif ($new_password !== $confirm_password) {
                    $errors['password'] = "New passwords don't match.";
                }
            }
        }

        // Check username availability if changed
        if ($new_username !== $user['username']) {
            $check_username = "SELECT id FROM users WHERE username = ? AND id != ?";
            $stmt = $conn->prepare($check_username);
            
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            $stmt->bind_param("si", $new_username, $user_id);
            
            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }
            
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors['username'] = "Username is already taken.";
            }
        }

        // Check email availability if changed
        if ($new_email !== $user['email']) {
            $check_email = "SELECT id FROM users WHERE email = ? AND id != ?";
            $stmt = $conn->prepare($check_email);
            
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            $stmt->bind_param("si", $new_email, $user_id);
            
            if (!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }
            
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors['email'] = "Email is already registered.";
            }
        }

        // If no errors, update profile
        if (empty($errors)) {
            $update_fields = [];
            $params = [];
            $types = "";
            
            $update_fields[] = "username = ?";
            $update_fields[] = "email = ?";
            $params[] = $new_username;
            $params[] = $new_email;
            $types .= "ss";
            
            // Only update password if in alter mode and new password provided
            if ($is_altering && !empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                $update_fields[] = "password = ?";
                $params[] = $hashed_password;
                $types .= "s";
            }
            
            // Update profile image if changed
            if (isset($user['profile_image'])) {
                $update_fields[] = "profile_image = ?";
                $params[] = $user['profile_image'];
                $types .= "s";
            }
            
            $params[] = $user_id;
            $types .= "i";
            
            $sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = ?";
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            $stmt->bind_param($types, ...$params);
            
            if ($stmt->execute()) {
                $update_success = true;
                $_SESSION['username'] = $new_username;
                $_SESSION['profile_image'] = $user['profile_image'] ?? '';
                $user['username'] = $new_username;
                $user['email'] = $new_email;
                
                // Update profile image path for display
                if (isset($user['profile_image'])) {
                    $profile_image_path = 'uploads/profile_images/' . $user['profile_image'];
                }
            } else {
                throw new Exception("Error updating profile: " . $stmt->error);
            }
        }
    } catch (Exception $e) {
        $errors['general'] = $e->getMessage();
    }
}

$conn->close();

if ($update_success) {
    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        
        .profile-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        
        h1 i {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 15px;
            display: block;
        }
        
        .readonly-field {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }
        
        .error {
            color: #e74c3c;
            font-size: 0.875em;
            margin-top: 5px;
        }
        
        .success {
            color: #2ecc71;
            font-size: 0.875em;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #d5f5e3;
            border-radius: 4px;
            text-align: center;
        }
        
        .profile-image-container {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }
        
        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3498db;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .initials-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background-color: #3498db;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            margin: 0 auto;
            cursor: pointer;
            border: 3px solid #2980b9;
        }
        
        .profile-image-input {
            display: none;
        }
        
        .image-upload-text {
            margin-top: 10px;
            font-size: 0.9em;
            color: #7f8c8d;
            display: none;
        }
        
        .alter-mode .image-upload-text {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .action-buttons {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        #securityFields {
            display: none;
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border-left: 4px solid #3498db;
        }
        
        #securityFields h3 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .alter-mode #securityFields {
            display: block;
        }
    </style>
</head>
<body>

<?php include '../institute/headerfooter1.php'; ?>


<div class="profile-container <?= isset($_POST['is_altering']) ? 'alter-mode' : '' ?>">
    <h1><i class="bi bi-person-circle"></i>My Profile</h1>
    
    <?php if (!empty($errors['general'])): ?>
        <div class="error"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>
    
    <?php if (!empty($errors['database'])): ?>
        <div class="error"><?= htmlspecialchars($errors['database']) ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <form method="POST" id="profileForm" enctype="multipart/form-data">
        <input type="hidden" name="is_altering" id="isAltering" value="0">
        <input type="hidden" name="MAX_FILE_SIZE" value="2000000">
        
        <div class="profile-image-container">
            <label for="profile_image">
                <?php if (!empty($user['profile_image']) && file_exists('uploads/profile_images/' . $user['profile_image'])): ?>
                    <img src="uploads/profile_images/<?= htmlspecialchars($user['profile_image']) ?>" 
                         alt="Profile Image" 
                         class="profile-image" 
                         id="profileImagePreview">
                <?php else: ?>
                    <div class="initials-avatar" id="initialsAvatar">
                        <?= getInitials($user['username'] ?? '') ?>
                    </div>
                <?php endif; ?>
                <input type="file" id="profile_image" name="profile_image" class="profile-image-input" accept="image/*">
                <div class="image-upload-text">Click to change profile image</div>
            </label>
            <?php if (!empty($errors['image'])): ?>
                <span class="error"><?= htmlspecialchars($errors['image']) ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" 
                   value="<?= htmlspecialchars($user['username'] ?? '') ?>" 
                   required 
                   class="<?= isset($_POST['is_altering']) ? '' : 'readonly-field' ?>" 
                   <?= isset($_POST['is_altering']) ? '' : 'readonly' ?>>
            <?php if (!empty($errors['username'])): ?>
                <span class="error"><?= htmlspecialchars($errors['username']) ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" 
                   value="<?= htmlspecialchars($user['email'] ?? '') ?>" 
                   required 
                   class="<?= isset($_POST['is_altering']) ? '' : 'readonly-field' ?>" 
                   <?= isset($_POST['is_altering']) ? '' : 'readonly' ?>>
            <?php if (!empty($errors['email'])): ?>
                <span class="error"><?= htmlspecialchars($errors['email']) ?></span>
            <?php endif; ?>
        </div>
        
        <div id="securityFields">
            <h3>Security Settings</h3>
            
            <div class="form-group">
                <label>Current Password:</label>
                <input type="password" name="current_password" required>
                <?php if (!empty($errors['password'])): ?>
                    <span class="error"><?= htmlspecialchars($errors['password']) ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>New Password (leave blank to keep current):</label>
                <input type="password" name="new_password">
            </div>
            
            <div class="form-group">
                <label>Confirm New Password:</label>
                <input type="password" name="confirm_password">
            </div>
        </div>
        
        <div class="action-buttons">
            <?php if (isset($_POST['is_altering'])): ?>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Save Changes
                </button>
                <button type="button" class="btn btn-danger" onclick="cancelAlter()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
            <?php else: ?>
                <button type="button" class="btn btn-secondary" onclick="enableAlter()">
                    <i class="bi bi-pencil"></i> Edit Profile
                </button>
                <a href="../login/select_institute.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back 
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
    function enableAlter() {
        document.getElementById('isAltering').value = "1";
        document.getElementById('securityFields').style.display = 'block';
        document.querySelector('.profile-container').classList.add('alter-mode');
        
        // Enable all readonly fields
        const readonlyFields = document.querySelectorAll('.readonly-field');
        readonlyFields.forEach(field => {
            field.readOnly = false;
            field.classList.remove('readonly-field');
        });
        
        // Change buttons
        document.querySelector('.action-buttons').innerHTML = `
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save Changes
            </button>
            <button type="button" class="btn btn-danger" onclick="cancelAlter()">
                <i class="bi bi-x-circle"></i> Cancel
            </button>
        `;
    }
    
    function cancelAlter() {
        // Reload the page to reset all changes
        window.location.reload();
    }
    
    // Show image preview when file selected
    document.getElementById('profile_image').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('profileImagePreview');
                const initials = document.getElementById('initialsAvatar');
                
                if (preview) {
                    preview.src = e.target.result;
                } else if (initials) {
                    initials.style.display = 'none';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'profile-image';
                    img.id = 'profileImagePreview';
                    img.alt = 'Profile Image';
                    initials.parentNode.insertBefore(img, initials.nextSibling);
                }
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
    
    // Show security fields if there were errors
    <?php if (isset($_POST['is_altering'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            enableAlter();
        });
    <?php endif; ?>
</script>
</body>
</html>