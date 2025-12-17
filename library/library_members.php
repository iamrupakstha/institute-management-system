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

// Handle Add Member Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_member'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $membership_type = trim($_POST['membership_type']);
    $status = trim($_POST['status']);

    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($membership_type) || empty($status)) {
        $_SESSION['error_message'] = "All fields are required.";
    } else {
        $sql = "INSERT INTO library_member (name, email, phone, address, membership_type, status, institute_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $name, $email, $phone, $address, $membership_type, $status, $institute_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Member added successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to add member: " . $stmt->error;
        }
        $stmt->close();
    }
    header("Location: library_members.php");
    exit();
}

// Handle Delete Member
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $sql = "DELETE FROM library_member WHERE member_id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $institute_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Member deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to delete member: " . $stmt->error;
    }
    $stmt->close();
    header("Location: library_members.php");
    exit();
}

// Fetch Members with Search Filter
$sql = "SELECT * FROM library_member 
        WHERE institute_id = ? 
        AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $institute_id, $search, $search, $search, $search);
$search = "%" . (isset($_GET['search']) ? $_GET['search'] : "") . "%";
$stmt->execute();
$result = $stmt->get_result();
$members = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">

<link rel="stylesheet" href="librarycss.css">
</head>
<style>
    .overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}

.overlay-content {
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    position: relative;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
}

.overlay-content span {
    position: absolute;
    top: 5px;
    right: 15px;
    font-size: 50px;
    cursor: pointer;
    color: red;
    transition: color 0.3s;

}

.overlay-content span:hover {
    color:darkred;
}

.overlay-content h3 {
    margin-top: 0;
    margin-bottom: 20px;
    text-align: center;
    color: #333;
}

.overlay-content form {
    display: grid;
    gap: 15px;
}

.overlay-content input,
.overlay-content textarea,
.overlay-content select {
    width: 100%;
    padding: 5px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

.overlay-content textarea {
    min-height: 100px;
    resize: vertical;
}

.overlay-content button[type="submit"] {
    background-color: #2196F3;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.overlay-content button[type="submit"]:hover {
    background-color: #0b7dda;
}
</style>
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
    <h2>Library Members</h2>
    <form method="GET" action="" class="search">
            <input type="text" id="searchInput" name="search" placeholder="Search by name or author">
            <button type="submit" class="searchbtn"><i class="bi bi-search"></i></button>

        </form>

    </form>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class='message success-message'><?= $_SESSION['success_message'] ?></div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class='message error-message'><?= $_SESSION['error_message'] ?></div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
    <button onclick="openMemberOverlay()" class="add-btn">+ Add Member</button>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Membership Type</th>
                <th>Join Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
       
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">No library member  found</td>
                    </tr>
                    <?php else: ?>
            <?php foreach ($members as $member): ?>
                <tr>
                    <td><?= $member['member_id'] ?></td>
                    <td><?= htmlspecialchars($member['name']) ?></td>
                    <td><?= htmlspecialchars($member['email']) ?></td>
                    <td><?= htmlspecialchars($member['phone']) ?></td>
                    <td><?= htmlspecialchars($member['address']) ?></td>
                    <td><?= htmlspecialchars($member['membership_type']) ?></td>
                    <td><?= htmlspecialchars($member['join_date']) ?></td>
                    <td><?= htmlspecialchars($member['status']) ?></td>
                    <td>
                        <a href="lmemberedit.php?id=<?= $member['member_id'] ?>"> <i class='fas fa-edit'></i></a>
                        <a href="?delete_id=<?= $member['member_id'] ?>" onclick="return confirm('Are you sure?');"><i class='fas fa-trash-alt'></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="memberOverlay" class="overlay">
    <div class="overlay-content">
        <span onclick="closeMemberOverlay()">×</span>
        <h3>Add Member</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <textarea name="address" placeholder="Address" required></textarea>
            <select name="membership_type" required>
                <option value="Student">Student</option>
                <option value="Staff">Staff</option>
                <option value="Faculty">Teacher</option>
                <option value="Faculty">Other</option>

            </select>
            <select name="status" required>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
            <button type="submit" name="add_member">Save</button>
        </form>
    </div>
</div>
<script>
    function openMemberOverlay() {
        document.getElementById("memberOverlay").style.display = "block";
    }
    function closeMemberOverlay() {
        document.getElementById("memberOverlay").style.display = "none";
    }
</script>
    
    
<script>
        function openIssueOverlay() {
            document.getElementById("issueOverlay").style.display = "block";
        }

        function closeIssueOverlay() {
            document.getElementById("issueOverlay").style.display = "none";
        }
    </script>
</body>
</html>