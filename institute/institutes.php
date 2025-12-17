<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

// Database connection
$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_institute";

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details for profile
$user_details = [];
$user_sql = "SELECT username, email FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $_SESSION['user_id']);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result->num_rows > 0) {
    $user_details = $user_result->fetch_assoc();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Institute | InstiFLOW</title>
  <link rel="stylesheet" href="institutess.css">
  <!-- Add Bootstrap icons if needed -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <script>
    // Validate password and confirm password
    function validateForm(event) {
      const password = document.querySelector('input[name="password"]').value;
      const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

      if (password !== confirmPassword) {
        alert("Passwords do not match!");
        event.preventDefault(); // Prevent form submission
        return false;
      }
      
      // Show popup if validation passes
      showPopup();
      event.preventDefault();
      return false;
    }

    // Function to show the pop-up
    function showPopup() {
      document.getElementById('popup').style.display = 'block';
      document.getElementById('overlay').style.display = 'block';
    }

    // Function to close the pop-up
    function closePopup() {
      document.getElementById('popup').style.display = 'none';
      document.getElementById('overlay').style.display = 'none';
    }

    // Function to handle form submission
    function submitForm() {
      document.getElementById('instituteForm').submit();
    }
  </script>
</head>
<body>
  
<div class="top-row">
  <div class="logo">
    <a href="select.php">Insti<span>FLOW</span></a>
  </div>
      
  <div class="window-controls">
    Create Institute/School/College
  </div>
   
  <div class="profile-dropdown">
    <button class="profile-btn">
      <a href="../profile/profile.php" class="clean-link">
        <div class="profile-pic"><?php echo isset($user_details['username']) ? strtoupper(substr($user_details['username'], 0, 1)) : 'U'; ?></div>
      </a>
      <div class="user">
        <?php echo isset($user_details['username']) ? htmlspecialchars($user_details['username']) : 'User'; ?>
        <i class="bi bi-chevron-down" style="margin-left: 5px;"></i>
      </div>
    </button>
    <div class="dropdown-content">
      <a href="../profile/profile.php"><i class="bi bi-person"></i> My Profile</a>
      <a href="../profile/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</div>

<div class="form-container" id="create">
  <h1 class="form-title">FILL THE FORM</h1>
  <form id="instituteForm" action="institutes1.php" method="post" enctype="multipart/form-data" onsubmit="return validateForm(event)">
    
    <!-- Institute Details -->
    <div class="section">
      <h2>Details</h2>
      <hr>
      <label> Name:</label><br>
      <input type="text" name="institute_name" placeholder="Enter name" required><br>
      
      <label>Location:</label><br>
      <select name="location" required>
    <option value="" disabled selected>Choose country</option>
    
    <!-- Asian Countries -->
    <optgroup label="Asian Countries">
        <option value="Afghanistan">Afghanistan</option>
        <option value="Bangladesh">Bangladesh</option>
        <option value="Bhutan">Bhutan</option>
        <option value="China">China</option>
        <option value="India">India</option>
        <option value="Japan">Japan</option>
        <option value="Nepal">Nepal</option>
        <option value="Pakistan">Pakistan</option>
        <option value="Sri Lanka">Sri Lanka</option>
        <option value="Thailand">Thailand</option>
        <option value="Vietnam">Vietnam</option>
        <option value="Singapore">Singapore</option>
        <option value="Malaysia">Malaysia</option>
    </optgroup>
    
    <!-- European Countries -->
    <optgroup label="European Countries">
        <option value="France">France</option>
        <option value="Germany">Germany</option>
        <option value="Italy">Italy</option>
        <option value="Netherlands">Netherlands</option>
        <option value="Spain">Spain</option>
        <option value="Sweden">Sweden</option>
        <option value="Switzerland">Switzerland</option>
        <option value="UK">United Kingdom</option>
        <option value="Russia">Russia</option>
        <option value="Poland">Poland</option>
    </optgroup>
</select>
      <input type="text" placeholder="Enter city" name="city" required><br>
      <input type="text" name="tole" placeholder="Enter street address" ><br>
      
      <label>Logo:</label><br>
      <input type="file" accept=".png,.jpg,.jpeg" name="logo" required><br>
      
      <label>Type:</label><br>
      <select name="institute_type" required>
    <option value="" disabled selected>Select Institute Type</option>
    <option value="School">School (Primary/Secondary)</option>
    <option value="College">College (Higher Secondary)</option>
    <option value="University">University</option>
    <option value="Vocational Institute">Vocational/Training Institute</option>
    <option value="Professional Academy">Professional Academy (Law/Medical/Business)</option>
    <option value="Technical Institute">Technical/IT Institute</option>
    <option value="Research Center">Research Center</option>
