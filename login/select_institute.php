<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

// Database connection
$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_institute";

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = "";
$success_message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        // Handle delete action
        if ($_POST['action'] === 'delete' && isset($_POST['institute_id'])) {
            $institute_id = $_POST['institute_id'];
            
            // Verify institute belongs to user
            $sql = "SELECT * FROM institute_details WHERE id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $institute_id, $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Start transaction
                $conn->begin_transaction();
                
                try {
                    // Delete related records first
                    $tables = ['addcourses', 'students', 'staff', 'Books'];
                    foreach ($tables as $table) {
                        $delete_sql = "DELETE FROM $table WHERE institute_id = ?";
                        $delete_stmt = $conn->prepare($delete_sql);
                        $delete_stmt->bind_param("i", $institute_id);
                        $delete_stmt->execute();
                        $delete_stmt->close();
                    }
                    
                    // Delete institute
                    $delete_sql = "DELETE FROM institute_details WHERE id = ?";
                    $delete_stmt = $conn->prepare($delete_sql);
                    $delete_stmt->bind_param("i", $institute_id);
                    
                    if ($delete_stmt->execute()) {
                        $conn->commit();
                        $success_message = "Institute deleted successfully!";
                        
                        // Clear session if deleting current institute
                        if (isset($_SESSION['institute_id']) && $_SESSION['institute_id'] == $institute_id) {
                            unset($_SESSION['institute_id']);
                            unset($_SESSION['institute_name']);
                            // Clear other institute session vars
                        }
                    }
                    $delete_stmt->close();
                } catch (Exception $e) {
                    $conn->rollback();
                    $error_message = "Error deleting institute: " . $e->getMessage();
                }
            } else {
                $error_message = "Institute not found or no permission!";
            }
        }
    } else {
        // Handle institute selection
        $selected_id = $_POST['selected_rows'][0] ?? null;
        $password = $_POST['password'];

        if ($selected_id && $password) {
            $sql = "SELECT * FROM institute_details WHERE id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $selected_id, $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                if (password_verify($password, $row['password'])) {
                    // Set image paths with proper structure
                    $base_path = "../institute/uploads/";
                    
                    // Handle logo
                    $logo_path = $base_path . basename($row['logo_path']);
                    if (!file_exists($logo_path)) {
                        $logo_path = "../assets/images/default_logo.jpg";
                    }
                    
                    // Handle founder photo
                    $founder_photo = $base_path . basename($row['founder_photo']);
                    if (!file_exists($founder_photo)) {
                        $founder_photo = "../assets/images/default_founder.jpg";
                    }
                    
                    // Set session variables
                    $_SESSION['institute_id'] = $row['id'];
                    $_SESSION['institute_name'] = $row['institute_name'];
                    $_SESSION['logo_path'] = $logo_path;
                    $_SESSION['founder_photo'] = $founder_photo;
                    $_SESSION['founder_name'] = $row['founder_name'];
                    $_SESSION['about_institute'] = $row['about_institute'];

                    header('Location: ../dashboard/dashboard1.php');
                    exit();
                } else {
                    $error_message = "Invalid password!";
                }
            } else {
                $error_message = "Institute not found!";
            }
        } else {
            $error_message = "Please select an institute and enter password.";
        }
    }
}

// Fetch user details
$user_details = [];
$user_sql = "SELECT username, email FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $_SESSION['user_id']);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result->num_rows > 0) {
    $user_details = $user_result->fetch_assoc();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="select.css">
</head>
<body>

<div class="top-row">
    <div class="logo">
        <a href="select.php">Insti<span>FLOW</span></a>
    </div>
    <div class="window-controls">
        Select/Create Institute/School/College
    </div>
    
    <div class="profile-dropdown">
        <button class="profile-btn">
            <a href="../profile/profile.php" class="clean-link">
                <div class="profile-pic"><?= strtoupper(substr($user_details['username'] ?? 'U', 0, 1)) ?></div>
            </a>
            <div class="user">
                <?= htmlspecialchars($user_details['username'] ?? 'User') ?>
                <i class="bi bi-chevron-down" style="margin-left: 5px;"></i>
            </div>
        </button>
        <div class="dropdown-content">
            <a href="../profile/profile.php"><i class="bi bi-person"></i> My Profile</a>
            <a href="../profile/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
