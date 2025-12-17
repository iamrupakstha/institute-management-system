<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['institute_id'])) {
    header('Location:../login/select_institute.php');
    exit();
}

$institute_id = $_SESSION['institute_id'];
//retrieve data

$institute_id = $_SESSION['institute_id'];
$institute_name = $_SESSION['institute_name'] ?? "Unknown Institute";
$logo_path = $_SESSION['logo_path'] ?? "default_logo.png"; // Default logo if none exists
$founder_photo = $_SESSION['founder_photo'] ?? "default_founder_photo.png";
$founder_name = $_SESSION['founder_name'] ?? "Unknown";
$about_institute = $_SESSION['about_institute'] ?? "No information available.";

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


// Check if course_id is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Course ID");
}

$course_id = $_GET['id'];

// Fetch course details
$sql = "SELECT * FROM addcourses WHERE course_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Course not found");
}

$course = $result->fetch_assoc();
$stmt->close();

// Handle form submission for updating the course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course_name'];
    $duration = $_POST['duration'];
    $course_fees = $_POST['course_fees'];
    $assigned_staff = $_POST['assigned_staff'];
    $description = $_POST['description'];

    $update_sql = "UPDATE addcourses SET course_name = ?, duration = ?, course_fees = ?, assigned_staff = ?, description = ? WHERE course_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssdsss", $course_name, $duration, $course_fees, $assigned_staff, $description, $course_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('Course updated successfully!'); window.location.href='coursedetails.php';</script>";
    } else {
        echo "Error updating course: " . $update_stmt->error;
    }
    
    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link rel="stylesheet" href="../dashboard/global1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="coursecss.css">
  <style>
  /* General body styling */

/* Heading styling */
h2 {
    color: #444;
    text-align: center;
}

/* Form container styling */

.form {
            align-self: center;
            border-radius: 15px;
            border: 5px solid #007bff;
             width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap:50px;
            padding: 15px;
            margin-left: 55px;
}

/* Label styling */
label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

/* Input and textarea styling */
input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

/* Textarea specific styling */
textarea {
    resize: vertical;
    width: 95%;
    height: 200px;
}

/* Button styling */
button {
    background-color:rgb(77, 112, 85);
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #28a745;
}

/*cancel btm*/
.cancel-btn {
            background-color:rgb(91, 44, 44);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            text-decoration: none;
            display: inline-block;
        }
        .cancel-btn:hover {
            background-color: #e60000;
        }


</style>
</head>

<body>
    

<?php include '../dashboard/sidebar1.php'; ?>
<?php include '../dashboard/headerfooter1.php'; ?>



    <div class="container">
    <h2>Edit Course</h2>
    <form action="" method="POST">
        <div class="form">
            <div class="detail">
        <label for="course_name">Course Name:</label>
        <input type="text" id="course_name" name="course_name" value="<?php echo htmlspecialchars($course['course_name']); ?>" required>

        <label for="duration">Duration:</label>
        <input type="text" id="duration" name="duration" value="<?php echo htmlspecialchars($course['duration']); ?>" required>

        <label for="course_fees">Course Fees:</label>
        <input type="number" step="0.01" id="course_fees" name="course_fees" value="<?php echo htmlspecialchars($course['course_fees']); ?>" required>

        <label for="assigned_staff">Assigned Staff/Teachers:</label>
        <input type="text" id="assigned_staff" name="assigned_staff" value="<?php echo htmlspecialchars($course['assigned_staff']); ?>" required>
        </div>
        <div class="detail">
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($course['description']); ?></textarea>

        <button type="submit">Update Course</button>
        <a href="coursedetails.php" class="cancel-btn">Cancel</a>
        </div>
        </div>
    </form>
  
    </div>
</body>
</html>
