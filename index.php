<?php
// index.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    // Redirect based on role
    $role = $_SESSION['role'];
    if ($role == 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($role == 'teacher') {
        header("Location: teacher/dashboard.php");
    } elseif ($role == 'finance') {
        header("Location: finance/dashboard.php");
    }
    exit();
} else {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}
?>
