<?php
// teacher/dashboard.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['teacher']);

$user_id = $_SESSION['user_id'];

// Get Teacher Profile ID
$stmt = $conn->prepare("SELECT id, name FROM teachers WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$teacher = $res->fetch_assoc();
$stmt->close();

if (!$teacher) {
    echo "Teacher profile not found for this user. Please contact Admin.";
    exit();
}

$teacher_id = $teacher['id'];
$teacher_name = $teacher['name'];

$pageTitle = "Teacher Dashboard";
require_once '../includes/header.php';
?>

<div class="dashboard-header">
    <h2>Teacher Dashboard</h2>
    <p>Welcome, Mr./Mrs. <?php echo htmlspecialchars($teacher_name); ?></p>
</div>

<div class="dashboard-cards">
    <div class="card">
        <h3>My Students</h3>
        <p>View Classes</p>
        <a href="students.php" class="btn">View Students</a>
    </div>
    <div class="card">
        <h3>Attendance</h3>
        <p>Mark Daily</p>
        <a href="attendance.php" class="btn">Take Attendance</a>
    </div>
    <div class="card">
        <h3>Marks</h3>
        <p>Enter Results</p>
        <a href="marks.php" class="btn">Enter Marks</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
