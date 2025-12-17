<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_institute";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if `institute_id` is set in the session
if (!isset($_SESSION['institute_id'])) {
    die("Error: Institute ID not found in session.");
}

$institute_id = $_SESSION['institute_id'];

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Use isset() to prevent undefined array key errors
    $id = isset($_POST['id']) ? $_POST['id'] : null;
    $name = isset($_POST['name']) ? $_POST['name'] : null; // Changed from 'title' to 'name'
    $auther = isset($_POST['auther']) ? $_POST['auther'] : null; // Changed from 'author' to 'auther'
    $publisher = isset($_POST['publisher']) ? $_POST['publisher'] : null;
    $edition = isset($_POST['edition']) ? $_POST['edition'] : null;
    $ISB = isset($_POST['ISB']) ? $_POST['ISB'] : null; // Changed from 'isbn' to 'ISB'
    $type = isset($_POST['type']) ? $_POST['type'] : null;
    $available = isset($_POST['available']) ? $_POST['available'] : null;
    $price = isset($_POST['price']) ? $_POST['price'] : null;

    // Ensure the database connection is valid
    if (!$conn) {
        die("Database connection failed!");
    }

    // Validate required fields
    if (!$name || !$auther || !$publisher || !$ISB || !$price) {
        $_SESSION['error_message'] = "Required fields are missing!";
        header("Location: library_management.php");
        exit();
    }

    // Insert query
    $check_sql = "SELECT id FROM Books WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $_SESSION['error_message'] = "Error: Book ID already exists. Please use a unique ID.";
    } else {
        // Proceed with inserting the new record
        $sql = "INSERT INTO Books (id, name, auther, publisher, edition, ISB, type, available, price, institute_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("issssssidi", $id, $name, $auther, $publisher, $edition, $ISB, $type, $available, $price, $institute_id);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Book record inserted successfully!";
            } else {
                $_SESSION['error_message'] = "Error adding book details: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
    }
}

//Fetch book data
$sql = "SELECT id, name, auther, publisher, edition, ISB, type, available, price FROM Books WHERE institute_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $institute_id);
$stmt->execute();
$result = $stmt->get_result();
$books = $result->fetch_all(MYSQLI_ASSOC);

// Fetch member data
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT member_id, name, email, phone, address, membership_type, join_date, status 
            FROM library_member 
            WHERE institute_id = ? AND (name LIKE ? OR email LIKE ?)";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%$search%";
    $stmt->bind_param("iss", $institute_id, $searchTerm, $searchTerm);
} else {
    $sql = "SELECT member_id, name, email, phone, address, membership_type, join_date, status 
            FROM library_member 
            WHERE institute_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $institute_id);
}
$stmt->execute();
$result = $stmt->get_result();
$members = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">

<link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="librarycss.css">
    
   
</head>
<body>

<?php include '../dashboard/sidebar1.php'; ?>
<?php include '../dashboard/headerfooter1.php'; ?>

