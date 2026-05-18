<?php
// admin/teachers.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['admin']);

$error = '';
$success = '';

// Handle Add Teacher
// Note: In a real system you'd probably select an existing user or create one on the fly.
// Here we will ask to select an existing user with role 'teacher' who is not yet assigned.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_teacher'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $user_id = intval($_POST['user_id']);

    if (!empty($name) && $user_id > 0) {
        $stmt = $conn->prepare("INSERT INTO teachers (user_id, name, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $name, $phone);
        
        if ($stmt->execute()) {
            $success = "Teacher added successfully.";
        } else {
            $error = "Error adding teacher.";
        }
        $stmt->close();
    } else {
        $error = "Name and User Account are required.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM teachers WHERE id = $id");
    header("Location: teachers.php");
    exit();
}

$pageTitle = "Manage Teachers";
require_once '../includes/header.php';

// Fetch users with role 'teacher' not yet assigned to a teacher profile
$users_result = $conn->query("
    SELECT u.id, u.username 
    FROM users u 
    LEFT JOIN teachers t ON u.id = t.user_id 
    WHERE u.role = 'teacher' AND t.id IS NULL
");
?>

<h2>Manage Teachers</h2>

<?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card" style="margin-bottom: 20px; max-width: 600px;">
    <h3>Register New Teacher</h3>
    <form action="teachers.php" method="POST">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone">
        </div>
        <div class="form-group">
            <label>Link User Account (Role: Teacher)</label>
            <select name="user_id" required>
                <option value="">-- Select User Account --</option>
                <?php while ($u = $users_result->fetch_assoc()): ?>
                    <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['username']); ?></option>
                <?php endwhile; ?>
            </select>
            <small>Only unassigned 'teacher' users appear here. Create a user first in <a href="users.php">Users</a>.</small>
        </div>
        <button type="submit" name="add_teacher" class="btn">Add Teacher</button>
    </form>
</div>

<h3>Teacher List</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Username</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("
            SELECT t.*, u.username 
            FROM teachers t 
            LEFT JOIN users u ON t.user_id = u.id 
            ORDER BY t.id ASC
        ");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td class="action-links">
                <a href="teachers.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" style="color: red;">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
