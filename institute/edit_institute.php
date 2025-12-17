<?php
require_once 'db_connection.php'; // Your database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

// Check if institute ID is provided
if (!isset($_GET['institute_id'])) {
    header("Location: institute.php");
    exit();
}

$institute_id = $_GET['institute_id'];
$user_id = $_SESSION['user_id'];

// Verify user owns this institute
$stmt = $conn->prepare("SELECT id FROM institute_details WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $institute_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("You don't have permission to edit this institute.");
}

// Handle password verification form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    
    // Get stored password hash
    $stmt = $conn->prepare("SELECT password FROM institute_details WHERE id = ?");
    $stmt->bind_param("i", $institute_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $institute = $result->fetch_assoc();
    
    if (password_verify($password, $institute['password'])) {
        // Password correct - redirect to edit form with institute data
        $_SESSION['edit_institute_id'] = $institute_id;
        header("Location: edit_institute_form.php");
        exit();
    } else {
        $error = "Incorrect password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Verify Password</h2>
        <p>Please enter the password for this institute to edit its details.</p>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Verify</button>
            <a href="dashboard.php" class="btn cancel">Cancel</a>
        </form>
    </div>
</body>
</html>