</div>

<div class="container">
    <?php if ($error_message): ?>
        <div class="error-message"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>
    
    <?php if ($success_message): ?>
        <div class="success-message"><?= htmlspecialchars($success_message) ?></div>
    <?php endif; ?>

    <div class="heading">
        <div class="create">
            <h2><a href="../institute/institutes.php"><i class="bi bi-pencil-square"></i> Create</a></h2>
        </div>
        <div class="list">
            <h1>Select from Created List</h1>
        </div>
    </div>

    <div class="form">
        <form action="select_institute.php" method="post" onsubmit="return handleSubmit()">
            <table border="1" cellspacing="0" cellpadding="8">
                <thead>
                    <tr>
                        <th>S.N.</th>
                        <th>PAN No</th>
                        <th>Name</th>
                        <th>Actions</th>
                        <th>Select</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $conn = new mysqli($host, $dbUser, $dbPassword, $dbName);
                    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

                    $sql = "SELECT id, pan_no, institute_name FROM institute_details WHERE user_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $_SESSION['user_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        $sn = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>$sn</td>
                                <td>".htmlspecialchars($row['pan_no'])."</td>
                                <td>".htmlspecialchars($row['institute_name'])."</td>
                                <td class='action-buttons'>
                                    <a href='edit_institute.php?edit=".$row['id']."' class='action-btn edit-btn' title='Edit'>
                                        <i class='bi bi-pencil'></i>
                                    </a>
                                    <button type='button' onclick='confirmDelete(".$row['id'].")' class='action-btn delete-btn' title='Delete'>
                                        <i class='bi bi-trash'></i>
                                    </button>
                                </td>
                                <td><input type='checkbox' name='selected_rows[]' value='".$row['id']."'></td>
                            </tr>";
                            $sn++;
                        }
                    } else {
                        echo "<tr><td colspan='5'>No records found</td></tr>";
                    }
                    $stmt->close();
                    $conn->close();
                    ?>
                </tbody>
            </table>

            <label for="password">Enter Password:</label>
            <input type="password" id="password" name="password" placeholder="verify your password" required>
            <br><br>

            <button type="submit">
                <i class="bi bi-arrow-right-square"></i> Submit 
            </button>
        </form>
    </div>
</div>

<footer>
    <div class="p-footer">
        <div>Developed by <a href="https://www.rupak63.com.np/">RUPAK SHRESTHA</a></div>
        <div>Institute Management Software</div>
        <div>Copyright &copy; 2025 to 2030 | InstiFLOW</div>
    </div>
</footer>

<script>
    function handleSubmit() {
        const selectedRows = document.querySelectorAll('input[name="selected_rows[]"]:checked');
        if (selectedRows.length === 0) {
            alert("Please select one row.");
            return false;
        }
        if (selectedRows.length > 1) {
            alert("Please select only one row.");
            return false;
        }
        return true;
    }
    
    function handleCheckboxChange() {
        const checkboxes = document.querySelectorAll('input[name="selected_rows[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                if (checkbox.checked) {
                    checkboxes.forEach(cb => {
                        if (cb !== checkbox) cb.checked = false;
                    });
                }
            });
        });
    }
    
    function confirmDelete(instituteId) {
        if (confirm("Are you sure you want to delete this institute?")) {
            const form = document.createElement('form');
            form.method = 'post';
            form.action = '';
            
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'delete';
            form.appendChild(actionInput);
            
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'institute_id';
            idInput.value = instituteId;
            form.appendChild(idInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    document.addEventListener('DOMContentLoaded', handleCheckboxChange);
</script>

</body>
</html>