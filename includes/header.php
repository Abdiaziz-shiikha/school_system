<?php
// includes/header.php
// This file is included in all pages to show the HTML head and navigation.
// Assumes $pageTitle is set before including.
if (!isset($pageTitle)) {
    $pageTitle = 'School Management System';
}
?>
<?php
// Determine base path for resources and links
$basePath = '../';
if (file_exists('includes/config.php') || file_exists('assets/css/style.css')) {
    $basePath = './';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?></title>
    <!-- Basic CSS -->
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>
<body>

<div class="main-container">
    <?php if (isset($_SESSION['user_id'])): ?>
    <header class="main-header">
        <div class="logo">
            <h2><?php echo SITE_NAME; ?></h2>
        </div>
        <nav class="top-nav">
            <ul class="nav-links">
                <!-- Common Link -->
                <li><a href="<?php echo $basePath; ?>logout.php" style="color: red;">Logout</a></li>
            </ul>
        </nav>
    </header>
    
    <!-- Secondary Navigation Bar -->
    <nav class="sub-nav">
        <ul>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <li><a href="<?php echo $basePath; ?>admin/dashboard.php">Dashboard</a></li>
                <li><a href="<?php echo $basePath; ?>admin/students.php">Students</a></li>
                <li><a href="<?php echo $basePath; ?>admin/teachers.php">Teachers</a></li>
                <li><a href="<?php echo $basePath; ?>admin/classes.php">Classes</a></li>
                <li><a href="<?php echo $basePath; ?>admin/subjects.php">Subjects</a></li>
                <li><a href="<?php echo $basePath; ?>admin/users.php">Users</a></li>
                <li><a href="<?php echo $basePath; ?>idcard/generate.php">ID Cards</a></li>
            <?php elseif ($_SESSION['role'] == 'teacher'): ?>
                <li><a href="<?php echo $basePath; ?>teacher/dashboard.php">Dashboard</a></li>
                <li><a href="<?php echo $basePath; ?>teacher/students.php">My Students</a></li>
                <li><a href="<?php echo $basePath; ?>teacher/attendance.php">Attendance</a></li>
                <li><a href="<?php echo $basePath; ?>teacher/marks.php">Marks</a></li>
            <?php elseif ($_SESSION['role'] == 'finance'): ?>
                <li><a href="<?php echo $basePath; ?>finance/dashboard.php">Dashboard</a></li>
                <li><a href="<?php echo $basePath; ?>finance/payments.php">Payments</a></li>
                <li><a href="<?php echo $basePath; ?>finance/reports.php">Reports</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>

    <div class="content-wrapper">
