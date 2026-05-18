<?php
// teacher/marks.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['teacher']);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_marks'])) {
    $subject_id = $_POST['subject_id'];
    $exam_type = $_POST['exam_type'];
    $marks_data = $_POST['mark']; // Array [student_id => mark]

    if (!empty($subject_id) && !empty($exam_type) && !empty($marks_data)) {
        $stmt = $conn->prepare("INSERT INTO marks (student_id, subject_id, mark, exam_type) VALUES (?, ?, ?, ?)");
        
        foreach ($marks_data as $student_id => $mark) {
            // Again, ideally checking/updating existing marks
            $val = floatval($mark);
            $stmt->bind_param("iids", $student_id, $subject_id, $val, $exam_type);
            $stmt->execute();
        }
        $stmt->close();
        $success = "Marks saved successfully.";
    } else {
        $error = "Please fill all fields.";
    }
}

$pageTitle = "Enter Marks";
require_once '../includes/header.php';

$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
?>

<h2>Enter Exam Marks</h2>

<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="marks.php">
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
    <form action="marks.php?class_id=<?php echo $class_id; ?>" method="POST">
        <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
        
        <div class="form-group" style="max-width: 300px;">
            <label>Subject:</label>
            <select name="subject_id" required>
                <?php
                $subjs = $conn->query("SELECT * FROM subjects");
                while ($sub = $subjs->fetch_assoc()) {
                    echo "<option value='{$sub['id']}'>{$sub['subject_name']}</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="form-group" style="max-width: 300px;">
            <label>Exam Type:</label>
            <select name="exam_type" required>
                <option value="Term 1 Midterm">Term 1 Midterm</option>
                <option value="Term 1 Final">Term 1 Final</option>
                <option value="Term 2 Midterm">Term 2 Midterm</option>
                <option value="Term 2 Final">Term 2 Final</option>
            </select>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Mark (0-100)</th>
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
                        <input type="number" name="mark[<?php echo $s['id']; ?>]" step="0.01" min="0" max="100" style="width: 100px;" required>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <button type="submit" name="save_marks" class="btn" style="margin-top: 20px;">Save Marks</button>
    </form>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
