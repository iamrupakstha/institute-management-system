<?php

// Check if the user is logged in and has an institute ID
if (!isset($_SESSION['institute_id'])) {
    header('Location:../login/select_institute.php');
    exit();
}

$institute_id = $_SESSION['institute_id'];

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

// Handle delete action for income records
if (isset($_GET['delete_income'])) {
    $delete_id = intval($_GET['delete_income']);
    $delete_query = $conn->query("DELETE FROM fees WHERE id = $delete_id AND institute_id = $institute_id");
    if ($delete_query) {
        $_SESSION['success_message'] = "Income record deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting income record: " . $conn->error;
    }
    header("Location: " . $_SERVER['PHP_SELF']); // Redirect to the same page
    exit();
}

// Handle delete action for expense records
if (isset($_GET['delete_expense'])) {
    $delete_id = intval($_GET['delete_expense']);
    $delete_query = $conn->query("DELETE FROM expenses WHERE id = $delete_id AND institute_id = $institute_id");
    if ($delete_query) {
        $_SESSION['success_message'] = "Expense record deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting expense record: " . $conn->error;
    }
    header("Location: " . $_SERVER['PHP_SELF']); // Redirect to the same page
    exit();
}

// Initialize variables
$month = isset($_GET['month']) ? intval($_GET['month']) : date('m'); // Default to current month
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y'); // Default to current year

// Fetch income (fees) records for the selected month and year
$income_query = $conn->query("
    SELECT * FROM fees 
    WHERE MONTH(due_date) = $month AND YEAR(due_date) = $year AND institute_id = $institute_id
    ORDER BY due_date ASC
");

$total_income = 0;
$income_records = [];
if ($income_query->num_rows > 0) {
    while ($row = $income_query->fetch_assoc()) {
        $income_records[] = $row;
        $total_income += $row['amount'];
    }
}

// Fetch expense records for the selected month and year
$expense_query = $conn->query("
    SELECT * FROM expenses 
    WHERE MONTH(date) = $month AND YEAR(date) = $year AND institute_id = $institute_id
    ORDER BY date ASC
");

$total_expense = 0;
$expense_records = [];
if ($expense_query->num_rows > 0) {
    while ($row = $expense_query->fetch_assoc()) {
        $expense_records[] = $row;
        $total_expense += $row['amount'];
    }
}

// Calculate net balance
$net_balance = $total_income - $total_expense;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Reports</title>
    <style>
        /* Add your CSS styles here */
        .report-container {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .filter-form {
            margin-bottom: 20px;
            text-align: center;
        }

        .filter-form label {
            margin-right: 10px;
            font-weight: bold;
        }

        .filter-form select, .filter-form button {
            padding: 8px 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-right: 10px;
        }

        .filter-form button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .filter-form button:hover {
            background-color: #0056b3;
        }

        .report-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .report-section {
            flex: 1;
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .report-section h2 {
            margin-top: 0;
            margin-bottom: 15px;
            color: #333;
            font-size: 24px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: rgb(88, 167, 252);
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .net-balance {
            text-align: center;
            margin-top: 20px;
            padding: 20px;
            background-color: #e3f2fd;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .net-balance h2 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #333;
            font-size: 24px;
        }

        .net-balance p {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
        }

        .delete-btn {
            background-color: #ff4d4d;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .delete-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <h1>Financial Reports for <?php echo date("F Y", mktime(0, 0, 0, $month, 1, $year)); ?></h1>

        <!-- Filter Form -->
        <form method="get" action="" class="filter-form">
            <label for="month">Month:</label>
            <select name="month" id="month">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo $m; ?>" <?php echo $m == $month ? 'selected' : ''; ?>>
                        <?php echo date("F", mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                <?php endfor; ?>
            </select>

            <label for="year">Year:</label>
            <select name="year" id="year">
                <?php for ($y = 2020; $y <= date('Y'); $y++): ?>
                    <option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>>
                        <?php echo $y; ?>
                    </option>
                <?php endfor; ?>
            </select>

            <button type="submit">Filter</button>
        </form>

        <!-- Income Records -->
        <div class="report-section">
            <h2>Income Records</h2>
            <?php if (count($income_records) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($income_records as $record): ?>
                            <tr>
                                <td><?php echo $record['id']; ?></td>
                                <td><?php echo $record['full_name']; ?></td>
                                <td><?php echo $record['fee_type']; ?></td>
                                <td>Rs. <?php echo number_format($record['amount'], 2); ?></td>
                                <td><?php echo date("d-m-Y", strtotime($record['due_date'])); ?></td>
                                <td>
                                    <a href="?delete_income=<?php echo $record['id']; ?>&month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No income records found for this period.</p>
            <?php endif; ?>
            <p><strong>Total Income: Rs. <?php echo number_format($total_income, 2); ?></strong></p>
        </div>

        <!-- Expense Records -->
        <div class="report-section">
            <h2>Expense Records</h2>
            <?php if (count($expense_records) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Department</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expense_records as $record): ?>
                            <tr>
                                <td><?php echo $record['id']; ?></td>
                                <td><?php echo $record['description']; ?></td>
                                <td>Rs. <?php echo number_format($record['amount'], 2); ?></td>
                                <td><?php echo date("d-m-Y", strtotime($record['date'])); ?></td>
                                <td><?php echo $record['department']; ?></td>
                                <td>
                                    <a href="?delete_expense=<?php echo $record['id']; ?>&month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No expense records found for this period.</p>
            <?php endif; ?>
            <p><strong>Total Expenses: Rs. <?php echo number_format($total_expense, 2); ?></strong></p>
        </div>

        <!-- Net Balance -->
        <div class="report-section">
            <h2>Net Balance</h2>
            <p><strong>Net Balance: Rs. <?php echo number_format($net_balance, 2); ?></strong></p>
        </div>
    </div>
</body>
</html>