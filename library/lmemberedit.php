<?php
// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_institute";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['institute_id'])) {
    die("Error: Institute ID not found in session.");
}

$institute_id = $_SESSION['institute_id'];

// Fetch Member Details for Editing
if (isset($_GET['id'])) {
    $member_id = intval($_GET['id']);
    $sql = "SELECT * FROM library_member WHERE member_id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $member_id, $institute_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $member = $result->fetch_assoc();
    $stmt->close();

    if (!$member) {
        die("Member not found.");
    }
} else {
    die("Invalid request.");
}

// Handle Update Member Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_member'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $membership_type = trim($_POST['membership_type']);
    $status = trim($_POST['status']);

    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($membership_type) || empty($status)) {
        $_SESSION['error_message'] = "All fields are required.";
    } else {
        $sql = "UPDATE library_member SET name = ?, email = ?, phone = ?, address = ?, membership_type = ?, status = ? WHERE member_id = ? AND institute_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssii", $name, $email, $phone, $address, $membership_type, $status, $member_id, $institute_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Member updated successfully!";
            header("Location: library_members.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Failed to update member: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">
    <link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="librarycss.css">

    <style>
        .member-list {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.member-list h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #333;
}

.member-list form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.member-list input[type="text"],
.member-list input[type="email"],
.member-list textarea,
.member-list select {
    align-self: center;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    width: 40%;
    box-sizing: border-box;
}

.member-list textarea {
    resize: vertical;
    height: 70px;
}

.member-list select {
    appearance: none;
    background-color: white;
    cursor: pointer;
}

.member-list button[type="submit"] {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    background-color: #28a745;
    color: white;
    width: 40%;
    align-self: center;
    font-size: 16px;
    cursor: pointer;
}

.member-list button[type="submit"]:hover {
    background-color: #218838;
}

    </style>
</head>
<body>

<?php include '../dashboard/sidebar1.php'; ?>
<?php include '../dashboard/headerfooter1.php'; ?>
    <div class="container">
        <div class="button-group">
            <button id="bookBtn"> <a href="library_management.php">Book Details</a> </button>
            <button id="memberBtn" class="active"><a href="library_members.php">Member Details</a></button>
            <button id="issuedBtn"><a href="library_issued.php">Issued-Books Details</a></button>
        </div>
        <hr>

        <div class="member-list">
            <h2>Edit Member</h2>
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class='message success-message'><?= $_SESSION['success_message'] ?></div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class='message error-message'><?= $_SESSION['error_message'] ?></div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($member['name']) ?>" required>
                <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($member['email']) ?>" required>
                <input type="text" name="phone" placeholder="Phone" value="<?= htmlspecialchars($member['phone']) ?>" required>
                <textarea name="address" placeholder="Address" required><?= htmlspecialchars($member['address']) ?></textarea>
                <select name="membership_type" required>
                    <option value="Student" <?= $member['membership_type'] == 'Student' ? 'selected' : '' ?>>Student</option>
                    <option value="Staff" <?= $member['membership_type'] == 'Staff' ? 'selected' : '' ?>>Staff</option>
                    <option value="Faculty" <?= $member['membership_type'] == 'Faculty' ? 'selected' : '' ?>>Faculty</option>
                </select>
                <select name="status" required>
                    <option value="Active" <?= $member['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive" <?= $member['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
                <button type="submit" name="update_member">Update Member</button>
            </form>
        </div>
    </div>
</body>
</html>