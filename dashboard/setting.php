<?php
// Start the session
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login1.php");
    exit();
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/select_institute.php");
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

// Function to sanitize output data
function sanitizeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Fetch institute details for the logged-in user
$instituteDetails = [];
$sql = "SELECT * FROM institute_details WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $instituteDetails = $result->fetch_assoc();
}



// Rest of your existing code...
// Initialize variables
$errors = [];
$update_success = false;
$user = [];

// Get current user data
$user_id = $_SESSION['user_id'];
$sql = "SELECT id, username, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = $conn->real_escape_string($_POST['username'] ?? '');
    $new_email = $conn->real_escape_string($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $is_altering = isset($_POST['is_altering']);

    // Only validate security fields if in alter mode
    if ($is_altering) {
        // Verify current password
        $check_password = "SELECT password FROM users WHERE id = ?";
        $stmt = $conn->prepare($check_password);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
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

    // Check username availability
    if ($new_username !== $user['username']) {
        $check_username = "SELECT id FROM users WHERE username = ? AND id != ?";
        $stmt = $conn->prepare($check_username);
        $stmt->bind_param("si", $new_username, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors['username'] = "Username is already taken.";
        }
    }

    // Check email availability
    if ($new_email !== $user['email']) {
        $check_email = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = $conn->prepare($check_email);
        $stmt->bind_param("si", $new_email, $user_id);
        $stmt->execute();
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
        
        $params[] = $user_id;
        $types .= "i";
        
        $sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            $update_success = true;
            $_SESSION['username'] = $new_username;
            $user['username'] = $new_username;
            $user['email'] = $new_email;
        } else {
            $errors['general'] = "Error updating profile: " . $stmt->error;
        }
    }
}


if ($update_success) {
    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: ../dashboard/dashboard1.php");
    exit();
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute Settings</title>
    <link rel="stylesheet" href="global1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   
    <style>
        
       
            .container {
                height:640px;
    width: 79%;
    max-width: 79%;
    margin-left: 305px;
    margin-top: 10px;
    background-color: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    position: relative; /* For positioning the back button */
    overflow: scroll;

}



.profile-container {
    
    max-width:775px;
    margin: 0 auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h1 {
    margin-top: 0;
    font-size: 2rem;
    text-align: center;
    margin-bottom: 2rem;
    color: #333;
}

h1 i {
    font-size: 3rem;
    color: #007bff; /* Bootstrap primary color */
    margin-bottom: 0.5rem;
}
.form-group {
    margin-bottom: 15px;
}
label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}
input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
}
.error {
    color: red;
    font-size: 0.9em;
    margin-top: 5px;
}
.success {
    color: green;
    margin-bottom: 15px;
}
.btn {
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    margin-right: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-primary {
    background-color: #4CAF50;
    color: white;
}
.btn-primary:hover {
    background-color: #45a049;
}
.btn-secondary {
    background-color:#007bff;
    color: white;
}
.btn-secondary:hover {
    background-color: green;
}
.btn-danger {
    background-color: #dc3545;
    color: white;
}
.btn-danger:hover {
    background-color: #c82333;
}
.action-buttons {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}
.security-fields {
    display: none;
    margin-top: 20px;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 5px;
    border: 1px solid #ddd;
}
.readonly-field {
    background-color: #f5f5f5;
    cursor: not-allowed;
}

        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 5px;
        }
        .institute-info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }
        .logo-section {
            height: 100px;
            width: 100px;
            border-radius: 50%;
            border:2px solid rgb(25, 34, 45);
            overflow: hidden;
        }
        .logo-section img {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
        }
        .details-section {
            flex: 1;
            min-width: 300px;
        }
        .section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 4px;
        }
        .section h2 {
            margin-top: 0;
            color: #444;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            min-width: 150px;
            color: #555;
        }
        .info-value {
            flex: 1;
        }
        .edit-btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
        }
        .edit-btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
