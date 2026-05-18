<?php
// teacher/attendance.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['teacher']);

$success = '';
$error = '';

// Handle Attendance Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_attendance'])) {
    $date = $_POST['date'];
    $attendance_data = $_POST['status']; // Array [student_id => status]

    if (!empty($date) && !empty($attendance_data)) {
        // Prepare statement
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
        
        foreach ($attendance_data as $student_id => $status) {
            // Optional: Check if already exists for this date/student to prevent duplicates
            // For simplicity, we assume one entry per day or just insert.
            // A better way is DELETE FROM attendance WHERE ... then INSERT.
            
            $stmt->bind_param("iss", $student_id, $date, $status);
            $stmt->execute();
        }
        
        $stmt->close();
        $success = "Attendance recorded successfully for " . $date;
    } else {
        $error = "Please select date and statuses.";
    }
}

$pageTitle = "Take Attendance";
require_once '../includes/header.php';

// Select Class to take attendance for
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
?>

<h2>Daily Attendance</h2>

<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="attendance.php">
        <label>Select Class:</label>
        <select name="class_id" required>
            <option value="">-- Select --</option>
            <?php
            $classes = $conn->query("SELECT * FROM classes");
            while ($c = $classes->fetch_assoc()) {
                $selected = ($class_id == $c['id']) ? 'selected' : '';
                echo "<option value='{$c['id']}' $selected>{$c['class_name']}</option>";
            }
            ?>
        </select>
        <button type="submit" class="btn" style="margin-top: 5px;">Load Students</button>
    </form>
</div>

<?php if ($class_id > 0): ?>
    <form action="attendance.php?class_id=<?php echo $class_id; ?>" method="POST">
        <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
        
        <div class="form-group" style="max-width: 300px;">
            <label>Date:</label>
            <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $students = $conn->query("SELECT id, name FROM students WHERE class_id = $class_id ORDER BY name");
                while ($s = $students->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($s['name']); ?></td>
                    <td>
                        <label><input type="radio" name="status[<?php echo $s['id']; ?>]" value="Present" checked> Present</label>
                        <label><input type="radio" name="status[<?php echo $s['id']; ?>]" value="Absent" style="margin-left: 10px; color: red;"> Absent</label>
                        <label><input type="radio" name="status[<?php echo $s['id']; ?>]" value="Late" style="margin-left: 10px; color: orange;"> Late</label>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <button type="submit" name="submit_attendance" class="btn" style="margin-top: 20px;">Save Attendance</button>
    </form>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
