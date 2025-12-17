<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

// Database configuration
$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_institute";

// Create database connection
$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Configuration setup
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 5000000); // 5MB
define('ALLOWED_TYPES', ['jpg', 'jpeg', 'png']);
define('ALLOWED_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/jpg' => 'jpg'
]);

// Ensure upload directory exists
if (!file_exists(UPLOAD_PATH)) {
    if (!mkdir(UPLOAD_PATH, 0755, true)) {
        die("Failed to create upload directory. Please check permissions.");
    }
}

/**
 * Uploads a file with validation
 * @param array $file The $_FILES array element
 * @param string $type File type identifier (e.g., 'logo', 'founder')
 * @return array Result array with success status and file info or error message
 */
function uploadFile($file, $type = 'file') {
    // Validate file upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error: ' . $file['error']];
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File exceeds maximum size of 5MB'];
    }

    // Validate file extension
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExt, ALLOWED_TYPES)) {
        return ['success' => false, 'message' => 'Only JPG, JPEG, PNG files are allowed'];
    }

    // Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!array_key_exists($mime, ALLOWED_MIMES)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }

    // Generate unique filename
    $newFilename = $type . '_' . uniqid() . '.' . ALLOWED_MIMES[$mime];
    $targetPath = UPLOAD_PATH . $newFilename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        chmod($targetPath, 0644); // Set appropriate permissions
        return [
            'success' => true,
            'filename' => $newFilename,
            'path' => $targetPath,
            'type' => $mime,
            'size' => $file['size']
        ];
    }

    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

/**
 * Sanitizes user input
 * @param string $data Input data
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $requiredFields = ['institute_name', 'password', 'confirm_password', 'founder_name'];
    $missingFields = [];
    
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            $missingFields[] = $field;
        }
    }

    if (!empty($missingFields)) {
        die("Missing required fields: " . implode(', ', $missingFields));
    }

    // Validate password match
    if ($_POST['password'] !== $_POST['confirm_password']) {
        die("Passwords do not match");
    }

    // Validate and upload logo
    if (empty($_FILES['logo']['name'])) {
        die("Institute logo is required");
    }
    
    $logoUpload = uploadFile($_FILES['logo'], 'logo');
    if (!$logoUpload['success']) {
        die("Logo upload failed: " . $logoUpload['message']);
    }

    // Validate and upload founder photo
    if (empty($_FILES['founder_photo']['name'])) {
        // Clean up logo if founder photo is missing
        unlink($logoUpload['path']);
        die("Founder photo is required");
    }
    
    $founderPhotoUpload = uploadFile($_FILES['founder_photo'], 'founder');
    if (!$founderPhotoUpload['success']) {
        unlink($logoUpload['path']);
        die("Founder photo upload failed: " . $founderPhotoUpload['message']);
    }

    // Prepare institute data
    $instituteData = [
        'institute_name' => sanitizeInput($_POST['institute_name']),
        'location_country' => sanitizeInput($_POST['location'] ?? ''),
        'location_city' => sanitizeInput($_POST['city'] ?? ''),
        'location_tole' => sanitizeInput($_POST['tole'] ?? ''),
        'logo_path' => $logoUpload['filename'],
        'institute_type' => sanitizeInput($_POST['institute_type'] ?? ''),
        'established_date' => sanitizeInput($_POST['established_date'] ?? ''),
        'join_date' => sanitizeInput($_POST['join_date'] ?? date('Y-m-d')),
        'contact_phone' => sanitizeInput($_POST['contact_phone'] ?? ''),
        'contact_email' => filter_var($_POST['contact_email'] ?? '', FILTER_SANITIZE_EMAIL),
        'official_website' => filter_var($_POST['official_website'] ?? '', FILTER_SANITIZE_URL),
        'pan_no' => sanitizeInput($_POST['pan_no'] ?? ''),
        'founder_name' => sanitizeInput($_POST['founder_name']),
        'founder_address' => sanitizeInput($_POST['founder_address'] ?? ''),
        'founder_phone' => sanitizeInput($_POST['founder_phone'] ?? ''),
        'founder_email' => filter_var($_POST['founder_email'] ?? '', FILTER_SANITIZE_EMAIL),
        'founder_photo' => $founderPhotoUpload['filename'],
        'accountant_name' => sanitizeInput($_POST['accountant_name'] ?? ''),
        'accountant_address' => sanitizeInput($_POST['accountant_address'] ?? ''),
        'accountant_phone' => sanitizeInput($_POST['accountant_phone'] ?? ''),
        'accountant_email' => filter_var($_POST['accountant_email'] ?? '', FILTER_SANITIZE_EMAIL),
        'about_institute' => sanitizeInput($_POST['about_institute'] ?? ''),
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
        'user_id' => $_SESSION['user_id']
    ];

    // Prepare SQL statement
    $sql = "INSERT INTO institute_details (
        institute_name, location_country, location_city, location_tole, 
        logo_path, institute_type, established_date, join_date, 
        contact_phone, contact_email, official_website, pan_no, 
        founder_name, founder_address, founder_phone, founder_email, founder_photo, 
        accountant_name, accountant_address, accountant_phone, accountant_email, 
        about_institute, password, user_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        unlink($logoUpload['path']);
        unlink($founderPhotoUpload['path']);
        die("Database error: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param(
        "sssssssssssssssssssssssi",
        $instituteData['institute_name'],
        $instituteData['location_country'],
        $instituteData['location_city'],
        $instituteData['location_tole'],
        $instituteData['logo_path'],
        $instituteData['institute_type'],
        $instituteData['established_date'],
        $instituteData['join_date'],
        $instituteData['contact_phone'],
        $instituteData['contact_email'],
        $instituteData['official_website'],
        $instituteData['pan_no'],
        $instituteData['founder_name'],
        $instituteData['founder_address'],
        $instituteData['founder_phone'],
        $instituteData['founder_email'],
        $instituteData['founder_photo'],
        $instituteData['accountant_name'],
        $instituteData['accountant_address'],
        $instituteData['accountant_phone'],
        $instituteData['accountant_email'],
        $instituteData['about_institute'],
        $instituteData['password'],
        $instituteData['user_id']
    );

    // Execute and handle result
    if ($stmt->execute()) {
        // Store institute data in session
        $_SESSION['institute_id'] = $stmt->insert_id;
        $_SESSION['institute_name'] = $instituteData['institute_name'];
        $_SESSION['about_institute'] = $instituteData['about_institute'];
        $_SESSION['city'] = $instituteData['location_city'];
        $_SESSION['tole'] = $instituteData['location_tole'];
        $_SESSION['founder_name'] = $instituteData['founder_name'];
        $_SESSION['founder_photo'] = $instituteData['founder_photo'];
        $_SESSION['logo_path'] = $instituteData['logo_path'];

        // Redirect to success page
        header("Location: ../login/select_institute.php");
        exit();
    } else {
        // Clean up files if database insert failed
        unlink($logoUpload['path']);
        unlink($founderPhotoUpload['path']);
        die("Failed to save institute data: " . $stmt->error);
    }

    $stmt->close();
}

$conn->close();
?>