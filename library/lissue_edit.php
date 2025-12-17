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

// Fetch Issued Book Details for Editing
if (isset($_GET['id'])) {
    $issue_id = intval($_GET['id']);
    $sql = "SELECT IssuedBooks.id, IssuedBooks.member_id, IssuedBooks.book_id, IssuedBooks.issue_date, IssuedBooks.return_date 
            FROM IssuedBooks 
            WHERE IssuedBooks.id = ? AND IssuedBooks.institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $issue_id, $institute_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $issued_book = $result->fetch_assoc();
    $stmt->close();

    if (!$issued_book) {
        die("Issued book record not found.");
    }
} else {
    die("Invalid request.");
}

// Handle Update Issued Book Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_issued_book'])) {
    $member_id = intval($_POST['member_id']);
    $book_id = intval($_POST['book_id']);
    $issue_date = trim($_POST['issue_date']);
    $return_date = trim($_POST['return_date']);

    if (empty($member_id) || empty($book_id) || empty($issue_date)) {
        $_SESSION['error_message'] = "Member ID, Book ID, and Issue Date are required.";
    } else {
        $sql = "UPDATE IssuedBooks SET member_id = ?, book_id = ?, issue_date = ?, return_date = ? WHERE id = ? AND institute_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissii", $member_id, $book_id, $issue_date, $return_date, $issue_id, $institute_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Issued book record updated successfully!";
            header("Location: library_issued.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Failed to update issued book record: " . $stmt->error;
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
    <title>Edit Issued Book</title>
    <link rel="stylesheet" href="../dashboard/global1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="librarycss.css">
    <style>
        .issued {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.issued h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #333;
}

.issued form {
    display: flex;
    flex-direction: column;
    gap:2px;
}

.issued label {
    align-self: center;
    font-weight: 500;
    color: #555;
}

.issued select,
.issued input[type="date"],
.issued input[type="submit"] {
    
    align-self: center;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    width: 40%;
    box-sizing: border-box;
}

.issued input[type="submit"] {
    background-color: #28a745;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 16px;
}

.issued input[type="submit"]:hover {
    background-color: #218838;
}

.issued button[type="submit"] {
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

.issued button[type="submit"]:hover {
    background-color: #218838;
}

    </style>
</head>
<body>

<?php include '../dashboard/sidebar1.php'; ?>
<?php include '../dashboard/headerfooter1.php'; ?>
    <div class="container">
        <div class="button-group">
            <button id="bookBtn"><a href="library_management.php">Book Details</a></button>
            <button id="memberBtn"><a href="library_members.php">Member Details</a></button>
            <button id="issuedBtn" class="active"><a href="library_issued.php">Issued-Books Details</a></button>
        </div>
        <hr>

        <div class="issued">
            <h2>Edit Issued Book</h2>
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class='message success-message'><?= $_SESSION['success_message'] ?></div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class='message error-message'><?= $_SESSION['error_message'] ?></div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
            <form method="POST">
                <label for="member_id">Member</label>
                <select name="member_id" id="member_id" required>
                    <option value="" disabled>Select Member</option>
                    <?php
                    $sql = "SELECT member_id, name FROM library_member WHERE institute_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $institute_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    while ($row = $result->fetch_assoc()) {
                        $selected = ($row['member_id'] == $issued_book['member_id']) ? 'selected' : '';
                        echo "<option value='{$row['member_id']}' $selected>{$row['name']}</option>";
                    }
                    $stmt->close();
                    ?>
                </select><br>
                <label for="book_id">Book</label>
                <select name="book_id" id="book_id" required>
                    <option value="" disabled>Select Book</option>
                    <?php
                    $sql = "SELECT id, name FROM Books WHERE institute_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $institute_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    while ($row = $result->fetch_assoc()) {
                        $selected = ($row['id'] == $issued_book['book_id']) ? 'selected' : '';
                        echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
                    }
                    $stmt->close();
                    ?>
                </select><br>
                <label for="issue_date">Issue Date</label>
                <input type="date" name="issue_date" id="issue_date" value="<?= $issued_book['issue_date'] ?>" required><br>
                <label for="return_date">Return Date</label>
                <input type="date" name="return_date" id="return_date" value="<?= $issued_book['return_date'] ?>"><br>
                <button type="submit" name="update_issued_book">Update Issued Book</button>
            </form>
        </div>
    </div>
</body>
</html>