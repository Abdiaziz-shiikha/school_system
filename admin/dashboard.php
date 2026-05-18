<?php
// admin/dashboard.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['admin']);

$pageTitle = "Admin Dashboard";
require_once '../includes/header.php';

// Fetch statistics
$student_count = $conn->query("SELECT COUNT(*) FROM students")->fetch_row()[0];
$teacher_count = $conn->query("SELECT COUNT(*) FROM teachers")->fetch_row()[0];
$class_count = $conn->query("SELECT COUNT(*) FROM classes")->fetch_row()[0];
$subject_count = $conn->query("SELECT COUNT(*) FROM subjects")->fetch_row()[0];
?>

<div class="dashboard-header">
    <h2>Admin Dashboard</h2>
    <p>Welcome to the School Administration Panel.</p>
</div>

<div class="dashboard-cards">
    <div class="card">
        <h3>Students</h3>
        <p><?php echo $student_count; ?></p>
        <a href="students.php" class="btn">Manage Students</a>
    </div>
    <div class="card">
        <h3>Teachers</h3>
        <p><?php echo $teacher_count; ?></p>
        <a href="teachers.php" class="btn">Manage Teachers</a>
    </div>
    <div class="card">
        <h3>Classes</h3>
        <p><?php echo $class_count; ?></p>
        <a href="classes.php" class="btn">Manage Classes</a>
    </div>
    <div class="card">
        <h3>Subjects</h3>
        <p><?php echo $subject_count; ?></p>
        <a href="subjects.php" class="btn">Manage Subjects</a>
    </div>
    <div class="card">
        <h3>System Users</h3>
        <p>Manage Logins</p>
        <a href="users.php" class="btn">Manage Users</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
