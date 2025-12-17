<?php
session_start();

// Check if the user is logged in and has an institute ID
if (!isset($_SESSION['institute_id'])) {
    die("Unauthorized access!");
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $department = $_POST['department'];

    // Validate input (optional but recommended)
    if (empty($description) || empty($amount) || empty($date)) {
        $_SESSION['error_message'] = "Please fill in all required fields.";
        header("Location: finance_management.php");
        exit();
    }

    // Insert the new expense into the database
    $sql = "INSERT INTO expenses (description, amount, date, department, institute_id) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdssi", $description, $amount, $date, $department, $institute_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Expense added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding expense: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

// Redirect back to the finance management page
header("Location: finance_management.php");
exit();
?>