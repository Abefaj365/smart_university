<?php
// =====================================================
// dashboard.php - Student Dashboard
// =====================================================
// This page is shown to logged-in STUDENTS only.
// It displays:
//   1. Welcome message with stats
//   2. A list of their submitted complaints
//   3. Link to submit a new complaint
// =====================================================

// Start session
session_start();

// Check if user is logged in
// If not, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is a student (not admin)
// Admin should go to admin_dashboard.php
if ($_SESSION['role'] == 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

// Include database connection
include 'db.php';

// Get the logged-in user's ID from session
$user_id = $_SESSION['user_id'];

// ---- FETCH COMPLAINTS ----
// Get all complaints submitted by this user
// ORDER BY created_at DESC = newest complaints first
$sql = "SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// ---- COUNT STATS ----
// Count total, pending, in-progress, and solved complaints
$total = 0;
$pending = 0;
$in_progress = 0;
$solved = 0;

// Store complaints in an array so we can loop through them later
$complaints = [];
while ($row = mysqli_fetch_assoc($result)) {
    $complaints[] = $row;
    $total++;
    if ($row['status'] == 'Pending') $pending++;
    elseif ($row['status'] == 'In Progress') $in_progress++;
    elseif ($row['status'] == 'Solved') $solved++;
}

// Check for success message from submit_complaint.php
$success = "";
if (isset($_SESSION['success_msg'])) {
    $success = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']); // Remove after showing once
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Smart University</title>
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
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="submit_complaint.php">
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

    <!-- ========== DASHBOARD HEADER ========== -->
    <div class="dashboard-header">
        <div class="container">
            <h2><i class="bi bi-person-circle"></i> Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p><i class="bi bi-building"></i> Department: <?php echo htmlspecialchars($_SESSION['department']); ?></p>
        </div>
    </div>

    <!-- ========== MAIN CONTENT ========== -->
    <div class="container">

        <!-- Success Message -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-custom alert-success-custom mb-4">
                <i class="bi bi-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <!-- ---- STATS CARDS ---- -->
        <div class="row g-3 mb-4">
            <!-- Total Complaints -->
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary), var(--accent));">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <div>
                            <div class="stat-number"><?php echo $total; ?></div>
                            <div class="stat-label">Total</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #6366f1, #a78bfa);">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div>
                            <div class="stat-number"><?php echo $pending; ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- In Progress -->
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #d97706, #fbbf24);">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <div>
                            <div class="stat-number"><?php echo $in_progress; ?></div>
                            <div class="stat-label">In Progress</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Solved -->
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #059669, #34d399);">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="stat-number"><?php echo $solved; ?></div>
                            <div class="stat-label">Solved</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ---- COMPLAINTS TABLE ---- -->
        <div class="content-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-list-ul"></i> My Complaints</h5>
                <a href="submit_complaint.php" class="btn btn-sm btn-primary" style="border-radius: 8px;">
                    <i class="bi bi-plus-lg"></i> New
                </a>
            </div>

            <?php if (count($complaints) > 0): ?>
                <!-- Show table if there are complaints -->
                <div class="table-responsive">
                    <table class="table table-custom" id="complaintsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $count = 1;
                            foreach ($complaints as $complaint):
                                // Determine the badge class based on status
                                $badge_class = '';
                                if ($complaint['status'] == 'Pending') $badge_class = 'badge-pending';
                                elseif ($complaint['status'] == 'In Progress') $badge_class = 'badge-in-progress';
                                elseif ($complaint['status'] == 'Solved') $badge_class = 'badge-solved';
                            ?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><strong><?php echo htmlspecialchars($complaint['title']); ?></strong></td>
                                <td><span class="badge-category"><?php echo htmlspecialchars($complaint['category']); ?></span></td>
                                <td><span class="badge-status <?php echo $badge_class; ?>"><?php echo $complaint['status']; ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($complaint['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- Show empty state if no complaints -->
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>You haven't submitted any complaints yet.</p>
                    <a href="submit_complaint.php" class="btn btn-primary" style="border-radius: 8px;">
                        <i class="bi bi-plus-lg"></i> Submit Your First Complaint
                    </a>
                </div>
            <?php endif; ?>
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
