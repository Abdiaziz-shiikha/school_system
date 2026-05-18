<?php
// admin/classes.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['admin']);

$error = '';
$success = '';

// Handle Add Class
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_class'])) {
    $class_name = trim($_POST['class_name']);
    if (!empty($class_name)) {
        $stmt = $conn->prepare("INSERT INTO classes (class_name) VALUES (?)");
        $stmt->bind_param("s", $class_name);
        if ($stmt->execute()) {
            $success = "Class added successfully.";
        } else {
            $error = "Error adding class. It might already exist.";
        }
        $stmt->close();
    } else {
        $error = "Class name cannot be empty.";
    }
}

// Handle Delete Class
if (isset($_GET['delete'])) {
    $class_id = intval($_GET['delete']);
    $conn->query("DELETE FROM classes WHERE id = $class_id");
    header("Location: classes.php");
    exit();
}

$pageTitle = "Manage Classes";
require_once '../includes/header.php';
?>

<h2>Manage Classes</h2>

<?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card" style="margin-bottom: 20px; max-width: 500px;">
    <h3>Add New Class</h3>
    <form action="classes.php" method="POST">
        <div class="form-group">
            <input type="text" name="class_name" placeholder="Class Name (e.g., Class 1)" required>
        </div>
        <button type="submit" name="add_class" class="btn">Add Class</button>
    </form>
</div>

<h3>All Classes</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Class Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT * FROM classes ORDER BY id ASC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['class_name']); ?></td>
            <td class="action-links">
                <a href="classes.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" style="color: red;">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
