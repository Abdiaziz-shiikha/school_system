<?php
// idcard/generate.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
// Allowed for Admin and maybe Teachers? Let's say Admin only for now, or both.
checkRole(['admin', 'teacher']);

$pageTitle = "Generate ID Card";
require_once '../includes/header.php';

$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
?>

<h2>Generate Student ID Cards</h2>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="generate.php">
        <label>Filter by Class:</label>
        <select name="class_id" onchange="this.form.submit()">
            <option value="">-- Select Class --</option>
            <?php
            $classes = $conn->query("SELECT * FROM classes");
            while ($c = $classes->fetch_assoc()) {
                $sel = ($class_id == $c['id']) ? 'selected' : '';
                echo "<option value='{$c['id']}' $sel>{$c['class_name']}</option>";
            }
            ?>
        </select>
    </form>
</div>

<?php if ($class_id > 0): ?>
    <h3>Students in Class</h3>
    <table>
        <thead>
            <tr>
                <th>ID Number</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $students = $conn->query("SELECT * FROM students WHERE class_id = $class_id");
            while ($s = $students->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo htmlspecialchars($s['student_id_number']); ?></td>
                <td><?php echo htmlspecialchars($s['name']); ?></td>
                <td>
                    <a href="print.php?id=<?php echo $s['id']; ?>" target="_blank" class="btn" style="padding: 5px 10px; font-size: 0.9rem;">Generate ID</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
