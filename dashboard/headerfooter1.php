 
 <?php 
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

 
 <style>
    /* General Styles */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
  background-color: #789f9f;
  color: #333;
  line-height: 1.6;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  padding-top: 50px; /* Space for fixed top row */
  padding-bottom: 30px; /* Space for fixed footer */
}

/* Top Row Styling */
.top-row {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 50px;
  background-color: #2c3e50;
  color: #fff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 20px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  z-index: 1000;
}

.logo {
  font-size: 32px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  font-weight: 600;
}

.logo a {
  text-decoration: none;
  color: #ffffff;
  display: inline-block;
  transition: color 0.3s ease;
}

.logo a span {
  color: #ffad06;
  font-weight: bold;
}

.logo a:hover span {
  transform: translateY(-2px);
  color: #ffffff;
}

.logo a:hover {
  transform: translateY(-2px);
  color: #ffad06;
}

/* Profile Dropdown */
.profile-dropdown {
  position: relative;
  display: inline-block;
}

.profile-btn {
  background: none;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  color: #ffffff;
  font-weight: bold;
}

.clean-link {
  text-decoration: none;
}

.profile-pic {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  margin-right: 10px;
  background-color: #0775f2;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
}

.dropdown-content {
  display: none;
  position: absolute;
  right: 0;
  background-color: #f9f9f9;
  min-width: 200px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  border-radius: 5px;
  padding: 10px;
}

.dropdown-content a {
  color: black;
  padding: 8px 12px;
  text-decoration: none;
  display: block;
  transition: background-color 0.2s ease;
}

.profile-btn:hover {
  background-color: initial !important;
  color: inherit !important;
}

.dropdown-content a:hover {
  background-color: #f0f0f0;
}

.profile-dropdown:hover .dropdown-content {
  display: block;
}

/* Footer */
footer {
  background-color: #264653;
  color: #b9b6b6;
  padding: 0 10px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  display: flex;
  justify-content: center;
  align-items: center;
  position: fixed;
  bottom: 0px;
  width: 100%;
  opacity: 0.95;

  clear: both;
    z-index: 2; /* Ensures footer stays above table if needed */
}

.p-footer {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  max-width: 1100px;
  width: 100%;
  text-align: center;
  min-width: 200px;
  height: 25px;
}

.p-footer p {
  margin: 0;
  font-size: 14px;
  color: #ecf0f1;
  align-self: baseline;
}
.window-controls a{
 text-decoration: none;
 color: #ffffff;
 font-size: medium;
}
.window-controls a:hover{
 text-decoration: underline;
 color: #ffad06;
}

.window-controls a i {
  font-size: 20px;
  color: #ffffff; /* Icon color */
}

.window-controls a:hover i {
  color: #ffad06; /* Icon color on hover */
}
.p-footer a {
  color: #ecf0f1; /* Bright cyan-blue for good contrast */
  text-decoration: none;
  font-weight: 600;
  transition: color 0.3s ease, text-decoration 0.3s ease;
}

.p-footer a:hover {
  color: #0775f2;
  text-decoration: underline;
}


 </style>
<head>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<div class="top-row">
  <div class="logo">
    <a href="../dashboard/dashboard1.php">Insti<span>FLOW</span></a>
  </div>
      
  <div class="window-controls">
    <a href="../login/login1.php"><box-icon name='help-circle' ></box-icon>Help and Support</a>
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


<footer>
  <div class="p-footer" style="display: flex; justify-content: space-between; align-items: center;">
    
  <div>Developed by <a href="https://www.rupak63.com.np/">RUPAK SHRESTHA</a> </div>
  <div>Institute Management Software</div>
      <div>
      Copyright &copy; 2025 to 2030 | InstiFLOW
      </div>
  </div>
</footer>
