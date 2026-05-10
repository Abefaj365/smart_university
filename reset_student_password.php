<?php
// =====================================================
// reset_student_password.php - Admin Resets Student Password
// =====================================================
// This page allows the admin to reset a student's password.
// Useful when a student forgets their password and contacts
// the admin for help. Only accessible by admin users.
// =====================================================

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is admin
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Check if admin must change password first
if (isset($_SESSION['must_change_password'])) {
    header("Location: change_password.php");
    exit();
}

// Include database connection
include 'db.php';

// Variables for messages
$error = "";
$success = "";

// Fetch all students (non-admin users) for the dropdown
$students_sql = "SELECT id, name, email, department FROM users WHERE role = 'student' ORDER BY name ASC";
$students_result = mysqli_query($conn, $students_sql);
$students = [];
while ($row = mysqli_fetch_assoc($students_result)) {
    $students[] = $row;
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form data
    $student_id = intval($_POST['student_id']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // ---- VALIDATION ----
    if (empty($student_id) || empty($new_password) || empty($confirm_password)) {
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
        // Verify the student exists and is actually a student
        $check_sql = "SELECT id, name, email FROM users WHERE id = ? AND role = 'student'";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "i", $student_id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) == 0) {
            $error = "Student not found!";
        } else {
            $student = mysqli_fetch_assoc($check_result);

            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the student's password in database
            $update_sql = "UPDATE users SET password = ? WHERE id = ?";
            $update_stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "si", $hashed_password, $student_id);

            if (mysqli_stmt_execute($update_stmt)) {
                $success = "Password for <strong>" . htmlspecialchars($student['name']) . "</strong> (" . htmlspecialchars($student['email']) . ") has been reset successfully!";
            } else {
                $error = "Something went wrong. Please try again.";
            }
            mysqli_stmt_close($update_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Student Password - Smart University</title>
    <meta name="description" content="Admin tool to reset student passwords in Smart University system.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">
                <i class="bi bi-mortarboard-fill"></i> Smart University <span class="badge bg-warning text-dark ms-2" style="font-size: 0.7rem;">Admin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reset_student_password.php">
                            <i class="bi bi-key"></i> Reset Password
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== DASHBOARD HEADER ========== -->
    <div class="dashboard-header">
        <div class="container">
            <h2><i class="bi bi-key-fill"></i> Reset Student Password</h2>
            <p>Help students who have forgotten their password by setting a new one</p>
        </div>
    </div>

    <!-- ========== MAIN CONTENT ========== -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="content-card">
                    <div class="card-header-custom">
                        <h5><i class="bi bi-person-gear"></i> Reset Password</h5>
                        <span class="badge bg-primary" style="font-size: 0.85rem;"><?php echo count($students); ?> Students</span>
                    </div>
                    <div class="card-body" style="padding: 28px;">

                        <!-- Info Notice -->
                        <div class="alert alert-custom" style="background-color: #e8effc; color: var(--secondary); border-left: 4px solid var(--primary); margin-bottom: 24px;">
                            <i class="bi bi-info-circle-fill"></i> Select a student and set a new password for them. Make sure to communicate the new password to the student securely.
                        </div>

                        <!-- Show error message if any -->
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-custom alert-danger-custom">
                                <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Show success message if password was reset -->
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-custom alert-success-custom">
                                <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (count($students) > 0): ?>
                            <!-- Reset Password Form -->
                            <form method="POST" action="reset_student_password.php" id="resetPasswordForm">
                                <!-- Student Selection Dropdown -->
                                <div class="mb-3">
                                    <label for="student_id" class="form-label" style="font-weight: 500; color: var(--text-dark); font-size: 0.9rem;">Select Student</label>
                                    <select class="form-select" id="student_id" name="student_id" required
                                            style="border-radius: 10px; border: 1.5px solid var(--border); padding: 10px 14px;">
                                        <option value="">-- Choose a Student --</option>
                                        <?php foreach ($students as $student): ?>
                                            <option value="<?php echo $student['id']; ?>"
                                                <?php echo (isset($_POST['student_id']) && $_POST['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($student['name']); ?> — <?php echo htmlspecialchars($student['email']); ?> (<?php echo htmlspecialchars($student['department']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- New Password Field -->
                                <div class="mb-3">
                                    <label for="new_password" class="form-label" style="font-weight: 500; color: var(--text-dark); font-size: 0.9rem;">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password"
                                           placeholder="Minimum 6 characters" required
                                           style="border-radius: 10px; border: 1.5px solid var(--border); padding: 10px 14px;">
                                </div>

                                <!-- Confirm Password Field -->
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label" style="font-weight: 500; color: var(--text-dark); font-size: 0.9rem;">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                           placeholder="Re-enter the new password" required
                                           style="border-radius: 10px; border: 1.5px solid var(--border); padding: 10px 14px;">
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary-custom mt-2" id="resetPasswordBtn">
                                    <i class="bi bi-key"></i> Reset Password
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <p>No students registered yet. Students need to register first before their passwords can be reset.</p>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Back to Dashboard Link -->
                <div class="text-center mt-4">
                    <a href="admin_dashboard.php" class="fw-semibold" style="color: var(--primary); text-decoration: none;">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>

            </div>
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
