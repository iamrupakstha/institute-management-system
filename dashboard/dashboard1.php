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


// Fetch counts for dashboard stats
$stats = [
    'students' => 0,
    'staff' => 0,
    'courses' => 0,
    'books' => 0
];

// Count students
$sql = "SELECT COUNT(*) as total FROM students WHERE institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $stats['students'] = $row['total'];
}

// Count staff
$sql = "SELECT COUNT(*) as total FROM staff WHERE institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $stats['staff'] = $row['total'];
}

// Count courses
$sql = "SELECT COUNT(*) as total FROM addcourses WHERE institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $stats['courses'] = $row['total'];
}

// Count books
$sql = "SELECT COUNT(*) as total FROM Books WHERE institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $stats['books'] = $row['total'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="global2.css">
    <link rel="stylesheet" href="dashboardcs.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body>

<?php 
include 'headerfooter1.php'; 
?>

<!-- Main Content -->
<div class="main-content">

    <div class="dashboard-header">

        <div class="institute-info">

            <div class="institute-details">
                <h1><?php echo htmlspecialchars($institute_info['institute_name'] ?? 'N/A'); ?></h1>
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
        <img src="<?php echo htmlspecialchars($_SESSION['founder_photo'] ?? 'assets/default_founder.png'); ?>" 
     alt="Founder Photo" height="50" width="50" style="border-radius: 50%;"
     onerror="this.onerror=null; this.src='assets/default_founder.png'">
     
     
            <div class="user-details">
                <h4><?php echo htmlspecialchars($institute_info['founder_name'] ?? 'Founder'); ?></h4>
                <span>Administrator</span>
                
            </div>
        </div>

    </div>


    <main>

        <!-- Key Metrics -->
        <div class="cards">

        <div class="card-single">
            <h2>Total Students</h2>
            <h3><?php echo $stats['students']; ?></h3>
        </div>
        <div class="card-single">
            <h2>Total Staff</h2>
            <h3><?php echo $stats['staff']; ?></h3>
        </div>
        <div class="card-single">
            <h2>Total Courses</h2>
            <h3><?php echo $stats['courses']; ?></h>
        </div>
        <div class="card-single">
            <h2>Books</h2>
            <h3><?php echo $stats['books']; ?></h3>
        </div>
        
    </div>
 <!-- About  -->
        
    </main>
</div>

 <!--calender  -->
<div class="acal">
    <div class="ac">
 <div class="about_card">
            <div class="card-single">
                <h1>Introduction</h1>
                <hr>
                <br>
                <p><?= htmlspecialchars($institute_info['about_institute'] ?? 'No description available') ?></p>            </div>
 </div>
 </div>
        <div class="ac">
