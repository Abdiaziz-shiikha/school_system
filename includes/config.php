<?php
// includes/config.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // Change per local environment
define('DB_PASS', '');         // Change per local environment
define('DB_NAME', 'school_db');

define('SITE_NAME', 'School Management System');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting (enable for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
