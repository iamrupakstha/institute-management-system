<?php
session_start();
// At the top after session_start()
$_SESSION['old_username'] = $_POST['username'] ?? '';
$_SESSION['old_email'] = $_POST['email'] ?? '';

// After successful registration or when showing errors
header("Location: login1.php#register");
// Database configuration
$host = "localhost";
$dbname = "my_institute";
$user = "root";
$pass = "";

// Establish database connection
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    $_SESSION['register_message'] = "❌ Database connection failed! Please try again later.";
    $_SESSION['register_success'] = false;
    header("Location: login1.php#register");
    exit();
}

// Process registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize and validate inputs
    $username = trim($conn->real_escape_string($_POST['username'] ?? ''));
    $email = trim($conn->real_escape_string($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $errors = [];

    // Validate username
    if (empty($username)) {
    $errors[] = "Username is required";
} elseif (strlen($username) < 3 || strlen($username) > 30) {
    $errors[] = "Username must be 3-30 characters";
} elseif (!preg_match('/^[a-zA-Z0-9_ ]+$/', $username)) {
    $errors[] = "Username can only contain letters, numbers, underscores, and spaces";
}
    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    // Check for existing user
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errors[] = "Email or username already exists";
        }
        $stmt->close();
    }

    // Process registration if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, status) VALUES (?, ?, ?, 'allowed')");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $_SESSION['register_message'] = "✅ Registration successful! You can now login.";
            $_SESSION['register_success'] = true;
            
            // Store form data in session to repopulate on error
            $_SESSION['old_username'] = $username;
            $_SESSION['old_email'] = $email;
        } else {
            $_SESSION['register_message'] = "❌ Registration failed. Please try again.";
            $_SESSION['register_success'] = false;
        }
        $stmt->close();
    } else {
        $_SESSION['register_message'] = "❌ " . implode("<br>", $errors);
        $_SESSION['register_success'] = false;
        $_SESSION['old_username'] = $username;
        $_SESSION['old_email'] = $email;
    }
    
    header("Location: login1.php#register");
    exit();
}

// If not a POST request, redirect
header("Location: login1.php");
exit();
?>