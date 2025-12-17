<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../institute/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login1.php");
    exit();
}

if (!isset($_GET['edit']) || !is_numeric($_GET['edit'])) {
    header("Location: ../login/select_institute.php");
    exit();
}

$institute_id = (int)$_GET['edit'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, institute_name, password FROM institute_details WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $institute_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "You don't have permission to edit this institute or it doesn't exist.";
    header("Location: ../login/select_institute.php");
    exit();
}

$institute = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['password'])) {
        $error = "Please enter your password";
    } else {
        $password = $_POST['password'];
        if (password_verify($password, $institute['password'])) {
            $_SESSION['edit_institute_id'] = $institute_id;
            $_SESSION['edit_institute_name'] = $institute['institute_name'];
            header("Location: edit_institute_form.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Password - <?php echo htmlspecialchars($institute['institute_name']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- Adjusted path -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0069d9;
        }
        .cancel {
            background-color: #6c757d;
            color: white;
            margin-left: 10px;
        }
        .cancel:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
<?php include '../institute/headerfooter.php'; ?> <!-- Adjusted path -->
<div class="container">
    <h1> <?php echo htmlspecialchars($institute['institute_name']); ?></h1>
    <h2>Verify Passwordr</h2>
    <p>Please enter the password for this institute to edit its details.</p>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Verify</button>
        <a href="../login/select_institute.php" class="btn cancel">Cancel</a>
    </form>
</div>


</body>
</html>