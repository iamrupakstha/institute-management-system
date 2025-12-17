<?php
session_start();

// Check if user is authorized to edit
if (!isset($_SESSION['edit_institute_id']) || !isset($_SESSION['user_id'])) {
    header("Location: edit_institute.php?edit=" . $_SESSION['edit_institute_id']);
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_institute";

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$institute_id = $_SESSION['edit_institute_id'];
$user_id = $_SESSION['user_id'];
$institute_data = $_SESSION['edit_institute'];

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process the form data and update the institute
    // (This would be similar to your institute.php update logic)
    
    // After successful update:
    unset($_SESSION['edit_institute']);
    unset($_SESSION['edit_institute_id']);
    header("Location: ../login/select_institute.php?success=updated");
    exit();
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
  <title>Edit Institute | InstiFLOW</title>
  <link rel="stylesheet" href="../institute/institutess.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <script>
    function validateForm(event) {
      const password = document.querySelector('input[name="new_password"]')?.value;
      const confirmPassword = document.querySelector('input[name="confirm_password"]')?.value;

      if (password && password !== confirmPassword) {
        alert("Passwords do not match!");
        event.preventDefault();
        return false;
      }
      
      showPopup();
      event.preventDefault();
      return false;
    }

    function showPopup() {
      document.getElementById('popup').style.display = 'block';
      document.getElementById('overlay').style.display = 'block';
    }

    function closePopup() {
      document.getElementById('popup').style.display = 'none';
      document.getElementById('overlay').style.display = 'none';
    }

    function submitForm() {
      document.getElementById('instituteForm').submit();
    }

    function validatePhoneNumber(phone) {
      const regex = /^\+?[0-9]{7,15}$/;
      return regex.test(phone);
    }

    function checkPhoneNumbers() {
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
      return true;
    }
  </script>
</head>
<body>
  <?php include '../institute/headerfooter1.php'; ?>


<div class="form-container" id="create">
  <h1 class="form-title">EDIT INSTITUTE DETAILS</h1>
  <form id="instituteForm" action="update_institute.php" method="post" enctype="multipart/form-data" onsubmit="return validateForm(event) && checkPhoneNumbers()">
    <input type="hidden" name="institute_id" value="<?php echo $institute_id; ?>">
    
    <!-- Institute Details -->
    <div class="section">
      <h2>Details</h2>
      <hr>
      <label> Name:</label><br>
      <input type="text" name="institute_name" placeholder="Enter name" value="<?php echo htmlspecialchars($institute_data['institute_name']); ?>" required><br>
      
      <label>Location:</label><br>
      <select name="location" required>
        <option value="" disabled>Choose country</option>
        <optgroup label="Asian Countries">
            <option value="Afghanistan" <?php echo $institute_data['location_country'] === 'Afghanistan' ? 'selected' : ''; ?>>Afghanistan</option>
            <option value="Bangladesh" <?php echo $institute_data['location_country'] === 'Bangladesh' ? 'selected' : ''; ?>>Bangladesh</option>
            <option value="Bhutan" <?php echo $institute_data['location_country'] === 'Bhutan' ? 'selected' : ''; ?>>Bhutan</option>
            <option value="China" <?php echo $institute_data['location_country'] === 'China' ? 'selected' : ''; ?>>China</option>
            <option value="India" <?php echo $institute_data['location_country'] === 'India' ? 'selected' : ''; ?>>India</option>
            <option value="Japan" <?php echo $institute_data['location_country'] === 'Japan' ? 'selected' : ''; ?>>Japan</option>
            <option value="Nepal" <?php echo $institute_data['location_country'] === 'Nepal' ? 'selected' : ''; ?>>Nepal</option>
            <option value="Pakistan" <?php echo $institute_data['location_country'] === 'Pakistan' ? 'selected' : ''; ?>>Pakistan</option>
            <option value="Sri Lanka" <?php echo $institute_data['location_country'] === 'Sri Lanka' ? 'selected' : ''; ?>>Sri Lanka</option>
            <option value="Thailand" <?php echo $institute_data['location_country'] === 'Thailand' ? 'selected' : ''; ?>>Thailand</option>
            <option value="Vietnam" <?php echo $institute_data['location_country'] === 'Vietnam' ? 'selected' : ''; ?>>Vietnam</option>
            <option value="Singapore" <?php echo $institute_data['location_country'] === 'Singapore' ? 'selected' : ''; ?>>Singapore</option>
            <option value="Malaysia" <?php echo $institute_data['location_country'] === 'Malaysia' ? 'selected' : ''; ?>>Malaysia</option>
        </optgroup>
        
        <optgroup label="European Countries">
            <option value="France" <?php echo $institute_data['location_country'] === 'France' ? 'selected' : ''; ?>>France</option>
            <option value="Germany" <?php echo $institute_data['location_country'] === 'Germany' ? 'selected' : ''; ?>>Germany</option>
            <option value="Italy" <?php echo $institute_data['location_country'] === 'Italy' ? 'selected' : ''; ?>>Italy</option>
            <option value="Netherlands" <?php echo $institute_data['location_country'] === 'Netherlands' ? 'selected' : ''; ?>>Netherlands</option>
            <option value="Spain" <?php echo $institute_data['location_country'] === 'Spain' ? 'selected' : ''; ?>>Spain</option>
            <option value="Sweden" <?php echo $institute_data['location_country'] === 'Sweden' ? 'selected' : ''; ?>>Sweden</option>
            <option value="Switzerland" <?php echo $institute_data['location_country'] === 'Switzerland' ? 'selected' : ''; ?>>Switzerland</option>
            <option value="UK" <?php echo $institute_data['location_country'] === 'UK' ? 'selected' : ''; ?>>United Kingdom</option>
            <option value="Russia" <?php echo $institute_data['location_country'] === 'Russia' ? 'selected' : ''; ?>>Russia</option>
            <option value="Poland" <?php echo $institute_data['location_country'] === 'Poland' ? 'selected' : ''; ?>>Poland</option>
        </optgroup>
      </select>
      <input type="text" placeholder="Enter city" name="city" value="<?php echo htmlspecialchars($institute_data['location_city']); ?>" required><br>
      <input type="text" name="tole" placeholder="Enter street address" value="<?php echo htmlspecialchars($institute_data['location_tole']); ?>"><br>
      
      <label>Logo:</label><br>
      <div class="current-file">
        Current: <?php echo basename($institute_data['logo_path']); ?>
        <input type="hidden" name="existing_logo" value="<?php echo $institute_data['logo_path']; ?>">
      </div>
      <input type="file" accept=".png,.jpg,.jpeg" name="logo"><br>
      
      <label>Type:</label><br>
      <select name="institute_type" required>
        <option value="School" <?php echo $institute_data['institute_type'] === 'School' ? 'selected' : ''; ?>>School (Primary/Secondary)</option>
        <option value="College" <?php echo $institute_data['institute_type'] === 'College' ? 'selected' : ''; ?>>College (Higher Secondary)</option>
        <option value="University" <?php echo $institute_data['institute_type'] === 'University' ? 'selected' : ''; ?>>University</option>
        <option value="Vocational Institute" <?php echo $institute_data['institute_type'] === 'Vocational Institute' ? 'selected' : ''; ?>>Vocational/Training Institute</option>
        <option value="Professional Academy" <?php echo $institute_data['institute_type'] === 'Professional Academy' ? 'selected' : ''; ?>>Professional Academy (Law/Medical/Business)</option>
        <option value="Technical Institute" <?php echo $institute_data['institute_type'] === 'Technical Institute' ? 'selected' : ''; ?>>Technical/IT Institute</option>
        <option value="Research Center" <?php echo $institute_data['institute_type'] === 'Research Center' ? 'selected' : ''; ?>>Research Center</option>
      </select><br>
      
      <label>Established Date:</label><br>
      <input type="date" name="established_date" value="<?php echo $institute_data['established_date']; ?>"><br>
      
      <label>Contact Information:</label><br>
      <input type="tel" 
             placeholder="Enter Phone Number" 
             name="contact_phone" 
             pattern="^\+?[0-9]{7,15}$"
             value="<?php echo htmlspecialchars($institute_data['contact_phone']); ?>"
             required><br>
      <input type="email" placeholder="Enter Email" name="contact_email" value="<?php echo htmlspecialchars($institute_data['contact_email']); ?>"><br>
      <input type="text" placeholder="Enter Official website" name="official_website" <?php echo htmlspecialchars($institute_data['official_website']); ?>"><br>
    </div>
    
    <!-- Founder/Coordinator Details -->
    <div class="section">
      <h2>Founder/Coordinator Details</h2>
      <hr>
      <input type="text" placeholder="Enter founder name" name="founder_name" value="<?php echo htmlspecialchars($institute_data['founder_name']); ?>" required><br>
      <input type="text" name="founder_address" placeholder="Enter address" value="<?php echo htmlspecialchars($institute_data['founder_address']); ?>"><br>
      <input type="tel" name="founder_phone" placeholder="Enter phone no." value="<?php echo htmlspecialchars($institute_data['founder_phone']); ?>"><br>
      <input type="email" name="founder_email" placeholder="Enter email" value="<?php echo htmlspecialchars($institute_data['founder_email']); ?>"><br>
      <label>Photo:</label><br>
      <div class="current-file">
        Current: <?php echo basename($institute_data['founder_photo']); ?>
        <input type="hidden" name="existing_founder_photo" value="<?php echo $institute_data['founder_photo']; ?>">
      </div>
      <input type="file" accept=".png,.jpg,.jpeg" name="founder_photo"><br>
      
      <h2>Accountant/Operator Details</h2>
      <hr>
      <input type="text" name="accountant_name" placeholder="Enter name" value="<?php echo htmlspecialchars($institute_data['accountant_name']); ?>" required><br>
      <input type="text" name="accountant_address" placeholder="Enter address" value="<?php echo htmlspecialchars($institute_data['accountant_address']); ?>"><br>
      <input type="tel" name="accountant_phone" placeholder="Enter phone no." value="<?php echo htmlspecialchars($institute_data['accountant_phone']); ?>"><br>
      <input type="email" name="accountant_email" placeholder="Enter email" value="<?php echo htmlspecialchars($institute_data['accountant_email']); ?>"><br>

      <hr>
      <hr>
      <label>PAN No:</label><br>
      <input type="text" placeholder="Enter Institute PAN Number" name="pan_no" value="<?php echo htmlspecialchars($institute_data['pan_no']); ?>" required><br>
      <hr>
      <label>Join Date</label><br>
      <p><?php echo date('F j, Y', strtotime($institute_data['join_date'])); ?></p>
      <input type="hidden" name="join_date" value="<?php echo $institute_data['join_date']; ?>">      
    </div>

    <!-- Additional Details -->
    <div class="section">
      <h2>About</h2>
      <hr>
      <textarea placeholder="Introduction of the Institute" name="about_institute" required><?php echo htmlspecialchars($institute_data['about_institute']); ?></textarea>
      
      <h2>Change Password (Optional)</h2>
      <hr>
      <input type="password" name="new_password" placeholder="Enter new password (leave blank to keep current)" minlength="8">
      <input type="password" name="confirm_password" placeholder="Confirm new password" minlength="8">
      <small>Leave password fields blank if you don't want to change it</small>
    </div>

    <!-- Buttons -->
    <div class="button-container">
      <button type="button" class="cancel-button">
        <a href="../login/select_institute.php">Cancel</a>
      </button>
      <button type="submit" class="submit-button">Update</button>
    </div>
  </form>
</div>

<div class="overlay" id="overlay"></div>

<!-- Confirmation Pop-up -->
<div class="popup" id="popup">
  <div class="popup-header">
    Update?
  </div>
  <div class="popup-body">
    Save these changes?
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


</body>
</html>