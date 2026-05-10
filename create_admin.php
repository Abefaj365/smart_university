<?php
// =====================================================
// create_admin.php - Create Admin Account (Run Once)
// =====================================================
// Run this file ONE TIME in your browser to create
// the admin account. After running, DELETE this file
// for security.
//
// URL: http://localhost/smart_university/create_admin.php
// =====================================================

include 'db.php';

// Admin account details
$name = "Admin";
$email = "admin@university.com";
$department = "Administration";
$password = "admin123";  // You can change this
$role = "admin";

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists (using prepared statement for security)
$check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($check_stmt, "s", $email);
mysqli_stmt_execute($check_stmt);
$check = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($check) > 0) {
    // Admin exists - update their password and reset the password_changed flag
    $update_sql = "UPDATE users SET password = ?, password_changed = 0 WHERE email = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "ss", $hashed_password, $email);
    if (mysqli_stmt_execute($update_stmt)) {
        echo "<h2 style='color: orange; font-family: sans-serif;'>⚠️ Admin account already exists! Password has been reset.</h2>";
        echo "<p style='font-family: sans-serif;'>Email: <strong>$email</strong></p>";
        echo "<p style='font-family: sans-serif;'>Password: <strong>$password</strong></p>";
        echo "<p style='color: blue; font-family: sans-serif;'>Admin will be asked to change this password on next login.</p>";
    }
    mysqli_stmt_close($update_stmt);
} else {
    // Insert admin user with password_changed = 0
    // This forces admin to change the default password on first login
    $sql = "INSERT INTO users (name, email, department, password, role, password_changed) VALUES (?, ?, ?, ?, ?, 0)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $department, $hashed_password, $role);

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2 style='color: green; font-family: sans-serif;'>✅ Admin account created successfully!</h2>";
        echo "<p style='font-family: sans-serif;'>Email: <strong>$email</strong></p>";
        echo "<p style='font-family: sans-serif;'>Password: <strong>$password</strong></p>";
        echo "<p style='color: blue; font-family: sans-serif;'>Admin will be asked to change this password on first login.</p>";
        echo "<hr>";
        echo "<p style='color: red; font-family: sans-serif;'><strong>⚠️ IMPORTANT:</strong> Delete this file (create_admin.php) after use for security!</p>";
        echo "<p style='font-family: sans-serif;'><a href='login.php'>→ Go to Login Page</a></p>";
    } else {
        echo "<h2 style='color: red; font-family: sans-serif;'>❌ Error creating admin account!</h2>";
    }
    mysqli_stmt_close($stmt);
}
?>
