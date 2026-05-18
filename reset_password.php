<?php
// reset_password.php
require_once 'includes/config.php';
require_once 'includes/db.php';

// New password
$new_password = 'password123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
$username = 'admin';

// Update Logic
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hashed_password, $username);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<h1>Success!</h1>";
        echo "<p>Admin password has been reset to: <strong>password123</strong></p>";
        echo "<p><a href='login.php'>Go to Login</a></p>";
    } else {
        echo "<h1>Warning</h1>";
        echo "<p>No changes made. Maybe the username 'admin' does not exist or password is already set to this.</p>";
        // Attempt to insert if not exists
        echo "<p>Attempting to create admin user...</p>";
        
        $role = 'admin';
        $stmt_ins = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt_ins->bind_param("sss", $username, $hashed_password, $role);
        if ($stmt_ins->execute()) {
             echo "<p>Admin user created with password: <strong>password123</strong></p>";
             echo "<p><a href='login.php'>Go to Login</a></p>";
        } else {
             echo "<p>Error creating user: " . $conn->error . "</p>";
        }
    }
} else {
    echo "<h1>Error</h1>";
    echo "<p>Database error: " . $conn->error . "</p>";
}
?>
