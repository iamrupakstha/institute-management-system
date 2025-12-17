<?php
// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

// Fetch book details based on the `id` from the URL
if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

    // Fetch book details
    $sql = "SELECT * FROM Books WHERE id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $book_id, $institute_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
    } else {
        die("Error: Book not found.");
    }

    $stmt->close();
} else {
    die("Error: Book ID not provided.");
}

// Handle form submission for updating book details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $auther = trim($_POST['auther']);
    $publisher = trim($_POST['publisher']);
    $edition = trim($_POST['edition']);
    $isb = trim($_POST['ISB']); // ISB Number
    $type = trim($_POST['type']);
    $available = trim($_POST['available']);
    $price = trim($_POST['price']);

    // Update query
    $sql = "UPDATE Books SET name = ?, auther = ?, publisher = ?, edition = ?, ISB = ?, type = ?, available = ?, price = ? WHERE id = ? AND institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssidii", $name, $auther, $publisher, $edition, $isb, $type, $available, $price, $id, $institute_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Book record updated successfully!";
        header("Location: your_main_page.php"); // Redirect back to the main page
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating book details: " . $stmt->error;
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
    <title>Edit Book</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">

<link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="librarycss.css"> <style>
        .container {
            
            width: 1150px;
            max-width:1200px;
            margin-left: 310px; /* Space for sidebar */
            margin-top: 10px;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative; /* For positioning the back button */
            height:530px;
            overflow: scroll;
     
           
            }
        h2 {
            text-align: center;
            margin-top:2px;
            margin-bottom: 2px;
            color: #333;
            font-size: 28px;
            font-weight: 700;
            text-decoration: 2px solid black underline;
        }
        
 .form-grid{
    margin-top: 30px;
    margin-left: 30%;
    
    display: grid;
    gap: 5px;
    grid-template-columns: 1fr 1fr ;
    width: 500px;
}


        .submit {
            background-color: #28a745;
            padding: 7px 12px;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 15px;
        }
        .submit:hover{
            background-color: #218838;
        }

        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .search {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 8px;
    margin-bottom: 15px;
}

#searchInput {
    width: 300px;
    padding: 10px 15px;
    font-size: 16px;
    border: 2px solid #2196F3;
    border-radius: 8px;
    outline: none;
    transition: all 0.3s ease-in-out;
}

#searchInput:focus {
    border-color: #0d8bf2;
    box-shadow: 0 0 8px rgba(13, 139, 242, 0.5);
}

/* Optional: If you add a search button */
.search button {
    padding: 7px 12px;
    background-color: #2196F3;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.search button:hover {
    background-color: #0d8bf2;
}
button {
  background-color: #e0e0e0;
  border: none;
  border-radius: 10px;
  padding: 12px 20px;
  cursor: pointer;
  transition: background-color 0.3s;
}

button a {
  text-decoration: none;
  color: #333;
  font-weight: bold;
}

button:hover {
  background-color:rgb(152, 5, 5);
}

    </style>
</head>
<body>
<?php include '../dashboard/sidebar1.php'; ?>
<?php include '../dashboard/headerfooter1.php'; ?>

    <div class="container">
        <h2>Edit Book Details</h2>

        <?php 
        if (isset($_SESSION['success_message'])) {
            echo "<div class='message success-message'>" . $_SESSION['success_message'] . "</div>";
            unset($_SESSION['success_message']);
        }
        if (isset($_SESSION['error_message'])) {
            echo "<div class='message error-message'>" . $_SESSION['error_message'] . "</div>";
            unset($_SESSION['error_message']);
        }
        ?>

        <form action="" method="POST">
            <div class="form-grid">
                <div class="book">
                    <label for="id">Book ID</label><br>
                    <input type="text" id="id" name="id" value="<?= $book['id'] ?>" readonly><br>
                    <label for="name">Book Name</label><br>
                    <input type="text" name="name" id="name" value="<?= htmlspecialchars($book['name']) ?>" required><br>
                    <label for="auther">Author Name</label><br>
                    <input type="text" id="auther" name="auther" value="<?= htmlspecialchars($book['auther']) ?>"><br>
                    <label for="publisher">Publisher Name</label><br>
                    <input type="text" name="publisher" id="publisher" value="<?= htmlspecialchars($book['publisher']) ?>"><br>
                    <label for="edition">Edition of Book</label><br>
                    <input type="text" name="edition" id="edition" value="<?= htmlspecialchars($book['edition']) ?>"><br>
                </div>
                <div class="book">
                    <label for="ISB">ISB Number</label><br>
                    <input type="text" name="ISB" id="ISB" value="<?= htmlspecialchars($book['ISB']) ?>"><br>
                    <label for="type">Book Categories</label><br>
                    <select name="type" id="type" required>
                        <option value="Academic Books" <?= $book['type'] === 'Academic Books' ? 'selected' : '' ?>>Academic Books</option>
                        <option value="Computer & Technology" <?= $book['type'] === 'Computer & Technology' ? 'selected' : '' ?>>Computer & Technology</option>
                        <option value="Science & Research" <?= $book['type'] === 'Science & Research' ? 'selected' : '' ?>>Science & Research</option>
                        <option value="Law & Government" <?= $book['type'] === 'Law & Government' ? 'selected' : '' ?>>Law & Government</option>
                        <option value="Magazines & Journals" <?= $book['type'] === 'Magazines & Journals' ? 'selected' : '' ?>>Magazines & Journals</option>
                        <option value="Children's Book" <?= $book['type'] === "Children's Book" ? 'selected' : '' ?>>Children's Book</option>
                    </select><br>
                    <label for="available">Total Copies Available</label><br>
                    <input type="text" id="available" name="available" value="<?= $book['available'] ?>"><br>
                    <label for="price">Price</label><br>
                    <input type="number" name="price" id="price" value="<?= $book['price'] ?>"><br>
                    <input type="submit" value="Update" class="submit">
                    <button><a href="library_management.php">Cancel</a></button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>