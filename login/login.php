<?php
session_start();

// Database connection
$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'my_institute';

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if it's a user login
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Fetch user from database
    $sql = "SELECT id, username, password, status FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            if ($user['status'] === 'allowed') {
                $_SESSION['user_id'] = $user['id'];
                header("Location: select_institute.php"); // Redirect to user dashboard
                exit();
            } else {
                header("Location: login1.php?error=Your account is blocked. Please contact the admin.");
                exit();
            }
        }
    }
    // Invalid credentials
    header("Location: login1.php?error=Invalid username or password.");
    exit();
}

// Check if it's an admin login
if (isset($_POST['admin_username']) && isset($_POST['admin_password'])) {
    $admin_username = "admin";
    $admin_password = "admin123";

    if ($_POST['admin_username'] === $admin_username && $_POST['admin_password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_login.php?message=Login Successfulll"); // Redirect to the admin dashboard
        exit();
    } else {
        header("Location: login1.php?error=Invalid username or password.");
        exit();
        
    }
}

// Close the connection
$conn->close();
?>
