<?php

// Check if user is logged in and has selected an institute
if (!isset($_SESSION['user_id']) || !isset($_SESSION['institute_id'])) {
    header("Location: ../login/login1.php");
    exit();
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

$institute_id = $_SESSION['institute_id'];

// Function to get proper image path
function getImagePath($filename, $default) {
    if (empty($filename)) return $default;
    
    // Check if path is already complete
    if (file_exists($filename)) return $filename;
    
    // Check in institute/uploads directory
    $uploads_path = "../institute/uploads/" . basename($filename);
    if (file_exists($uploads_path)) return $uploads_path;
    
    return $default;
}

// Fetch only the logo path from database
$logo_path = '../assets/images/default_logo.jpg'; // Default fallback
$sql = "SELECT logo_path FROM institute_details WHERE id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $institute_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $logo_path = getImagePath($row['logo_path'], '../assets/images/default_logo.jpg');
    }
    $stmt->close();
}

$conn->close();
?>

<link rel="stylesheet" href="global2.css">
<!-- Sidebar HTML -->
<div class="sidebar">
    <div class="sidebar-header" style="text-align: center; padding: 10px;">
        <img src="<?php echo htmlspecialchars($logo_path); ?>" 
             alt="Institute Logo" 
             style="height: 100px; width: 100px; object-fit: contain;"
             onerror="this.onerror=null; this.src='../assets/images/default_logo.jpg'">
    </div>

    <ul>
        <li>
            <a href="../dashboard/dashboard1.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard1.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="../student/studentdetail.php" class="<?php 
                $student_pages = ['studentdetail.php', 'stdedit.php'];
                echo in_array(basename($_SERVER['PHP_SELF']), $student_pages) ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Manage Students
            </a>
        </li>
        <li>
            <a href="../student/coursedetails.php" class="<?php 
                $course_pages = ['coursedetails.php', 'crsedit.php'];
                echo in_array(basename($_SERVER['PHP_SELF']), $course_pages) ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> Manage Courses
            </a>
        </li>
        <li>
            <a href="../student/managestaff.php" class="<?php 
                $staff_pages = ['managestaff.php', 'staff_edit.php'];
                echo in_array(basename($_SERVER['PHP_SELF']), $staff_pages) ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i> Manage Staff
            </a>
        </li>
        <li>
            <a href="../library/library_management.php" class="<?php 
                $library_pages = ['library_management.php','bookedit.php' ,'library_members.php', 'library_issued.php', 'lmemberedit.php', 'lissue_edit.php'];
                echo in_array(basename($_SERVER['PHP_SELF']), $library_pages) ? 'active' : ''; ?>">
                <i class="fas fa-book-open"></i> Library Management
            </a>
        </li>
        <li>
            <a href="../finance/finance_management.php" class="<?php 
                $finance_pages = ['finance_management.php', 'editfinance.php'];
                echo in_array(basename($_SERVER['PHP_SELF']), $finance_pages) ? 'active' : ''; ?>">
                <i class="fas fa-coins"></i> Finance Management
            </a>
        </li>
        <li>
            <a href="../finance/reports.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>
        <li>
            <a href="../dashboard/setting.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'setting.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <li>
            <a href="../dashboard/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>