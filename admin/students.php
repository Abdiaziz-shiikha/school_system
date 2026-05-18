<?php
// admin/students.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['admin']);

$error = '';
$success = '';

// Handle Add Student
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $student_id_number = trim($_POST['student_id_number']);
    $class_id = intval($_POST['class_id']);
    $gender = $_POST['gender'];
    $is_free = isset($_POST['is_free']) ? 1 : 0;
    
    // Photo handling
    $photo_path = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "../assets/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $new_filename = "student_" . time() . "_" . rand(100, 999) . "." . $file_ext;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $photo_path = $new_filename;
        }
    }

    if (!empty($name) && !empty($student_id_number) && $class_id > 0) {
        $stmt = $conn->prepare("INSERT INTO students (name, student_id_number, class_id, gender, is_free, photo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisis", $name, $student_id_number, $class_id, $gender, $is_free, $photo_path);
        
        if ($stmt->execute()) {
            $success = "Student added successfully.";
        } else {
            $error = "Error adding student. ID Number might duplicate.";
        }
        $stmt->close();
    } else {
        $error = "Name, ID Number and Class are required.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id = $id");
    header("Location: students.php");
    exit();
}

$pageTitle = "Manage Students";
require_once '../includes/header.php';

// Fetch Classes
$classes_res = $conn->query("SELECT * FROM classes ORDER BY class_name");
?>

<h2>Manage Students</h2>

<?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card" style="margin-bottom: 20px; max-width: 600px;">
    <h3>Register New Student</h3>
    <form action="students.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Student ID Number</label>
            <input type="text" name="student_id_number" required>
        </div>
        <div class="form-group">
            <label>Class</label>
            <select name="class_id" required>
                <option value="">-- Select Class --</option>
                <?php while ($c = $classes_res->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['class_name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Gender</label>
            <select name="gender" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_free" value="1"> Free Student (No Fees)
            </label>
        </div>
        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo" accept="image/*">
        </div>
        <button type="submit" name="add_student" class="btn">Add Student</button>
    </form>
</div>

<h3>Student List</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Photo</th>
            <th>Name</th>
            <th>ID Number</th>
            <th>Class</th>
            <th>Is Free</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("
            SELECT s.*, c.class_name 
            FROM students s 
            LEFT JOIN classes c ON s.class_id = c.id 
            ORDER BY s.id DESC
        ");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
                <?php if ($row['photo']): ?>
                    <img src="../assets/uploads/<?php echo $row['photo']; ?>" width="50" height="50" style="object-fit:cover; border-radius:50%;">
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['student_id_number']); ?></td>
            <td><?php echo htmlspecialchars($row['class_name']); ?></td>
            <td>
                <?php if ($row['is_free']): ?>
                    <span style="color: green; font-weight: bold;">YES</span>
                <?php else: ?>
                    NO
                <?php endif; ?>
            </td>
            <td class="action-links">
                <a href="students.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" style="color: red;">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
