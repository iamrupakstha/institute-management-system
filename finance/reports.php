<?php
session_start();

// Check if the user is logged in and has an institute ID
if (!isset($_SESSION['institute_id'])) {
    header('Location: ../login/select_institute.php');
    exit();
}

$institute_id = $_SESSION['institute_id'];

// Include the database connection file
include 'db_connection.php'; // Ensure this file does NOT close the connection

// Initialize filter variables
$filter_type = isset($_GET['filter_type']) ? $_GET['filter_type'] : 'monthly'; // Default to monthly
$selected_month = isset($_GET['month']) ? $_GET['month'] : date('Y-m'); // Default to current month
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y'); // Default to current year

// Fetch individual income records based on the filter
if ($filter_type === 'monthly') {
    $income_query = $conn->query("
        SELECT id, amount, due_date
        FROM fees
        WHERE institute_id = $institute_id AND DATE_FORMAT(due_date, '%Y-%m') = '$selected_month'
        ORDER BY due_date ASC
    ");
} else {
    $income_query = $conn->query("
        SELECT id, amount, due_date
        FROM fees
        WHERE institute_id = $institute_id AND DATE_FORMAT(due_date, '%Y') = '$selected_year'
        ORDER BY due_date ASC
    ");
}

if (!$income_query) {
    die("Error fetching income data: " . $conn->error);
}

$income_data = [];
$total_income = 0;
while ($row = $income_query->fetch_assoc()) {
    $row['date'] = date("Y-m-d", strtotime($row['due_date'])); // Format date
    $income_data[] = $row;
    $total_income += $row['amount'];
}

// Fetch individual expense records based on the filter
if ($filter_type === 'monthly') {
    $expense_query = $conn->query("
        SELECT id, amount, date
        FROM expenses
        WHERE institute_id = $institute_id AND DATE_FORMAT(date, '%Y-%m') = '$selected_month'
        ORDER BY date ASC
    ");
} else {
    $expense_query = $conn->query("
        SELECT id, amount, date
        FROM expenses
        WHERE institute_id = $institute_id AND DATE_FORMAT(date, '%Y') = '$selected_year'
        ORDER BY date ASC
    ");
}

if (!$expense_query) {
    die("Error fetching expense data: " . $conn->error);
}

$expense_data = [];
$total_expense = 0;
while ($row = $expense_query->fetch_assoc()) {
    $row['date'] = date("Y-m-d", strtotime($row['date'])); // Format date
    $expense_data[] = $row;
    $total_expense += $row['amount'];
}

// Calculate profit/loss
$profit_loss = $total_income - $total_expense;

// Fetch student enrollment data based on the filter
if ($filter_type === 'monthly') {
    $enrollment_query = $conn->query("
        SELECT DATE_FORMAT(class_year, '%Y-%m') AS month, COUNT(id) AS total_enrollment
        FROM students
        WHERE institute_id = $institute_id AND DATE_FORMAT(class_year, '%Y-%m') = '$selected_month'
        GROUP BY DATE_FORMAT(class_year, '%Y-%m')
        ORDER BY class_year ASC
    ");
} else {
    $enrollment_query = $conn->query("
        SELECT DATE_FORMAT(class_year, '%Y-%m') AS month, COUNT(id) AS total_enrollment
        FROM students
        WHERE institute_id = $institute_id AND DATE_FORMAT(class_year, '%Y') = '$selected_year'
        GROUP BY DATE_FORMAT(class_year, '%Y-%m')
        ORDER BY class_year ASC
    ");
}

if (!$enrollment_query) {
    die("Error fetching enrollment data: " . $conn->error);
}

$enrollment_data = [];
$total_enrollment = 0;
while ($row = $enrollment_query->fetch_assoc()) {
    $enrollment_data[] = $row;
    $total_enrollment += $row['total_enrollment'];
}

// Fetch student fee payments based on the filter
if ($filter_type === 'monthly') {
    $student_fees_query = $conn->query("
        SELECT id, amount, due_date
        FROM fees
        WHERE institute_id = $institute_id AND DATE_FORMAT(due_date, '%Y-%m') = '$selected_month'
    ");
} else {
    $student_fees_query = $conn->query("
        SELECT id, amount, due_date
        FROM fees
        WHERE institute_id = $institute_id AND DATE_FORMAT(due_date, '%Y') = '$selected_year'
    ");
}

if (!$student_fees_query) {
    die("Error fetching student fees data: " . $conn->error);
}

$student_fees_data = [];
$student_counter = 1; // Counter for incremental student IDs
while ($row = $student_fees_query->fetch_assoc()) {
    $row['student_id'] = $student_counter++; // Add incremental student ID
    $row['date'] = date("Y-m-d", strtotime($row['due_date'])); // Format date
    $student_fees_data[] = $row;
}

// Close the connection AFTER all queries are executed
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Reports</title>
    <link rel="stylesheet" href="../dashboard/global2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
      :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --warning-color: #f8961e;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gray-color: #6c757d;
            --white-color: #ffffff;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        .container {
            width: 79%;
            margin-left: 305px;
            margin-top: 10px;
            background-color: var(--white-color);
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            position: relative;
            min-height: 90vh;
            overflow-x: hidden;
        }

       /* Reports Container Styles */
.reports-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 25px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.reports-header {
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
    text-align: center;
    animation: fadeInUp 0.5s ease forwards;
}

.reports-header h1 {
    color: #2c3e50;
    font-size: 28px;
    font-weight: 700;
    margin-top: -20px;
    margin-bottom: 10px;
    text-align: center;
}

/* Filter Form Styles */
.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.filter-form label {
    font-weight: 600;
    color: #495057;
    margin-right: 8px;
}

.filter-form select,
.filter-form input[type="month"],
.filter-form input[type="number"] {
    padding: 10px 15px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.3s ease;
    background-color: #ffffff;
}

.filter-form select:focus,
.filter-form input:focus {
    border-color: #4361ee;
    outline: none;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.25);
}

.filter-form button {
    background-color: #4361ee;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-form button:hover {
    background-color: #3a56d4;
    transform: translateY(-2px);
}

/* Summary Section Styles */
.summary-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.summary-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    border-left: 5px solid #4361ee;
}

.summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.summary-card h3 {
    margin-top: 0;
    color: #6c757d;
    font-size: 16px;
    font-weight: 600;
}

.summary-card .value {
    font-size: 28px;
    font-weight: 700;
    margin: 10px 0;
    color: #2c3e50;
}

.summary-card .trend {
    display: flex;
    align-items: center;
    font-size: 14px;
}

.trend.up {
    color: #28a745;
}

.trend.down {
    color: #dc3545;
}

.trend i {
    margin-right: 5px;
}

/* Chart Containers */
.chart-container {
    margin-bottom: 40px;
    padding: 20px;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}

.chart-container h2 {
    color: #2c3e50;
    font-size: 22px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    .reports-container {
        padding: 20px;
    }
    
    .summary-section {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .filter-form {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .summary-section {
        grid-template-columns: 1fr;
    }
    
    .chart-container {
        padding: 15px;
    }
}

@media (max-width: 576px) {
    .reports-container {
        padding: 15px;
    }
    
    .reports-header h1 {
        font-size: 24px;
    }
    
    .chart-container h2 {
        font-size: 20px;
    }
}

/* Animation Effects */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.summary-card, .chart-container {
    animation: fadeInUp 0.5s ease forwards;
    opacity: 0;
}

.summary-card:nth-child(1) { animation-delay: 0.1s; }
.summary-card:nth-child(2) { animation-delay: 0.2s; }
.summary-card:nth-child(3) { animation-delay: 0.3s; }
.summary-card:nth-child(4) { animation-delay: 0.4s; }
.chart-container:nth-child(1) { animation-delay: 0.2s; }
.chart-container:nth-child(2) { animation-delay: 0.3s; }

    </style>
</head>
<body>
<?php include '../dashboard/sidebar1.php'; ?>
    <?php include '../dashboard/headerfooter1.php'; ?>


    <div class="container">
        <div class="chart-container">
            <h1>Financial Reports</h1>
            <hr>

            <!-- Filter Form -->
            <form method="get" action="" class="filter-form">
                <label for="filter_type">Filter By:</label>
                <select name="filter_type" id="filter_type">
                    <option value="monthly" <?php echo $filter_type === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                    <option value="yearly" <?php echo $filter_type === 'yearly' ? 'selected' : ''; ?>>Yearly</option>
                </select>

                <?php if ($filter_type === 'monthly'): ?>
                    <label for="month">Month:</label>
                    <input type="month" name="month" value="<?php echo $selected_month; ?>">
                <?php else: ?>
                    <label for="year">Year:</label>
                    <select name="year">
                        <?php for ($y = 2020; $y <= date('Y'); $y++): ?>
                            <option value="<?php echo $y; ?>" <?php echo $y == $selected_year ? 'selected' : ''; ?>>
                                <?php echo $y; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                <?php endif; ?>

                <button type="submit">Apply Filter</button>
            </form>

            <!-- Summary Section -->
            <div class="summary">
                <p><strong>Total Student Enrollment: <?php echo $total_enrollment; ?></strong></p>
                <p><strong>Profit/Loss: Rs. <?php echo number_format($profit_loss, 2); ?></strong></p>
            </div>

            <!-- Line Chart - Income vs Expenses -->
            <h2>Income vs Expenses</h2>
            <p><strong>Total Income: Rs. <?php echo number_format($total_income, 2); ?></strong></p>
            <p><strong>Total Expenses: Rs. <?php echo number_format($total_expense, 2); ?></strong></p>
            <canvas id="lineChart"></canvas>

            <!-- Scatter Chart - Student Fee Payments -->
            <h2>Student Fee Incomes</h2>
            <canvas id="scatterChart"></canvas>
        </div>
    </div>

    <script>
        // Pass PHP data to JavaScript
        const incomeData = <?php echo json_encode($income_data); ?>;
        const expenseData = <?php echo json_encode($expense_data); ?>;
        const enrollmentData = <?php echo json_encode($enrollment_data); ?>;
        const studentFeesData = <?php echo json_encode($student_fees_data); ?>;

        // Prepare data for the line chart (Income and Expenses)
        const lineChartLabels = [...new Set([...incomeData.map(item => item.date), ...expenseData.map(item => item.date)])].sort();
        const lineChartIncome = lineChartLabels.map(date => {
            const record = incomeData.find(item => item.date === date);
            return record ? record.amount : null;
        });
        const lineChartExpense = lineChartLabels.map(date => {
            const record = expenseData.find(item => item.date === date);
            return record ? record.amount : null;
        });

        // Line Chart
        const lineChartCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineChartCtx, {
            type: 'line',
            data: {
                labels: lineChartLabels,
                datasets: [
                    {
                        label: 'Income',
                        data: lineChartIncome,
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderWidth: 2,
                        fill: true,
                    },
                    {
                        label: 'Expenses',
                        data: lineChartExpense,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderWidth: 2,
                        fill: true,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Income vs Expenses'
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Amount (Rs.)'
                        }
                    }
                }
            }
        });

        // Scatter Chart - Student Fee Payments (with connecting lines)
const scatterChartCtx = document.getElementById('scatterChart').getContext('2d');
new Chart(scatterChartCtx, {
    type: 'line', // Use line chart instead of scatter
    data: {
        labels: studentFeesData.map(item => `Student ${item.student_id}`), // X-axis labels
        datasets: [{
            label: 'Student Fee Payments',
            data: studentFeesData.map(item => item.amount), // Y-axis data
            backgroundColor: 'rgba(54, 162, 235, 0.8)', // Point color
            borderColor: 'rgba(54, 162, 235, 1)', // Line color
            borderWidth: 2, // Line width
            fill: false, // Do not fill under the line
            pointRadius: 5, // Size of the points
            pointHoverRadius: 7, // Size of the points on hover
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Student Fee Payments'
            }
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'Student ID'
                }
            },
            y: {
                title: {
                    display: true,
                    text: 'Fee Amount (Rs.)'
                }
            }
        }
    }
});
    </script>
</body>
</html>