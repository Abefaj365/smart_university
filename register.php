<?php
// =====================================================
// register.php - User Registration Page
// =====================================================
// This page allows new users to create an account.
// It collects: Name, Email, Department, Password
// The password is hashed before saving (for security).
// =====================================================

// Start session
session_start();

// Include database connection
include 'db.php';

// Variable to store error/success messages
$error = "";
$success = "";

// Check if the form was submitted (POST method)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form data and trim whitespace
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ---- VALIDATION ----
    // Check if any field is empty
    if (empty($name) || empty($email) || empty($department) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required!";
    }
    // Check if passwords match
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    }
    // Check if password is at least 6 characters
    elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    }
    // Check if email is valid format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    }
    else {
        // Check if email already exists in database
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "This email is already registered!";
        } else {
            // Hash the password for security
            // password_hash() converts plain text to a secure hash
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user into database using prepared statement
            // Prepared statements prevent SQL injection attacks
            $sql = "INSERT INTO users (name, email, department, password, role) VALUES (?, ?, ?, ?, 'student')";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $department, $hashed_password);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
            mysqli_stmt_close($stmt);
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
    <title>Register - Smart University</title>
    <meta name="description" content="Create your Smart University account to submit complaints and service requests.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-mortarboard-fill"></i> Smart University
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="register.php"><i class="bi bi-person-plus"></i> Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== REGISTRATION FORM ========== -->
    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Header -->
            <div class="text-center mb-3">
                <div style="width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: white; font-size: 24px;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h3>Create Account</h3>
                <p class="subtitle">Join Smart University complaint system</p>
            </div>

            <!-- Show error message if any -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Show success message if registration worked -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-custom alert-success-custom">
                    <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                    <br><a href="login.php" class="fw-bold">Click here to login</a>
                </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" action="register.php" id="registerForm">
                <!-- Name Field -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="name"
                           placeholder="Enter your full name"
                           value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                </div>

                <!-- Email Field -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email"
                           placeholder="your.email@university.edu"
                           value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>

                <!-- Department Dropdown -->
                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <select class="form-select" id="department" name="department" required>
                        <option value="">-- Select Department --</option>
                        <option value="Computer Science" <?php echo (isset($department) && $department == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                        <option value="Business Administration" <?php echo (isset($department) && $department == 'Business Administration') ? 'selected' : ''; ?>>Business Administration</option>
                        <option value="English" <?php echo (isset($department) && $department == 'English') ? 'selected' : ''; ?>>English</option>
                    </select>
                </div>

                <!-- Password Field -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Minimum 6 characters" required>
                </div>

                <!-- Confirm Password Field -->
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                           placeholder="Re-enter your password" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary-custom mt-2" id="registerBtn">
                    <i class="bi bi-person-plus"></i> Create Account
                </button>

                <!-- Link to login page -->
                <p class="text-center mt-3 mb-0">
                    Already have an account? <a href="login.php" class="fw-semibold" style="color: var(--primary);">Login here</a>
                </p>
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
