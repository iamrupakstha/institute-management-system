<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['institute_id'])) {
    header('Location:../login/select_institute.php');
    exit();
}

$institute_id = $_SESSION['institute_id'];
$success_message = "";
$error_message = "";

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

// Check if `institute_id` is set in the session
if (!isset($_SESSION['institute_id'])) {
    die("Error: Institute ID not found in session.");
}

$institute_id = $_SESSION['institute_id'];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $name = $_POST['name'];
    $position = $_POST['position'];
    $qualification = $_POST['qualification'] ?? "";
    $dob = $_POST['dob'] ?? NULL;
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'] ?? "";
    $salary = $_POST['salary'];

    // Handle file upload
    $photo = "default.png"; // Default photo
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/staff_photos/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true); // Create directory if not exists
        }

        $file_name = basename($_FILES['photo']['name']);
        $target_file = $target_dir . time() . "_" . $file_name; // Unique filename
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Allow only image files
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $photo = $target_file;
            } else {
                die("Error uploading photo.");
            }
        } else {
            die("Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.");
        }
    }

    // Insert data into database (Fix: Added `institute_id`)
    $sql = "INSERT INTO staff (name, photo, position, qualification, dob, email, phone, address, salary, institute_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssi", $name, $photo, $position, $qualification, $dob, $email, $phone, $address, $salary, $institute_id);

    if ($stmt->execute()) {
        echo "<script>alert('Staff added successfully!'); window.location.href='managestaff.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}






// Fetch students
$search_query = isset($_GET['search']) ? $_GET['search'] : "";
$sql = "SELECT * FROM students WHERE institute_id = ? AND (full_name LIKE ? OR contact_phone LIKE ?)";
$stmt = $conn->prepare($sql);
$search_param = "%$search_query%";
$stmt->bind_param("iss", $institute_id, $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}


$sql = "SELECT * FROM staff WHERE institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();

$staff = [];
while ($row = $result->fetch_assoc()) {
    $staff[] = $row;
}

$stmt->close();

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link re l="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">
    
   <!-- Include FontAwesome for icons -->
 
<link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="staffcss.css">
</head>
<body>


<?php include '../dashboard/sidebar1.php'; ?>
<?php include '../dashboard/headerfooter1.php'; ?>


    <div class="container">

        <div class="button-group">
            <button id="staffListBtn" class="active">Staff Details</button>
            <button id="addstaffBtn">Add Staff </button>
        </div>
        <hr>

        <!-- Staff List Section -->
        <div id="staffListSection">
            <!-- Search bar -->
             <h2>Staff Details</h2>
    
            <input type="text" id="searchInput" onkeyup="searchStaff()" placeholder="Search by name">
            <button type="submit" class="searchbtn"><i class="bi bi-search"></i></button>
            <?php
 
    $sn = 1; // Initialize serial number
?>
            <table>
                <thead>
                    <tr>
                        <th >S.N</th>
                        <th >Name</th>
                        <th>Photo</th>
                        <th>Position</th>
                        <th>Qualification</th>
                        <th>Join Date</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th >Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(empty($staff)): ?>
                    <tr>
                        <td colspan="11">No record found</td>
                    </tr>
                <?php else: ?>
        <?php foreach ($staff as $member): ?>
            <tr class='staff-row'>
                <td><?= $sn ?></td>
                <td class='name'><?= htmlspecialchars($member['name']) ?></td>
                <td>
    <?php 
    $photoPath = !empty($member['photo']) ? $member['photo'] : 'assets/images/default.png';
    ?>
    <img src='<?= htmlspecialchars($photoPath) ?>' alt='photo' width='50' height='50'>
</td>                <td><?= htmlspecialchars($member['position']) ?></td>
                <td><?= htmlspecialchars($member['qualification']) ?></td>
                <td><?= htmlspecialchars($member['dob']) ?></td>
                <td><?= htmlspecialchars($member['email']) ?></td>
                <td><?= htmlspecialchars($member['phone']) ?></td>
                <td><?= htmlspecialchars($member['address']) ?></td>
                <td>
                    <input type='password' id='salary-<?= $member['id'] ?>' value='<?= htmlspecialchars($member['salary']) ?>' readonly>
                    <button type='button' id='toggleSalary-<?= $member['id'] ?>' onclick='toggleSalaryVisibility(<?= $member['id'] ?>)'>
                        <i class='fas fa-eye'></i>
                    </button>
                </td>
              

                <td >
                                <a href='staff_edit.php?id=<?php echo $member['id']; ?>'><i class="bi bi-pencil-square"></i></a>
                                <a href='staff_delete.php'onclick="return confirm('Are you sure you want to delete?') ;" class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php $sn++; ?>
        <?php endforeach; ?>
        <?php endif;
 ?>
    </tbody>
</table>

        </div>

        <!-- Add Staff Form Section -->
        <div id="addstaffSection" class="add-staff-form">
            <?php 
            if (isset($success_message)) {
                echo "<div class='success-message'>$success_message</div>";
            }
            if (isset($error_message)) {
                echo "<div class='error-message'>$error_message</div>";
            }
            ?>

            <h2>Staff Entry Form</h2>

            <form action="managestaff.php" method="POST" id="staffform" enctype="multipart/form-data">
                <div class="form-group">
                    <div class="two-column">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    

                
                        <label for="photo">Photo:</label>
                        <input type="file" id="photo" name="photo" accept="image/*">
                

            
                        <label for="position">Position:</label>
                        <input type="text" id="position" name="position" required>
                

              
                        <label for="qualification">Qualification:</label>
                        <input type="text" id="qualification" name="qualification">
                   
                        <label for="dob">Join Date:</label>
                        <input type="date" id="dob" name="dob">
                
                        </div>
                        <div class="two-column">

                        
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    

                        <label for="phone">Phone:</label>
                        <input type="text" id="phone" name="phone" required>
               

                    
                        <label for="address">Address:</label>
                        <input type="text" name="" id="">           

           
                        <label for="salary">Salary:</label>
                        <div class="toggle-password">
                            <input type="password" id="salary" name="salary">
                            <button type="button" id="toggleSalary" onclick="toggleSalaryVisibility()">Show</button>
                        </div>
                    <br>
                    <button type="submit" class="submit-btn">Save</button>
                </div>
            </form>
        </div>
    </div>

 

    <script>
        // JavaScript to toggle between Staff List and Add Staff Form
        document.getElementById('staffListBtn').addEventListener('click', function() {
            document.getElementById('staffListSection').style.display = 'block';
            document.getElementById('addstaffSection').style.display = 'none';
            this.classList.add('active');
            document.getElementById('addstaffBtn').classList.remove('active');
        });

        document.getElementById('addstaffBtn').addEventListener('click', function() {
            document.getElementById('staffListSection').style.display = 'none';
            document.getElementById('addstaffSection').style.display = 'block';
            this.classList.add('active');
            document.getElementById('staffListBtn').classList.remove('active');
        });

        // JavaScript to move to the next field on Enter key press
        document.addEventListener('DOMContentLoaded', function () {
            const formInputs = document.querySelectorAll('#staffform input, #staffform textarea');

            formInputs.forEach((input, index) => {
                input.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();

                        if (index < formInputs.length - 1) {
                            formInputs[index + 1].focus();
                        } else {
                            document.getElementById('staffform').submit();
                        }
                    }
                });
            });
        });

        // JavaScript to toggle salary visibility
        function toggleSalaryVisibility(id = null) {
            if (id) {
                const salaryInput = document.getElementById(`salary-${id}`);
                const toggleButton = document.getElementById(`toggleSalary-${id}`);
                if (salaryInput.type === 'password') {
                    salaryInput.type = 'text';
                    toggleButton.textContent = 'Hide';
                } else {
                    salaryInput.type = 'password';
                    toggleButton.textContent = 'Show';
                }
            } else {
                const salaryInput = document.getElementById('salary');
                const toggleButton = document.getElementById('toggleSalary');
                if (salaryInput.type === 'password') {
                    salaryInput.type = 'text';
                    toggleButton.textContent = 'Hide';
                } else {
                    salaryInput.type = 'password';
                    toggleButton.textContent = 'Show';
                }
            }
        }

        // JavaScript to search staff by name
        function searchStaff() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const rows = document.querySelectorAll('.staff-row');

            rows.forEach(row => {
                const name = row.querySelector('.name').textContent.toUpperCase();
                if (name.indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>