<div class="container">
    <div class="button-group">
        <button id="bookBtn" class="active">Book Details</button>
        <button id="memberBtn"><a href="library_members.php">Member Details</a></button>
        <button id="issuedBtn"><a href="library_issued.php">Issued-Books Details</a></button>
    </div>
    <hr>

    <!-- Book Details Section -->
    <div id="bookSection" class="book-list">
        <h2>Library Book List </h2>
        <form method="GET" action="" class="search">
            <input type="text" id="searchInput" name="search" placeholder="Search by name or author">
            <button type="submit" class="searchbtn"><i class="bi bi-search"></i></button>

        </form>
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
        <button class="add-btn" onclick="openOverlay()">+ Add Book</button>
        <br>
        <table>
            <thead>
                <tr>
                    <th>Book ID</th>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Publisher</th>
                    <th>Edition</th>
                    <th>ISB Number</th>
                    <th>Categories</th>
                    <th>Copies</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($books)): ?>
            <tr>
                <td colspan="10" style="text-align: center;">No record found</td>
            </tr>
        <?php else: ?>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= $book['id'] ?></td>
                        <td><?= htmlspecialchars($book['name']) ?></td>
                        <td><?= htmlspecialchars($book['auther']) ?></td>
                        <td><?= htmlspecialchars($book['publisher']) ?></td>
                        <td><?= htmlspecialchars($book['edition']) ?></td>
                        <td><?= htmlspecialchars($book['ISB']) ?></td>
                        <td><?= htmlspecialchars($book['type']) ?></td>
                        <td><?= $book['available'] ?></td>
                        <td><?= $book['price'] ?></td>
                        <td>
                            <a href='bookedit.php?id=<?= $book['id'] ?>' class='edit-btn' title='Edit'>
                                <i class='fas fa-edit'></i>
                            </a>
                            <a href='bookdelete.php?id=<?= $book['id'] ?>' onclick="return confirm('Are you sure you want to delete this record?');" class='delete-btn' title='Delete'>
                                <i class='fas fa-trash-alt'></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
            </tbody>
        </table>
    </div>


    <!-- Overlay for Adding Book -->
    <div id="addbook" class="overlay">
    <div class="overlay-content">
        <span class="close-btn" onclick="closeOverlay()">×</span>
        <h3>Add New Book</h3>
        <form action="" method="POST">
            <div class="form-grid">
                <div class="book">
                    <label for="id">Book ID</label><br>
                    <input type="text" id="id" name="id" required><br>
                    <label for="name">Book Name</label><br>
                    <input type="text" name="name" id="name" required><br>
                    <label for="auther">Author Name</label><br>
                    <input type="text" id="auther" name="auther" required><br>
                    <label for="publisher">Publisher Name</label><br>
                    <input type="text" name="publisher" id="publisher" required><br>
                    <label for="edition">Edition of Book</label><br>
                    <input type="text" name="edition" id="edition"><br>
                </div>
                <div class="book">
                    <label for="ISB">ISB Number</label><br>
                    <input type="text" name="ISB" id="ISB" required><br>
                    <label for="type">Book Categories</label><br>
                    <select name="type" id="type" required>
                        <option value="" disabled selected>Select Books Categories</option>
                        <option value="Academic Books">Academic Books</option>
                        <option value="Computer & Technology">Computer & Technology</option>
                        <option value="Science & Research">Science & Research</option>
                        <option value="Law & Government">Law & Government</option>
                        <option value="Magazines & Journals">Magazines & Journals</option>
                        <option value="Children's Book">Children's Book</option>
                    </select><br>
                    <label for="available">Total Copies</label><br>
                    <input type="text" id="available" name="available"><br>
                    <label for="price"> Available</label><br>
                    <input type="number" name="price" id="price" required><br>
                    <input type="submit" value="Save" class="submit">
                </div>
            </div>
        </form>
    </div>
</div>
    
</div>
    

<script>
        function openIssueOverlay() {
            document.getElementById("issueOverlay").style.display = "block";
        }

        function closeIssueOverlay() {
            document.getElementById("issueOverlay").style.display = "none";
        }
    </script>

<script>
    // Search Functionality
    document.getElementById("searchInput").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        let table = document.querySelector("table tbody");
        let rows = table.getElementsByTagName("tr");

        for (let i = 0; i < rows.length; i++) {
            let bookName = rows[i].getElementsByTagName("td")[1]?.textContent.toLowerCase();
            let author = rows[i].getElementsByTagName("td")[2]?.textContent.toLowerCase();

            if (bookName.includes(filter) || author.includes(filter)) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    });

    // Overlay Functions
    function openOverlay() {
        document.getElementById("addbook").style.display = "block";
    }

    function closeOverlay() {
        document.getElementById("addbook").style.display = "none";
    }

document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let table = document.querySelector("table tbody");
    let rows = table.getElementsByTagName("tr");

    for (let i = 0; i < rows.length; i++) {
        let bookName = rows[i].getElementsByTagName("td")[1]?.textContent.toLowerCase();
        let author = rows[i].getElementsByTagName("td")[2]?.textContent.toLowerCase();

        if (bookName.includes(filter) || author.includes(filter)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
});




        function openOverlay() {
            document.getElementById("addbook").style.display = "block";
        }

        function closeOverlay() {
            document.getElementById("addbook").style.display = "none";
        }





       </script>
</body>
</html>