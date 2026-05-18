<?php
// admin/subjects.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['admin']);

$error = '';
$success = '';

// Handle Add Subject
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_subject'])) {
    $subject_name = trim($_POST['subject_name']);
    if (!empty($subject_name)) {
        $stmt = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
        $stmt->bind_param("s", $subject_name);
        if ($stmt->execute()) {
            $success = "Subject added successfully.";
        } else {
            $error = "Error adding subject. It might already exist.";
        }
        $stmt->close();
    } else {
        $error = "Subject name cannot be empty.";
    }
}

// Handle Delete Subject
if (isset($_GET['delete'])) {
    $subject_id = intval($_GET['delete']);
    $conn->query("DELETE FROM subjects WHERE id = $subject_id");
    header("Location: subjects.php");
    exit();
}

$pageTitle = "Manage Subjects";
require_once '../includes/header.php';
?>

<h2>Manage Subjects</h2>

<?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card" style="margin-bottom: 20px; max-width: 500px;">
    <h3>Add New Subject</h3>
    <form action="subjects.php" method="POST">
        <div class="form-group">
            <input type="text" name="subject_name" placeholder="Subject Name (e.g., Math)" required>
        </div>
        <button type="submit" name="add_subject" class="btn">Add Subject</button>
    </form>
</div>

<h3>All Subjects</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT * FROM subjects ORDER BY id ASC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
            <td class="action-links">
                <a href="subjects.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" style="color: red;">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
