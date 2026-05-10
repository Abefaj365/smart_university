<?php
// =====================================================
// change_password.php - Admin First-Login Password Change
// =====================================================
// This page forces the admin to change the default password
// on their first login. Admin cannot access the dashboard
// until they set a new secure password.
// =====================================================

// Start session
session_start();

// Include database connection
include 'db.php';

// Check if user is logged in AND needs to change password
if (!isset($_SESSION['user_id']) || !isset($_SESSION['must_change_password'])) {
    header("Location: login.php");
    exit();
}

// Only admin should access this page
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Variables for messages
$error = "";
$success = "";

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form data
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // ---- VALIDATION ----
    if (empty($new_password) || empty($confirm_password)) {
        $error = "Please fill in all fields!";
    }
    // Check if passwords match
    elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match!";
    }
    // Check if password is at least 6 characters
    elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters!";
    }
    else {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password in database and set password_changed = 1
        $sql = "UPDATE users SET password = ?, password_changed = 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $hashed_password, $_SESSION['user_id']);

        if (mysqli_stmt_execute($stmt)) {
            // Remove the must_change_password flag
            unset($_SESSION['must_change_password']);

            // Set success message and redirect to admin dashboard
            $_SESSION['success_msg'] = "Password changed successfully! Welcome to your dashboard.";
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Smart University</title>
    <meta name="description" content="Change your default admin password for Smart University system.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-mortarboard-fill"></i> Smart University <span class="badge bg-warning text-dark ms-2" style="font-size: 0.7rem;">Admin</span>
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== CHANGE PASSWORD FORM ========== -->
    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Header -->
            <div class="text-center mb-3">
                <div style="width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, #d97706, #fbbf24); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: white; font-size: 24px;">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h3>Change Your Password</h3>
                <p class="subtitle">For security, please change your default password before continuing</p>
            </div>

            <!-- Security Notice -->
            <div class="alert alert-custom" style="background-color: #fffbeb; color: #92400e; border-left: 4px solid #d97706; margin-bottom: 20px;">
                <i class="bi bi-exclamation-triangle-fill"></i> <strong>Security Notice:</strong> You are using the default admin password. Please set a new secure password to protect the admin portal.
            </div>

            <!-- Show error message if any -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Change Password Form -->
            <form method="POST" action="change_password.php" id="changePasswordForm">
                <!-- New Password Field -->
                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="new_password" name="new_password"
                           placeholder="Minimum 6 characters" required>
                </div>

                <!-- Confirm Password Field -->
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                           placeholder="Re-enter your new password" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary-custom mt-2" id="changePasswordBtn">
                    <i class="bi bi-shield-check"></i> Set New Password & Continue
                </button>
            </form>
        </div>
    </div>

    <!-- ========== FOOTER ========== -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Smart University. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
