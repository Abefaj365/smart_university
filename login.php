<?php
// =====================================================
// login.php - User Login Page
// =====================================================
// This page allows registered users to log in.
// It checks email and password against the database.
// After login, it redirects:
//   - Admin → admin_dashboard.php
//   - Student → dashboard.php
// =====================================================

// Start session to store login information
session_start();

// Include database connection
include 'db.php';

// Variable to store error messages
$error = "";

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form data
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // ---- VALIDATION ----
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields!";
    } else {
        // Look up the user by email using prepared statement
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Check if user was found
        if (mysqli_num_rows($result) == 1) {
            // Get the user data
            $user = mysqli_fetch_assoc($result);

            // Verify password
            // password_verify() checks if the entered password
            // matches the hashed password stored in database
            if (password_verify($password, $user['password'])) {
                // Password is correct! Create session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['department'] = $user['department'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($user['role'] == 'admin') {
                    // Check if admin needs to change default password
                    // password_changed = 0 means admin hasn't changed the default password yet
                    if ($user['password_changed'] == 0) {
                        $_SESSION['must_change_password'] = true;
                        header("Location: change_password.php");
                    } else {
                        header("Location: admin_dashboard.php");
                    }
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "No account found with this email!";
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
    <title>Login - Smart University</title>
    <meta name="description" content="Login to your Smart University account to manage complaints and service requests.">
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
                        <a class="nav-link active" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php"><i class="bi bi-person-plus"></i> Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== LOGIN FORM ========== -->
    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Header -->
            <div class="text-center mb-3">
                <div style="width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: white; font-size: 24px;">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <h3>Welcome Back</h3>
                <p class="subtitle">Login to your account</p>
            </div>

            <!-- Show error message if any -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="login.php" id="loginForm">
                <!-- Email Field -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email"
                           placeholder="your.email@university.edu"
                           value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>

                <!-- Password Field -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Enter your password" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary-custom mt-2" id="loginBtn">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>

                <!-- Link to register page -->
                <p class="text-center mt-3 mb-0">
                    Don't have an account? <a href="register.php" class="fw-semibold" style="color: var(--primary);">Register here</a>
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