<?php 
include 'sidebar1.php';
include 'headerfooter1.php'; 
?>
    <div class="container">
        <div class="profile-container">
            <h1><i class="fas fa-cog"></i></h1>
        <h1>Institute Settings</h1>
        <hr>
        
        <?php if (!empty($instituteDetails)): ?>
            <div class="institute-info">
                <div class="logo-section">
                    <img src="<?php echo htmlspecialchars($logo_path); ?>" 
             alt="Institute Logo" 
             style="height: 100px; width: 100px; object-fit: contain;"
             onerror="this.onerror=null; this.src='../assets/images/default_logo.jpg'">
                </div>
                <div class="details-section">
                    <h2><?php echo sanitizeOutput($instituteDetails['institute_name']); ?></h2>
                    <div class="info-row">
                        <div class="info-label">Institute Type:</div>
                        <div class="info-value"><?php echo sanitizeOutput($instituteDetails['institute_type']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Established Date:</div>
                        <div class="info-value"><?php echo sanitizeOutput($instituteDetails['established_date']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Joined Date:</div>
                        <div class="info-value"><?php echo sanitizeOutput($instituteDetails['join_date']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Location:</div>
                        <div class="info-value">
                            <?php echo sanitizeOutput($instituteDetails['location_tole']) . ', ' . 
                                 sanitizeOutput($instituteDetails['location_city']) . ', ' . 
                                 sanitizeOutput($instituteDetails['location_country']); ?>
                        </div>
                    </div>
                  <a href="../login/edit_institute.php?institute_id=<?php echo $instituteDetails['id']; ?>" class="edit-btn">
                            Edit Institute Info</a>   
                            </div>
            </div>
            
           
            
        <?php else: ?>
            <div class="alert alert-info">
                <p>No institute details found. Please complete your institute registration.</p>
                <a href="../institute/institutes.php.php" class="btn btn-primary">Register Institute</a>
            </div>
        <?php endif; ?>
    

</div>


       
<div class="profile-container">
    <h1><i class="bi bi-person-circle"></i> <br>My Profile</h1>
    <hr>
    
    <?php if (!empty($errors['general'])): ?>
        <div class="error"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <form method="POST" id="profileForm">
        <input type="hidden" name="is_altering" id="isAltering" value="0">
        
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required class="<?= isset($_POST['is_altering']) ? '' : 'readonly-field' ?>" <?= isset($_POST['is_altering']) ? '' : 'readonly' ?>>
            <?php if (!empty($errors['username'])): ?>
                <span class="error"><?= htmlspecialchars($errors['username']) ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required class="<?= isset($_POST['is_altering']) ? '' : 'readonly-field' ?>" <?= isset($_POST['is_altering']) ? '' : 'readonly' ?>>
            <?php if (!empty($errors['email'])): ?>
                <span class="error"><?= htmlspecialchars($errors['email']) ?></span>
            <?php endif; ?>
        </div>
        
        <div id="securityFields" style="display: none;">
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
                    <i class="bi bi-pencil"></i> Alter Details
                </button>
               
            <?php endif; ?>
        </div>
    </form>
</div>
</div>
<script>
    function enableAlter() {
        document.getElementById('isAltering').value = "1";
        document.getElementById('securityFields').style.display = 'block';
        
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
    document.getElementById('isAltering').value = "0";
    document.getElementById('securityFields').style.display = 'none';
    
    // Reset all form fields
    const form = document.getElementById('profileForm');
    form.reset();
    
    // Make fields readonly again
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"]');
    inputs.forEach(input => {
        input.readOnly = true;
        input.classList.add('readonly-field');
    });
    
    // Clear password fields
    document.querySelector('input[name="current_password"]').value = '';
    document.querySelector('input[name="new_password"]').value = '';
    document.querySelector('input[name="confirm_password"]').value = '';
    
    // Change buttons back
    document.querySelector('.action-buttons').innerHTML = `
        <button type="button" class="btn btn-secondary" onclick="enableAlter()">
            <i class="bi bi-pencil"></i> Alter Details
        </button>
        
    `;
    
    // Clear any error messages
    document.querySelectorAll('.error').forEach(el => el.textContent = '');
}


    // Show security fields if there were errors
    <?php if (isset($_POST['is_altering'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            enableAlter();
        });
    <?php endif; ?>
</script>
</body>
</html>