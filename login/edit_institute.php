<?php
// MUST be the first thing in the file
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_institute";

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login1.php");
    exit();
}

// Check if institute ID is provided and valid
if (!isset($_GET['edit']) || !is_numeric($_GET['edit'])) {
    header("Location: ../login/select_institute.php");
    exit();
}

$institute_id = (int)$_GET['edit'];
$user_id = $_SESSION['user_id'];

// Verify user owns this institute
$stmt = $conn->prepare("SELECT id, institute_name FROM institute_details WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $institute_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "You don't have permission to edit this institute or it doesn't exist.";
    header("Location: ../login/select_institute.php");
    exit();
}

$institute = $result->fetch_assoc();

// Handle password verification form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['password'])) {
        $error = "Please enter your password";
    } else {
        $password = $_POST['password'];
        
        // Get stored password hash
        $stmt = $conn->prepare("SELECT * FROM institute_details WHERE id = ?");
        $stmt->bind_param("i", $institute_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $institute_data = $result->fetch_assoc();
        
        if (password_verify($password, $institute_data['password'])) {
            // Password correct - store in session and redirect
            $_SESSION['edit_institute'] = $institute_data;
            $_SESSION['edit_institute_id'] = $institute_id;
            header("Location: edit_instituteform.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Password - <?php echo htmlspecialchars($institute['institute_name']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 35px;
            cursor: pointer;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0069d9;
        }
        .cancel {
            background-color: #6c757d;
            color: white;
            margin-left: 10px;
        }
        .cancel:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
<?php include '../institute/headerfooter1.php'; ?>
<div class="container">
    <h2>Verify Password for <?php echo htmlspecialchars($institute['institute_name']); ?></h2>
    <p>Please enter the password for this institute to edit its details.</p>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group password-container">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <i class="bi bi-eye-slash toggle-password" onclick="togglePassword()"></i>
        </div>
        <button type="submit" class="btn btn-primary">Verify</button>
        <a href="../login/select_institute.php" class="btn cancel">Cancel</a>
    </form>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const icon = document.querySelector('.toggle-password');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    }
</script>

</body>
</html>