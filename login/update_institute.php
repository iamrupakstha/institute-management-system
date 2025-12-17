<?php
session_start();

// Check if user is authorized
if (!isset($_SESSION['user_id']) || !isset($_POST['institute_id'])) {
    header("Location: ../login/login1.php");
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_institute";

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$institute_id = $_POST['institute_id'];
$user_id = $_SESSION['user_id'];

// Function to handle file uploads
function handleFileUpload($fileInput, $existingPath, $uploadDir = '../institute/uploads/') {
    // If no new file uploaded, return existing path
    if (!isset($fileInput['name']) || empty($fileInput['name'])) {
        return $existingPath;
    }

    // Create upload directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Validate file
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $fileType = mime_content_type($fileInput['tmp_name']);
    
    if (!in_array($fileType, $allowedTypes)) {
        die("Invalid file type. Only JPG, JPEG, PNG files are allowed.");
    }

    // Generate unique filename
    $fileExt = pathinfo($fileInput['name'], PATHINFO_EXTENSION);
    $newFilename = uniqid('img_') . '.' . $fileExt;
    $targetPath = $uploadDir . $newFilename;

    // Move uploaded file
    if (move_uploaded_file($fileInput['tmp_name'], $targetPath)) {
        // Delete old file if it exists and is in uploads directory
        if (!empty($existingPath) && strpos($existingPath, 'uploads/') !== false) {
            $oldFilePath = '../' . $existingPath;
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }
        return 'institute/uploads/' . $newFilename;
    } else {
        die("Error uploading file.");
    }
}

// Handle file uploads
$logo_path = handleFileUpload($_FILES['logo'] ?? [], $_POST['existing_logo'] ?? '');
$founder_photo = handleFileUpload($_FILES['founder_photo'] ?? [], $_POST['existing_founder_photo'] ?? '');

// Prepare data for update
$institute_name = $conn->real_escape_string($_POST['institute_name']);
$location_country = $conn->real_escape_string($_POST['location']);
$location_city = $conn->real_escape_string($_POST['city']);
$location_tole = $conn->real_escape_string($_POST['tole'] ?? '');
$institute_type = $conn->real_escape_string($_POST['institute_type']);
$established_date = $conn->real_escape_string($_POST['established_date']);
$contact_phone = $conn->real_escape_string($_POST['contact_phone']);
$contact_email = $conn->real_escape_string($_POST['contact_email']);
$official_website = $conn->real_escape_string($_POST['official_website'] ?? '');
$founder_name = $conn->real_escape_string($_POST['founder_name']);
$founder_address = $conn->real_escape_string($_POST['founder_address'] ?? '');
$founder_phone = $conn->real_escape_string($_POST['founder_phone'] ?? '');
$founder_email = $conn->real_escape_string($_POST['founder_email'] ?? '');
$accountant_name = $conn->real_escape_string($_POST['accountant_name'] ?? '');
$accountant_address = $conn->real_escape_string($_POST['accountant_address'] ?? '');
$accountant_phone = $conn->real_escape_string($_POST['accountant_phone'] ?? '');
$accountant_email = $conn->real_escape_string($_POST['accountant_email'] ?? '');
$pan_no = $conn->real_escape_string($_POST['pan_no'] ?? '');
$about_institute = $conn->real_escape_string($_POST['about_institute']);

// Handle password update if provided
$password_update = '';
if (!empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
    if ($_POST['new_password'] === $_POST['confirm_password']) {
        $hashed_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $password_update = ", password = '$hashed_password'";
    } else {
        die("Passwords do not match.");
    }
}

// Update query
$sql = "UPDATE institute_details SET 
        institute_name = '$institute_name',
        location_country = '$location_country',
        location_city = '$location_city',
        location_tole = '$location_tole',
        logo_path = '$logo_path',
        institute_type = '$institute_type',
        established_date = '$established_date',
        contact_phone = '$contact_phone',
        contact_email = '$contact_email',
        official_website = '$official_website',
        founder_name = '$founder_name',
        founder_address = '$founder_address',
        founder_phone = '$founder_phone',
        founder_email = '$founder_email',
        founder_photo = '$founder_photo',
        accountant_name = '$accountant_name',
        accountant_address = '$accountant_address',
        accountant_phone = '$accountant_phone',
        accountant_email = '$accountant_email',
        pan_no = '$pan_no',
        about_institute = '$about_institute'
        $password_update
        WHERE id = $institute_id AND user_id = $user_id";

if ($conn->query($sql) === TRUE) {
    // Update session variables
    $_SESSION['institute_name'] = $institute_name;
    $_SESSION['logo_path'] = $logo_path;
    $_SESSION['founder_photo'] = $founder_photo;
    $_SESSION['founder_name'] = $founder_name;
    $_SESSION['about_institute'] = $about_institute;
    $_SESSION['location_city'] = $location_city;
    $_SESSION['location_tole'] = $location_tole;
    
    header("Location: ../login/select_institute.php?success=updated");
} else {
    die("Error updating record: " . $conn->error);
}

$conn->close();
?>