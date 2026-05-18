<?php
// includes/auth.php
// Helper functions for authentication and redirection

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

function checkRole($allowed_roles) {
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        // If user is not in the allowed roles, redirect them to their own dashboard or logout
        header("Location: ../logout.php"); 
        exit();
    }
}

// Redirect if already logged in (used in login page)
function redirectIfLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        $role = $_SESSION['role'];
        if ($role == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($role == 'teacher') {
            header("Location: teacher/dashboard.php");
        } elseif ($role == 'finance') {
            header("Location: finance/dashboard.php");
        }
        exit();
    }
}
?>
