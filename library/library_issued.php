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
    die(json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]));
}

if (!isset($_SESSION['institute_id'])) {
    die("Error: Institute ID not found in session.");
}

$institute_id = $_SESSION['institute_id'];

// Handle Issue Book Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['issue_book'])) {
    $member_id = intval($_POST['member_id']);
    $book_id = intval($_POST['book_id']);
    $issue_date = trim($_POST['issue_date']);
    $return_date = trim($_POST['return_date']);
    $institute_id = intval($_POST['institute_id']);

    // Validate required fields
    if (empty($member_id) || empty($book_id) || empty($issue_date)) {
        $_SESSION['error_message'] = "Member ID, Book ID, and Issue Date are required.";
        header("Location: library_issued.php");
        exit();
    }

    // Check if member_id exists in library_member
    $sql = "SELECT member_id FROM library_member WHERE member_id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $member_id, $institute_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows == 0) {
        $_SESSION['error_message'] = "Invalid Member ID.";
        header("Location: library_issued.php");
        exit();
    }

    // Check if book_id exists in Books
    $sql = "SELECT id FROM Books WHERE id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $book_id, $institute_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows == 0) {
        $_SESSION['error_message'] = "Invalid Book ID: $book_id";
        header("Location: library_issued.php");
        exit();
    }

    // Insert into IssuedBooks table
    $sql = "INSERT INTO IssuedBooks (member_id, book_id, issue_date, return_date, institute_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissi", $member_id, $book_id, $issue_date, $return_date, $institute_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Book issued successfully!";
    } else {
        $_SESSION['error_message'] = "Error issuing book: " . $stmt->error;
    }

    $stmt->close();
    header("Location: library_issued.php");
    exit();
}




// Fetch issued books
$sql = "SELECT IssuedBooks.id, library_member.name AS member_name, Books.name AS book_name, IssuedBooks.issue_date, IssuedBooks.return_date 
        FROM IssuedBooks 
        JOIN library_member ON IssuedBooks.member_id = library_member.member_id 
        JOIN Books ON IssuedBooks.book_id = Books.id 
        WHERE IssuedBooks.institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();
$issued_books = $result->fetch_all(MYSQLI_ASSOC);




//delete
// Handle Delete Issued Book
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $sql = "DELETE FROM IssuedBooks WHERE id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $institute_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Issued book record deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to delete issued book record: " . $stmt->error;
    }
    $stmt->close();
    header("Location: library_issued.php");
    exit();
}
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issued Books</title>
    <link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="librarycss.css">
    <style>
       /* Overlay background */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 1000;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Overlay content box */
.overlay-content {
    background: #fff;
    padding: 30px 40px;
    border-radius: 16px;
    width: 60%;
    max-width: 500px;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    position: relative;
    animation: fadeIn 0.3s ease-in-out;
}

/* Fade in animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Close button */
.close-btn {
    position: absolute;
    top: 5px;
    right: 15px;
    font-size: 50px;
    cursor: pointer;
    color: red;
    transition: color 0.3s;
}


.close-btn:hover {
    color: darkred;
}

/* Form styling */
form label {
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

form input[type="date"],
form select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

form input[type="date"]:focus,
form select:focus {
    border-color: #3498db;
    outline: none;
}

/* Submit button */
.submit {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.submit:hover {
    background: #2980b9;
}

/* Heading */
.overlay-content h3 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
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

        <div id="issuedSection" class="issued" style="display: flex;">
            <div class="issued">
                <h2>Issued Books</h2>
                <?php
                if (isset($_SESSION['success_message'])) {
                    echo "<div class='message success-message'>" . $_SESSION['success_message'] . "</div>";
                    unset($_SESSION['success_message']);
                }
                if (isset($_SESSION['error_message'])) {
                    echo "<div class='message error-message'>" . $_SESSION['error_message'] . "</div>";
                    unset($_SESSION['error_message']);
                }
                ?>
                <button class="add-btn" onclick="openIssueOverlay()">+ Issue Book</button>
                <table>
                    <thead>
                        <tr>
                            <th>Issue ID</th>
                            <th>Member Name</th>
                            <th>Book Name</th>
                            <th>Issue Date</th>
                            <th>Return Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($issued_books)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No issued books found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($issued_books as $issue): ?>
                                <tr>
                                    <td><?= $issue['id'] ?></td>
                                    <td><?= htmlspecialchars($issue['member_name']) ?></td>
                                    <td><?= htmlspecialchars($issue['book_name']) ?></td>
                                    <td><?= $issue['issue_date'] ?></td>
                                    <td><?= $issue['return_date'] ?? 'Not returned' ?></td>
                                    <td>
                                    <a href="lissue_edit.php?id=<?= $issue['id'] ?>" class="action-btn edit-btn"><i class="fas fa-edit"></i></a>
                                    <a href="?delete_id=<?= $issue['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this record?');"><i class="fas fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Overlay for Issuing Books -->
        <div id="issueOverlay" class="overlay">
            <div class="overlay-content">
                <span class="close-btn" onclick="closeIssueOverlay()">×</span>
                <h3>Issue Book</h3>
                <form action="" method="POST">
                    <input type="hidden" name="issue_book" value="1">
                    <input type="hidden" name="institute_id" value="<?= $institute_id ?>">
                    <label for="member_id">Member</label>
                    <select name="member_id" id="member_id" required>
                        <option value="" disabled selected>Select Member</option>
                        <?php
                        $sql = "SELECT member_id, name FROM library_member WHERE institute_id = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $institute_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['member_id']}'>{$row['name']}</option>";
                        }
                        $stmt->close();
                        ?>
                    </select><br>
                    <label for="book_id">Book</label>
                    <select name="book_id" id="book_id" required>
                        <option value="" disabled selected>Select Book</option>
                        <?php
                        $sql = "SELECT id, name FROM Books WHERE institute_id = ? AND available > 0";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $institute_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>{$row['name']}</option>";
                        }
                        $stmt->close();
                        ?>
                    </select><br>
                    <label for="issue_date">Issue Date</label>
                    <input type="date" name="issue_date" id="issue_date" required><br>
                    <label for="return_date">Return Date</label>
                    <input type="date" name="return_date" id="return_date"><br>
                    <input type="submit" value="Issue Book" class="submit">
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateReturnStatus(selectElement) {
            const issueId = selectElement.getAttribute('data-issue-id');
            const status = selectElement.value;

            fetch('update_return_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    issue_id: issueId,
                    status: status,
                }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Status updated successfully!");
                    location.reload(); // Refresh the page to reflect the changes
                } else {
                    alert("Error updating status: " + data.message);
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert("An error occurred while updating the status.");
            });
        }

        function openIssueOverlay() {
            document.getElementById("issueOverlay").style.display = "block";
        }

        function closeIssueOverlay() {
            document.getElementById("issueOverlay").style.display = "none";
        }
    </script>
</body>
</html>

    