<?php
session_start();

// Check if the user is logged in and has an institute ID
if (!isset($_SESSION['institute_id'])) {
    header('Location: select.php');
    exit();
}

$institute_id = $_SESSION['institute_id'];

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_institute";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle course deletion
$id = $_GET['id'] ?? null;

if ($id) {
    // Delete the course from the database
    $sql = "DELETE FROM staff WHERE id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $id, $institute_id);

    if ($stmt->execute()) {
        echo "<script>
        alert('Course deleted successfully!');
        window.location.href = 'managestaff.php';
    </script>";
    exit();
    } else {
        $error_message = "Error deleting course: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

// Redirect back to the course list with a success or error message
header("Location: coursedetails.php?success=" . urlencode($success_message ?? '') . "&error=" . urlencode($error_message ?? ''));
exit();
?>