<div class="dashboard-section">
        <div class="section-header">
            <h2> Calendar</h2>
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
            <!-- English Calendar -->
            <div class="calendar" id="english-calendar">
                <div class="calendar-header">
                    <button class="nav-button prev-month">
                        <svg width="12" height="12" viewBox="0 0 24 24">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </button>
                    <h3 id="english-month-year"></h3>
                    <button class="nav-button next-month">
                        <svg width="12" height="12" viewBox="0 0 24 24">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
                        </tr>
                    </thead>
                    <tbody id="english-days"></tbody>
                </table>
            </div>

            <!-- Nepali Calendar -->
            <div class="calendar" id="nepali-calendar" style="display: none;">
                <div class="calendar-header">
                    <button class="nav-button prev-month">
                        <svg width="12" height="12" viewBox="0 0 24 24">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </button>
                    <h3 id="nepali-month-year"></h3>
                    <button class="nav-button next-month">
                        <svg width="12" height="12" viewBox="0 0 24 24">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
                        </tr>
                    </thead>
                    <tbody id="nepali-days"></tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
    </div>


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

    <script>
        // Complete JavaScript Implementation
        class BilingualCalendar {
            constructor() {
                // Current view states
                this.currentEnglishDate = new Date();
                this.currentNepaliDate = this.convertToBS(this.currentEnglishDate);
                
                // DOM elements
                this.englishCalendar = document.getElementById('english-calendar');
                this.nepaliCalendar = document.getElementById('nepali-calendar');
                this.toggle = document.getElementById('calendar-toggle');
                
                // Initialize
                this.initEventListeners();
                this.renderCalendars();
            }
            
            // Initialize event listeners
            initEventListeners() {
                // Calendar toggle
                this.toggle.addEventListener('change', () => this.toggleCalendar());
                
                // Navigation buttons
                document.querySelectorAll('#english-calendar .nav-button').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const offset = e.currentTarget.classList.contains('prev-month') ? -1 : 1;
                        this.navigateEnglishMonth(offset);
                    });
                });
                
                document.querySelectorAll('#nepali-calendar .nav-button').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const offset = e.currentTarget.classList.contains('prev-month') ? -1 : 1;
                        this.navigateNepaliMonth(offset);
                    });
                });
            }
            
            // Toggle between English and Nepali calendars
            toggleCalendar() {
                if (this.toggle.checked) {
                    this.englishCalendar.style.display = 'none';
                    this.nepaliCalendar.style.display = 'block';
                } else {
                    this.englishCalendar.style.display = 'block';
                    this.nepaliCalendar.style.display = 'none';
                }
            }
            
            // Navigation functions
            navigateEnglishMonth(offset) {
                this.currentEnglishDate.setMonth(this.currentEnglishDate.getMonth() + offset);
                this.currentNepaliDate = this.convertToBS(this.currentEnglishDate);
                this.renderCalendars();
            }
            
            navigateNepaliMonth(offset) {
                let newMonth = this.currentNepaliDate.month + offset;
                let newYear = this.currentNepaliDate.year;
                
                if (newMonth > 12) {
                    newMonth = 1;
                    newYear++;
                } else if (newMonth < 1) {
                    newMonth = 12;
                    newYear--;
                }
                
                this.currentNepaliDate = { 
                    year: newYear, 
                    month: newMonth,
                    day: 1
                };
                this.currentEnglishDate = this.convertToAD(this.currentNepaliDate);
                this.renderCalendars();
            }
            
            // Render both calendars
            renderCalendars() {
                this.renderEnglishCalendar();
                this.renderNepaliCalendar();
            }
            
            // English calendar rendering
            renderEnglishCalendar() {
                const year = this.currentEnglishDate.getFullYear();
                const month = this.currentEnglishDate.getMonth();
                const today = new Date();
                
                // Set month/year header
                document.getElementById('english-month-year').textContent = 
                    `${this.getEnglishMonthName(month)} ${year}`;
                
                // Generate calendar grid
                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);
                const daysInMonth = lastDay.getDate();
                const startingDay = firstDay.getDay();
                
                let calendarHTML = '';
                let day = 1;
                
                for (let i = 0; i < 6; i++) {
                    calendarHTML += '<tr>';
                    
                    for (let j = 0; j < 7; j++) {
                        if ((i === 0 && j < startingDay) || day > daysInMonth) {
                            calendarHTML += '<td></td>';
                        } else {
                            const isToday = day === today.getDate() && 
                                           month === today.getMonth() && 
                                           year === today.getFullYear();
                            const isWeekend = j === 0 || j === 6;
                            
                            calendarHTML += `<td class="${isToday ? 'today' : ''} ${isWeekend ? 'weekend' : ''}">${day}</td>`;
                            day++;
                        }
                    }
                    
                    calendarHTML += '</tr>';
                    if (day > daysInMonth) break;
                }
                
                document.getElementById('english-days').innerHTML = calendarHTML;
            }
            
            // Nepali calendar rendering
            renderNepaliCalendar() {
                const { year, month } = this.currentNepaliDate;
                const todayBS = this.convertToBS(new Date());
                
                // Set month/year header
                document.getElementById('nepali-month-year').textContent = 
                    `${this.getNepaliMonthName(month)} ${year}`;
                
                // Get month data
                const monthData = this.getBSMonthData(year, month);
                const daysInMonth = monthData.days;
                const startingDay = new Date(this.convertToAD({
                    year: year,
                    month: month,
                    day: 1
                })).getDay();
                
                let calendarHTML = '';
                let day = 1;
                
                for (let i = 0; i < 6; i++) {
                    calendarHTML += '<tr>';
                    
                    for (let j = 0; j < 7; j++) {
                        if ((i === 0 && j < startingDay) || day > daysInMonth) {
                            calendarHTML += '<td></td>';
                        } else {
                            const isToday = day === todayBS.day && 
                                           month === todayBS.month && 
                                           year === todayBS.year;
                            const isWeekend = j === 0 || j === 6;
                            
                            calendarHTML += `<td class="${isToday ? 'today' : ''} ${isWeekend ? 'weekend' : ''}">${day}</td>`;
                            day++;
                        }
                    }
                    
                    calendarHTML += '</tr>';
                    if (day > daysInMonth) break;
                }
                
                document.getElementById('nepali-days').innerHTML = calendarHTML;
            }
            
            // Date conversion functions
            convertToBS(adDate) {
                // Fixed reference point: April 14, 2025 (Monday) = Baisakh 1, 2082 (Monday)
                const baseAD = new Date(2025, 3, 14); // April 14, 2025 (month is 0-indexed)
                const baseBS = { year: 2082, month: 1, day: 1 };
                
                // Calculate difference in days
                const diffTime = adDate - baseAD;
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                
                // Calculate BS date
                let bsDay = baseBS.day + diffDays;
                let bsMonth = baseBS.month;
                let bsYear = baseBS.year;
                
                // Adjust month and year based on BS month lengths
                const monthLengths = this.getBSMonthLengths(bsYear);
                while (bsDay > monthLengths[bsMonth - 1]) {
                    bsDay -= monthLengths[bsMonth - 1];
                    bsMonth++;
                    if (bsMonth > 12) {
                        bsMonth = 1;
                        bsYear++;
                        monthLengths = this.getBSMonthLengths(bsYear);
                    }
                }
                
                // Get day of week (0=Sunday, 1=Monday, etc.)
                const dayOfWeek = adDate.getDay();
                
                return {
                    year: bsYear,
                    month: bsMonth,
                    day: bsDay,
                    dayOfWeek: dayOfWeek
                };
            }
            
            convertToAD(bsDate) {
                // Fixed reference point: Baisakh 1, 2082 = April 14, 2025 (Monday)
                const baseBS = { year: 2082, month: 1, day: 1 };
                const baseAD = new Date(2025, 3, 14); // April 14, 2025
                
                // Calculate total days from baseBS to bsDate
                let totalDays = 0;
                let currentYear = baseBS.year;
                let currentMonth = baseBS.month;
                
                // Add days from base year to target year
                while (currentYear < bsDate.year) {
                    const monthLengths = this.getBSMonthLengths(currentYear);
                    totalDays += monthLengths.reduce((sum, days) => sum + days, 0);
                    currentYear++;
                }
                
                // Add days from base month to target month in target year
                const monthLengths = this.getBSMonthLengths(bsDate.year);
                while (currentMonth < bsDate.month) {
                    totalDays += monthLengths[currentMonth - 1];
                    currentMonth++;
                }
                
                // Add remaining days
                totalDays += (bsDate.day - baseBS.day);
                
                // Calculate AD date
                const adDate = new Date(baseAD);
                adDate.setDate(adDate.getDate() + totalDays);
                return adDate;
            }
            
            // BS month data (simplified for example)
            getBSMonthLengths(year) {
                // Sample data for 2082 BS
                if (year === 2082) {
                    return [31, 31, 32, 31, 31, 30, 30, 29, 30, 29, 30, 30];
                }
                // Default to 30 days per month for other years
                return Array(12).fill(30);
            }
            
            getBSMonthData(year, month) {
                const monthLengths = this.getBSMonthLengths(year);
                return {
                    days: monthLengths[month - 1] || 30,
                    name: this.getNepaliMonthName(month)
                };
            }
            
            // Helper functions
            getEnglishMonthName(month) {
                const months = ["January", "February", "March", "April", "May", "June", 
                               "July", "August", "September", "October", "November", "December"];
                return months[month];
            }
            
            getNepaliMonthName(month) {
                const months = ["Baisakh", "Jestha", "Ashad", "Shrawan", "Bhadra", "Ashoj", 
                               "Kartik", "Mangsir", "Poush", "Magh", "Falgun", "Chaitra"];
                return months[month - 1];
            }
        }

        // Initialize the calendar when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            new BilingualCalendar();
        });
    </script>
    
    </div>
