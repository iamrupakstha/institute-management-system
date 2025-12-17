<?php
session_start();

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

// Fetch complete institute details
$institute_info = [];
$sql = "SELECT * FROM institute_details WHERE id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $institute_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $institute_info = $result->fetch_assoc();
    $stmt->close();
    
    if (!$institute_info) {
        header("Location: ../login/select_institute.php");
        exit();
    }
}

// Handle image paths
function getImagePath($filename, $default) {
    if (empty($filename)) return $default;
    
    // Check if path is already complete
    if (file_exists($filename)) return $filename;
    
    // Check in institute/uploads directory
    $uploads_path = "../institute/uploads/" . basename($filename);
    if (file_exists($uploads_path)) return $uploads_path;
    
    return $default;
}

$logo_path = getImagePath($institute_info['logo_path'] ?? '', '../assets/images/default_logo.jpg');
$founder_photo = getImagePath($institute_info['founder_photo'] ?? '', '../assets/images/default_founder.jpg');

// Update session variables
$_SESSION['logo_path'] = $logo_path;
$_SESSION['founder_photo'] = $founder_photo;

// Fetch counts for dashboard stats
$stats = ['students' => 0, 'staff' => 0, 'courses' => 0, 'books' => 0];

$tables = [
    'students' => "SELECT COUNT(*) as total FROM students WHERE institute_id = ?",
    'staff' => "SELECT COUNT(*) as total FROM staff WHERE institute_id = ?",
    'courses' => "SELECT COUNT(*) as total FROM addcourses WHERE institute_id = ?",
    'books' => "SELECT COUNT(*) as total FROM Books WHERE institute_id = ?"
];

foreach ($tables as $key => $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $institute_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $stats[$key] = $row['total'];
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars($institute_info['institute_name'] ?? 'Institute') ?></title>
    <link rel="stylesheet" href="global1.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
<?php 
include 'sidebar1.php';
include 'headerfooter1.php'; 
?>

<!-- Main Content -->
<div class="main-content">
    <div class="dashboard-header">
        <div class="institute-info">
            <div class="institute-logo">
                <img src="<?= htmlspecialchars($logo_path) ?>" 
                     alt="Institute Logo" 
                     onerror="this.onerror=null; this.src='../assets/images/default_logo.jpg'">
            </div>
            <div class="institute-details">
                <h1><?= htmlspecialchars($institute_info['institute_name'] ?? 'N/A') ?></h1>
                <div class="institute-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <?php 
                    $location_parts = [];
                    if (!empty($institute_info['location_tole'])) $location_parts[] = $institute_info['location_tole'];
                    if (!empty($institute_info['location_city'])) $location_parts[] = $institute_info['location_city'];
                    if (!empty($institute_info['location_country'])) $location_parts[] = $institute_info['location_country'];
                    echo htmlspecialchars(implode(', ', $location_parts));
                    ?>
                </div>
            </div>
        </div>
        
        <div class="user-wrapper">
            <img src="<?= htmlspecialchars($founder_photo) ?>" 
                 alt="Founder Photo"
                 onerror="this.onerror=null; this.src='../assets/images/default_founder.jpg'">
            <div class="user-details">
                <h4><?= htmlspecialchars($institute_info['founder_name'] ?? 'Founder') ?></h4>
                <span>Administrator</span>
                <?php if (!empty($institute_info['established_date'])): ?>
                <div class="institute-since">
                    <i class="fas fa-calendar-alt"></i>
                    Established: <?= htmlspecialchars(date('F Y', strtotime($institute_info['established_date']))) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <main>
        <!-- Key Metrics -->
        <div class="cards">
            <?php foreach ($stats as $key => $count): ?>
            <div class="card-single">
                <h1>Total <?= ucfirst($key) ?></h1>
                <p><?= $count ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<!-- About Section -->
<div class="acal">
    <div class="ac">
        <div class="about_card">
            <div class="card-single">
                <h3>About Our Institute</h3>
                <p><?= htmlspecialchars($institute_info['about_institute'] ?? 'No description available') ?></p>
            </div>
        </div>
    </div>
    
    <!-- Calendar Section -->
    <div class="ac">
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Calendar</h2>
                <div class="toggle-container">
                    <span>English (AD)</span>
                    <label class="switch">
                        <input type="checkbox" id="calendar-toggle">
                        <span class="slider round"></span>
                    </label>
                    <span>Nepali (BS)</span>
                </div>
            </div>
            
            <div class="calendar-container">
                <!-- Calendar implementation would go here -->
            </div>
        </div>
    </div>
</div>

<!-- JavaScript remains the same as in your original file -->
<script>
    // Your existing JavaScript code here
</script>

</body>
</html>