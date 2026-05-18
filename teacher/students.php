<?php
// teacher/students.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['teacher']);

// For procedural simplicity, we show ALL students grouped by Class.
// In a real system, we might only show classes assigned to this teacher via 'teacher_subjects'.

$pageTitle = "My Students";
require_once '../includes/header.php';

// Filter by Class
$class_filter = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
$classes = $conn->query("SELECT * FROM classes");
?>

<h2>Students List</h2>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="students.php">
        <label>Filter by Class:</label>
        <select name="class_id" onchange="this.form.submit()">
            <option value="0">All Classes</option>
            <?php while ($c = $classes->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>" <?php if ($class_filter == $c['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($c['class_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID Number</th>
            <th>Name</th>
            <th>Class</th>
            <th>Gender</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id";
        if ($class_filter > 0) {
            $sql .= " WHERE s.class_id = $class_filter";
        }
        $sql .= " ORDER BY c.class_name, s.name";
        
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['student_id_number']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                <td><?php echo $row['gender']; ?></td>
            </tr>
            <?php endwhile; 
        } else {
            echo "<tr><td colspan='4'>No students found.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
