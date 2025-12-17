<?php
session_start();
if (!isset($_SESSION['institute_id'])) {
    die("Unauthorized access!");
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_institute";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$full_name = $_POST['full_name'];
$fee_type = $_POST['fee_type'];
$amount = $_POST['amount'];
$due_date = $_POST['due_date'];
$institute_id = $_SESSION['institute_id'];

$sql = "INSERT INTO fees (full_name, fee_type, amount, due_date, institute_id) 
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdsi", $full_name, $fee_type, $amount, $due_date, $institute_id);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Fee added successfully!";
} else {
    $_SESSION['error_message'] = "Error adding fee: " . $stmt->error;
}

$stmt->close();
$conn->close();

header("Location: finance_management.php");
exit();
?>