<?php
session_start();


if (!isset($_SESSION['institute_id'])) {
    header('Location:../login/select_institute.php');
    exit();
}

$institute_id = $_SESSION['institute_id'];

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

// Handle form submission for adding a new course
$success_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];
    $course_name = $_POST['course_name'];
    $duration = $_POST['duration'];
    $course_fees = $_POST['course_fees'];
    $assigned_staff = $_POST['assigned_staff'];
    $description = $_POST['description'];

    // Check if the course_id already exists
    $check_sql = "SELECT course_id FROM addcourses WHERE course_id = ? AND institute_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("si", $course_id, $institute_id);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        $error_message = "Course ID already exists. Please use a different ID.";
    } else {
        // Insert the new course into the database
        $sql = "INSERT INTO addcourses (course_id, course_name, duration, course_fees, assigned_staff, description, institute_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdssi", $course_id, $course_name, $duration, $course_fees, $assigned_staff, $description, $institute_id);

        if ($stmt->execute()) {
            $success_message = "Course added successfully!";
        } else {
            $error_message = "Error adding course: " . $stmt->error;
        }

        $stmt->close();
    }

    $check_stmt->close();
}

// Fetch courses for the logged-in institute
$sql = "SELECT * FROM addcourses WHERE institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();

$courses = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management</title>
    <link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="coursecss.css">

</head>
<body>


<?php include '../dashboard/sidebar1.php'; ?>
<?php include '../dashboard/headerfooter1.php'; ?>



    <div class="container">
    
        <div class="button-group">
            <button id="studentListBtn" class="active">Course List</button>
            <button id="addCourseBtn">Add Course</button>
        </div>
        <hr>

        <!-- Course List Section -->
        <div id="studentListSection">
            <h2>Course List</h2>
            <?php
            if (isset($success_message)) {
                echo "<div class='success-message'>$success_message</div>";
            }
            if (isset($error_message)) {
                echo "<div class='error-message'>$error_message</div>";
            }
            ?>

            <table>
                <thead>
                    <tr>
                        <th>Course ID</th>
                        <th>Course Name</th>
                        <th>Duration</th>
                        <th>Course Fees</th>
                        <th>Assigned Staff/Teachers</th>
                        <th>Description</th>
                        <th>Actions </th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($courses)): ?>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($course['course_id']); ?></td>
                                <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($course['duration']); ?></td>
                                <td><?php echo htmlspecialchars($course['course_fees']); ?></td>
                                <td><?php echo htmlspecialchars($course['assigned_staff']); ?></td>
                                <td><?php echo htmlspecialchars($course['description']); ?></td>
                                <td >
                                <a href='crsedit.php?id=<?php echo $course['course_id']; ?>'><i class="bi bi-pencil-square"></i></a>
                                <a href='crsdelete.php?id=<?php echo $course['course_id']; ?>'onclick="return confirm('Are you sure you want to delete?') ;" class="bi bi-trash"></i></a>
                                </td>
                                
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan='7'>No courses found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Add Course Form Section -->
        <div id="addCourseSection" class="add-course-form">
       <?php 
        if (isset($success_message)) {
                echo "<div class='success-message'>$success_message</div>";
            }
            if (isset($error_message)) {
                echo "<div class='error-message'>$error_message</div>";
            }

            ?>

            <h2>Add New Course</h2>
            <form id="addCourseForm" action="coursedetails.php" method="POST">
                <div class="course-form">

                <div class="detail">
                <label for="course_id">Course ID:</label>
                <input type="text" id="course_id" name="course_id" required>

                <label for="course_name">Course Name:</label>
                <input type="text" id="course_name" name="course_name" required>

                <label for="duration">Duration:</label>
                <input type="text" id="duration" name="duration" required>

                <label for="course_fees">Course Fees:</label>
                <input type="number" step="0.01" id="course_fees" name="course_fees" required>
                 </div>
                
              

                <div class="detail">
                    <label for="assigned_staff">Assigned Staff/Teachers:</label>
                <input type="text" id="assigned_staff" name="assigned_staff" required>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required></textarea>
                <br><br>
                <button type="submit" class="submit-btn">SAVE</button>
                </div>
                </div>
            </form>
        </div>
    </div>

    <script>
    
        // JavaScript to toggle between Course List and Add Course Form
        document.getElementById('studentListBtn').addEventListener('click', function() {
            document.getElementById('studentListSection').style.display = 'block';
            document.getElementById('addCourseSection').style.display = 'none';
            this.classList.add('active');
            document.getElementById('addCourseBtn').classList.remove('active');
        });

       
       
        document.getElementById('addCourseBtn').addEventListener('click', function() {
            document.getElementById('studentListSection').style.display = 'none';
            document.getElementById('addCourseSection').style.display = 'block';
            this.classList.add('active');
            document.getElementById('studentListBtn').classList.remove('active');
        });



        // JavaScript to move to the next field on Enter key press
        document.addEventListener('DOMContentLoaded', function () {
            const formInputs = document.querySelectorAll('#addCourseForm input, #addCourseForm textarea');

            formInputs.forEach((input, index) => {
                input.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();

                        if (index < formInputs.length - 1) {
                            formInputs[index + 1].focus();
                        } else {
                            document.getElementById('addCourseForm').submit();
                        }
                    }
                });
            });
        });
    </script>
    </script>

</body>
</html>