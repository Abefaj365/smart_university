<?php
// =====================================================
// index.php - Landing Page (Home Page)
// =====================================================
// This is the first page users see when they visit
// the website. It shows a welcome message and links
// to login and register pages.
// =====================================================

// Start session to check if user is already logged in
session_start();

// If user is already logged in, redirect them to their dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit(); // Stop the script after redirecting
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart University - Complaint & Service Request System</title>
    <meta name="description" content="Smart University Complaint and Service Request System. Submit and track your complaints easily.">

    <!-- Bootstrap 5 CSS (from CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Our Custom CSS -->
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <!-- Brand / Logo -->
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-mortarboard-fill"></i> Smart University
            </a>

            <!-- Mobile toggle button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">
                            <i class="bi bi-person-plus"></i> Register
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== HERO SECTION ========== -->
    <!-- This is the big banner at the top of the page -->
    <section class="hero-section">
        <div class="container">
            <h1><i class="bi bi-shield-check"></i> Smart University</h1>
            <p>Complaint & Service Request System — Submit, track, and resolve your campus issues quickly and efficiently.</p>
            <a href="register.php" class="btn btn-light btn-lg px-4 me-2" style="border-radius: 10px; font-weight: 600;">
                <i class="bi bi-person-plus"></i> Get Started
            </a>
            <a href="login.php" class="btn btn-outline-light btn-lg px-4" style="border-radius: 10px; font-weight: 600;">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
        </div>
    </section>

    <!-- ========== FEATURES SECTION ========== -->
    <!-- Shows what the system can do -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-2">How It Works</h2>
            <p class="text-center text-muted mb-5">Simple steps to get your issues resolved</p>

            <div class="row g-4">
                <!-- Feature 1: Register -->
                <div class="col-md-3 col-sm-6">
                    <div class="feature-card">
                        <div class="feature-icon blue">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <h5>Register</h5>
                        <p>Create your student account with your university details</p>
                    </div>
                </div>

                <!-- Feature 2: Submit -->
                <div class="col-md-3 col-sm-6">
                    <div class="feature-card">
                        <div class="feature-icon green">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <h5>Submit Complaint</h5>
                        <p>Describe your issue with title, category, and details</p>
                    </div>
                </div>

                <!-- Feature 3: Track -->
                <div class="col-md-3 col-sm-6">
                    <div class="feature-card">
                        <div class="feature-icon orange">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h5>Track Status</h5>
                        <p>Monitor your complaint status in real-time</p>
                    </div>
                </div>

                <!-- Feature 4: Resolved -->
                <div class="col-md-3 col-sm-6">
                    <div class="feature-card">
                        <div class="feature-icon purple">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <h5>Get Resolved</h5>
                        <p>Admin reviews and resolves your complaints</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Smart University. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS (from CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