</div>
<!-- Scripts -->
<script>
    // Charts
    var ctx = document.getElementById('performanceChart').getContext('2d');
    var performanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Math', 'Science', 'English', 'History'],
            datasets: [{
                label: 'Average Score',
                data: [85, 92, 75, 88],
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    var ctx2 = document.getElementById('staffActivityChart').getContext('2d');
    var staffActivityChart = new Chart(ctx2, {
        type: 'pie',
        data: {
            labels: ['Completed Tasks', 'Pending Tasks'],
            datasets: [{
                data: [70, 30],
                backgroundColor: ['#36A2EB', '#FF6384']
            }]
        }
    });

    // Calendar
    $(document).ready(function() {
        $('#calendar').fullCalendar({
            events: [
                {
                    title: 'Sports Day',
                    start: '2023-10-25'
                },
                {
                    title: 'Mid-Term Exams',
                    start: '2023-11-01',
                    end: '2023-11-05'
                }
            ]
        });
    });

    // Dark Mode Toggle
    const themeToggle = document.getElementById('themeToggle');
    if(themeToggle) {
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
        });
    }

    // Search Functionality
    function searchCards() {
        var input = document.getElementById('searchInput').value.toUpperCase();
        var cards = document.querySelectorAll('.card-single');
        cards.forEach(function(card) {
            var text = card.innerText || card.textContent;
            if (text.toUpperCase().indexOf(input) > -1) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }
        });
    }

    // Filter Functionality
    function filterCardsByCategory() {
        var selectedCategory = document.getElementById('categoryFilter').value;
        var cards = document.querySelectorAll('.card-single');
        cards.forEach(function(card) {
            if (selectedCategory === 'all' || card.classList.contains('category-' + selectedCategory)) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }
        });
    }
</script>

</body>
</html>