<?php
session_start();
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

// Check if the user is logged in and has an institute ID
if (!isset($_SESSION['institute_id'])) {
    header('Location: ../login/select_institute.php');
    exit();
}

$institute_id = $_SESSION['institute_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Management</title>
    <link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .container {
            height: 640px;
            width: 79%;
            max-width: 79%;
            margin-left: 305px;
            margin-top: 10px;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: auto;
        }

        .tab-buttons {
           display: flex;
  justify-content: center; /* centers horizontally */
  gap: 20px; /* space between buttons */
  margin: 7px auto; /* vertical spacing & center on page */
  margin-top: -10px;
        }

        .tab-button {
             background-color: #003366;
  color: white;
  padding: 8px 16px;
  font-size: 16px;
  font-weight: 500;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease;
        }

        .tab-button:hover {
            background-color: #218838;
        }

        .tab-button.active {
            background-color: #218838;
            color: #fff;
        }

        .tab-button.active:hover {
                        background-color: #218838;

        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease;

        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .form-columns {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            gap: 20px;
        }

        .form-container {
            background-color: #ffffff;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            flex: 1;
        }

        .form-container h3 {
            text-align: center;
            color: #444;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.2em;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .form-container label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-container input,
        .form-container select {
            width: 100%;
            padding: 7px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            background-color: #f9f9f9;
            transition: border-color 0.3s ease;
        }

        .form-container input:focus,
        .form-container select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }

        .form-container button {
            width: 100%;
            padding: 10px;
            background-color: #003366;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-container button:hover {
            background-color: #218838;
        }

        .dashboard-title {
            color: #333;
          margin: 0;
            font-size: 1.8em;
            text-align: center;
        }

        hr {
            border: none;
            height: 1px;
            background-color: #eee;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <?php include '../dashboard/sidebar1.php'; ?>
    <?php include '../dashboard/headerfooter1.php'; ?>

    <div class="container">
        
        <div class="tab-buttons">
            <button class="tab-button active" data-tab="income-expenses">Income & Expenses</button>
            <button class="tab-button" data-tab="reports">Financial Reports</button>
        </div>
<hr>
        <div id="income-expenses" class="tab-content active">
            <div class="form-columns">
                <!-- Fee Collection Form -->
                <div class="form-container">
                    <h3><i class="fas fa-money-bill-wave"></i> Fee Collection</h3>
                    <form action="add_fee.php" method="post">
                        <label for="full_name">Student Name</label>
                        <input type="text" id="full_name" name="full_name" required>
                        
                        <label for="fee_type">Fee Type:</label>
                        <select name="fee_type" required>
                            <option value="">Select Fee Type</option>
                            <option value="Tuition">Tuition Fee</option>
                            <option value="Registration">Registration Fee</option>
                            <option value="Library">Library Fee</option>
                            <option value="Lab">Lab Fee</option>
                            <option value="Other">Other</option>
                        </select>

                        <label for="amount">Amount (Rs.):</label>
                        <input type="number" step="0.01" id="amount" name="amount" required>

                        <label for="due_date">Due Date:</label>
                        <input type="date" id="due_date" name="due_date" required>

                        <button type="submit"><i class="fas fa-plus-circle"></i> Add Fee</button>
                    </form>
                </div>

                <!-- Expense Management Form -->
                <div class="form-container">
                    <h3><i class="fas fa-receipt"></i> Expense Management</h3>
                    <form action="add_expense.php" method="post">
                        <label for="description">Expense Description:</label>
                        <input type="text" id="description" name="description" required>

                        <label for="amount">Amount (Rs.):</label>
                        <input type="number" step="0.01" id="amount" name="amount" required>

                        <label for="date">Date:</label>
                        <input type="date" id="date" name="date" required>

                        <label for="category">Category:</label>
                        <select name="category" id="category">
                            <option value="">Select Category</option>
                            <option value="Salaries">Salaries</option>
                            <option value="Utilities">Utilities</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Supplies">Supplies</option>
                            <option value="Other">Other</option>
                        </select>

                        <button type="submit"><i class="fas fa-plus-circle"></i> Add Expense</button>
                    </form>
                </div>
            </div>
        </div>

       <!-- In your financial_management.php file -->
<div id="reports" class="tab-content">
    <?php 
    // Start a new output buffer
    ob_start();
    include 'financial_reports.php';
    $report_content = ob_get_clean();
    echo $report_content;
    ?>
</div>
    </div>

    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons and tabs
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(tab => {
                        tab.classList.remove('active');
                    });
                    
                    // Add active class to clicked button and corresponding tab
                    this.classList.add('active');
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // If reports tab is accessed directly, activate it
            if(window.location.href.includes('financial_reports.php')) {
                document.querySelector('.tab-button[data-tab="reports"]').click();
            }
        });
    </script>
</body>
</html>