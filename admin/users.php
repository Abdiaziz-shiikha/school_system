<?php
// admin/users.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['admin']);

$error = '';
$success = '';

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (!empty($username) && !empty($password) && !empty($role)) {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashed_password, $role);
        
        if ($stmt->execute()) {
            $success = "User added successfully.";
        } else {
            $error = "Error adding user. Username might already exist.";
        }
        $stmt->close();
    } else {
        $error = "All fields are required.";
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    // Prevent deleting self
    if ($user_id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id = $user_id");
        header("Location: users.php");
        exit();
    } else {
        $error = "You cannot delete your own account.";
    }
}

$pageTitle = "Manage Users";
require_once '../includes/header.php';
?>

<h2>Manage Users</h2>

<?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card" style="margin-bottom: 20px; max-width: 500px;">
    <h3>Add New User</h3>
    <form action="users.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="teacher">Teacher</option>
                <option value="finance">Finance</option>
            </select>
        </div>
        <button type="submit" name="add_user" class="btn">Add User</button>
    </form>
</div>

<h3>All Users</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT id, username, role, created_at FROM users ORDER BY id ASC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo ucfirst($row['role']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td class="action-links">
                <?php if ($row['id'] != $_SESSION['user_id']): ?>
                    <a href="users.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure? This will delete linked teacher records if any.')" style="color: red;">Delete</a>
                <?php else: ?>
                    <span style="color: grey;">(Current)</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
