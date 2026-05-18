<?php
// idcard/print.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
checkRole(['admin', 'teacher']);

if (!isset($_GET['id'])) {
    die("Student ID required.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();

if (!$student) {
    die("Student not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ID Card - <?php echo htmlspecialchars($student['student_id_number']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eee;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .id-card {
            width: 350px;
            height: 220px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            padding: 20px;
            display: flex;
            align-items: center;
            border: 1px solid #ccc;
            position: relative;
            background: radial-gradient(circle at 10% 20%, rgb(242, 246, 252) 0%, rgb(255, 255, 255) 90%);
        }
        .photo {
            width: 100px;
            height: 100px;
            border-radius: 5px;
            border: 2px solid #333;
            overflow: hidden;
            margin-right: 20px;
            background-color: #ddd;
        }
        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .details {
            flex: 1;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
            text-transform: uppercase;
            border-bottom: 2px solid #3498db;
            display: inline-block;
            padding-bottom: 2px;
        }
        .student-name {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            margin: 10px 0 5px 0;
        }
        .info {
            font-size: 14px;
            color: #555;
            margin-bottom: 3px;
        }
        .id-number {
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            color: #e74c3c;
            margin-top: 10px;
        }
        .footer-note {
            position: absolute;
            bottom: 10px;
            right: 20px;
            font-size: 10px;
            color: #999;
        }
        @media print {
            body { background: none; }
            .id-card { box-shadow: none; border: 1px solid #000; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="id-card">
        <div class="photo">
            <?php if ($student['photo']): ?>
                <img src="../assets/uploads/<?php echo $student['photo']; ?>" alt="Photo">
            <?php else: ?>
                <!-- Placeholder if no photo -->
                <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#777; font-size:12px;">No Photo</div>
            <?php endif; ?>
        </div>
        <div class="details">
            <div class="school-name"><?php echo SITE_NAME; ?></div>
            <div class="student-name"><?php echo htmlspecialchars($student['name']); ?></div>
            <div class="info">Class: <?php echo htmlspecialchars($student['class_name']); ?></div>
            <div class="info">Gender: <?php echo htmlspecialchars($student['gender']); ?></div>
            <div class="id-number">ID: <?php echo htmlspecialchars($student['student_id_number']); ?></div>
        </div>
        <div class="footer-note">Valid Student</div>
    </div>

</body>
</html>
