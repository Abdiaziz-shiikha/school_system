<?php
// finance/dashboard.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['finance', 'admin']); // Admin should also see this maybe? But strictly finance role.

$pageTitle = "Finance Dashboard";
require_once '../includes/header.php';

// Calculate Total Revenue this month
$current_month = date('F Y');
$stmt = $conn->prepare("SELECT SUM(amount) FROM payments WHERE month = ?");
$stmt->bind_param("s", $current_month);
$stmt->execute();
$stmt->bind_result($month_revenue);
$stmt->fetch();
$stmt->close();

$month_revenue = $month_revenue ? $month_revenue : 0;

// Total students
$total_students = $conn->query("SELECT COUNT(*) FROM students")->fetch_row()[0];
// Free students
$free_students = $conn->query("SELECT COUNT(*) FROM students WHERE is_free = 1")->fetch_row()[0];
?>

<div class="dashboard-header">
    <h2>Finance Dashboard</h2>
    <p>Manage School Finances</p>
</div>

<div class="dashboard-cards">
    <div class="card">
        <h3>Collections (<?php echo date('M Y'); ?>)</h3>
        <p>$<?php echo number_format($month_revenue, 2); ?></p>
        <a href="reports.php" class="btn">View Reports</a>
    </div>
    <div class="card">
        <h3>New Payment</h3>
        <p>Collect Fees</p>
        <a href="payments.php" class="btn">Record Payment</a>
    </div>
    <div class="card">
        <h3>Paid/Unpaid</h3>
        <p>Check Status</p>
        <a href="reports.php" class="btn">Check Defaulters</a>
    </div>
    <div class="card">
        <h3>Free Students</h3>
        <p><?php echo $free_students; ?> Students</p>
        <small>Excluded from fees</small>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
