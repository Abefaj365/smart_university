<?php
// =====================================================
// submit_complaint.php - Submit New Complaint
// =====================================================
// This page allows students to submit a new complaint
// or service request. They fill in:
//   - Title
//   - Category
//   - Description
// The complaint is saved with "Pending" status.
// =====================================================

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Only students can submit complaints
if ($_SESSION['role'] == 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

// Include database connection
include 'db.php';

// Variable for error messages
$error = "";

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form data
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION['user_id'];

    // ---- VALIDATION ----
    if (empty($title) || empty($category) || empty($description)) {
        $error = "All fields are required!";
    }
    elseif (strlen($title) < 5) {
        $error = "Title must be at least 5 characters!";
    }
    elseif (strlen($description) < 10) {
        $error = "Description must be at least 10 characters!";
    }
    else {
        // Insert complaint into database
        // Status defaults to 'Pending'
        // created_at defaults to current time (TIMESTAMP)
        $sql = "INSERT INTO complaints (user_id, title, category, description) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isss", $user_id, $title, $category, $description);

        if (mysqli_stmt_execute($stmt)) {
            // Set success message in session
            $_SESSION['success_msg'] = "Your complaint has been submitted successfully!";
            // Redirect to dashboard
            header("Location: dashboard.php");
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
    <title>Submit Complaint - Smart University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-mortarboard-fill"></i> Smart University
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="submit_complaint.php">
                            <i class="bi bi-plus-circle"></i> New Complaint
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

    <!-- ========== COMPLAINT FORM ========== -->
    <div class="form-page-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-md-9">
                    <div class="form-card">
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <div style="width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: white; font-size: 24px;">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <h4 class="mb-1">Submit New Complaint</h4>
                            <p class="text-muted">Fill in the details below to submit your complaint</p>
                        </div>

                        <!-- Show error message if any -->
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-custom alert-danger-custom">
                                <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Complaint Form -->
                        <form method="POST" action="submit_complaint.php" id="complaintForm">
                            <!-- Complaint Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Complaint Title</label>
                                <input type="text" class="form-control" id="title" name="title"
                                       placeholder="e.g., Wi-Fi not working in Library"
                                       value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" required>
                                <small class="text-muted">Give a short, clear title for your complaint</small>
                            </div>

                            <!-- Category Dropdown -->
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">-- Select Category --</option>
                                    <option value="Academic" <?php echo (isset($category) && $category == 'Academic') ? 'selected' : ''; ?>>Academic</option>
                                    <option value="Hostel" <?php echo (isset($category) && $category == 'Hostel') ? 'selected' : ''; ?>>Hostel</option>
                                    <option value="Library" <?php echo (isset($category) && $category == 'Library') ? 'selected' : ''; ?>>Library</option>
                                    <option value="Transport" <?php echo (isset($category) && $category == 'Transport') ? 'selected' : ''; ?>>Transport</option>
                                    <option value="IT Services" <?php echo (isset($category) && $category == 'IT Services') ? 'selected' : ''; ?>>IT Services</option>
                                    <option value="Canteen" <?php echo (isset($category) && $category == 'Canteen') ? 'selected' : ''; ?>>Canteen</option>
                                    <option value="Infrastructure" <?php echo (isset($category) && $category == 'Infrastructure') ? 'selected' : ''; ?>>Infrastructure</option>
                                    <option value="Other" <?php echo (isset($category) && $category == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>

                            <!-- Description Textarea -->
                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description"
                                          rows="5" placeholder="Describe your complaint in detail..."
                                          required><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                                <small class="text-muted">Provide as much detail as possible</small>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-custom flex-grow-1" id="submitComplaintBtn">
                                    <i class="bi bi-send"></i> Submit Complaint
                                </button>
                                <a href="dashboard.php" class="btn btn-light" style="border-radius: 10px; padding: 11px 20px;">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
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