</select><br>
      
      <label>Established Date:</label><br>
      <input type="date" name="established_date"><br>
      
      <label>Contact Information:</label><br>
<input type="tel" 
       placeholder="Enter Phone Number " 
       name="contact_phone" 
       pattern="^\+?[0-9]{7,15}$"
       required><br>
             <input type="email" placeholder="Enter Email" name="contact_email" ><br>
      <input type="text" placeholder="Enter Official website" name="official_website" pattern="https?://.+" title="Include http:// or https://"><br>
    </div>
    
    <!-- Founder/Coordinator Details -->
    <div class="section">
     
      <h2>Founder/Coordinator Details</h2>
      <hr>
      <input type="text" placeholder="Enter founder name" name="founder_name" required><br>
      <input type="text" name="founder_address" placeholder="Enter address"><br>
      <input type="tel" name="founder_phone" placeholder="Enter phone no." ><br>
      <input type="email" name="founder_email" placeholder="Enter email" ><br>
      <label>Photo:</label><br>
      <input type="file" accept=".png,.jpg,.jpeg" name="founder_photo" required><br>
      
      <h2>Accountant/Operator Details</h2>
      <hr>
      <input type="text" name="accountant_name" placeholder="Enter name" required><br>
      <input type="text" name="accountant_address" placeholder="Enter address"><br>
      <input type="tel" name="accountant_phone" placeholder="Enter phone no."><br>
      <input type="email" name="accountant_email" placeholder="Enter email"><br>

      <hr>
      <hr>
      <label>PAN No:</label><br>
      <input type="text" placeholder="Enter Institute PAN Number" name="pan_no" required><br>
  <hr>
      <label>Join Date</label><br>
<!-- Display-only version -->
<input type="hidden" name="join_date" value="<?php echo date('Y-m-d'); ?>">
<p>Join Date: <?php echo date('F j, Y'); ?></p>      
    </div>

    <!-- Additional Details -->
    <div class="section">
      <h2>About</h2>
      <hr>
      <textarea placeholder="Introduction of the Institute" name="about_institute" required></textarea>
      
      <h2>Security/Protection</h2>
      <hr>
      <input type="password" name="password" placeholder="Enter your password" required minlength="8">
      <input type="password" name="confirm_password" placeholder="Confirm your password" required minlength="8">
    </div>

    <!-- Buttons -->
    <div class="button-container">
      <button type="button" class="cancel-button">
        <a href="../login/select_institute.php">Quit</a>
      </button>
      <button type="submit" class="submit-button">Save</button>
    </div>
  </form>
</div>

<div class="overlay" id="overlay"></div>

<!-- Confirmation Pop-up -->
<div class="popup" id="popup">
  <div class="popup-header">
    Save?
  </div>
  <div class="popup-body">
    Save this information?
  </div>
  <div class="popup-footer">
    <button onclick="closePopup()">No</button>
    <button onclick="submitForm()">Yes</button>
  </div>
</div>

<script>
  // Move to the next field on Enter key press
  document.addEventListener('DOMContentLoaded', function () {
    const formInputs = document.querySelectorAll('#instituteForm input, #instituteForm select, #instituteForm textarea');

    formInputs.forEach((input, index) => {
      input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
          event.preventDefault();

          if (index < formInputs.length - 1) {
            formInputs[index + 1].focus();
          }
        }
      });
    });
  });
</script>

<footer>
  <div class="p-footer" style="display: flex; justify-content: space-between; align-items: center;">
    
  <div>Developed by <a href="https://www.rupak63.com.np/">RUPAK SHRESTHA</a> </div>
      <div>Institute Management Software</div>
      <div>
      Copyright &copy; 2025 to 2030 | Insti-FLOW
      </div>
  </div>
</footer>
<script>
function validatePhoneNumber(phone) {
    // International format: + sign, country code, 7-15 digits
    const regex = /^\+?[0-9]{7,15}$/;
    return regex.test(phone);
}

// Add this to your existing validateForm() function
const phoneInputs = [
    document.querySelector('input[name="contact_phone"]'),
    document.querySelector('input[name="founder_phone"]'),
    document.querySelector('input[name="accountant_phone"]')
];

for (const input of phoneInputs) {
    if (input && input.value && !validatePhoneNumber(input.value)) {
        alert(`Invalid phone number: ${input.value}\nPlease use international format (e.g., +9779812345678)`);
        input.focus();
        return false;
    }
}
</script>
</body>
</html>