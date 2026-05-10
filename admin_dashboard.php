<?php
// =====================================================
// admin_dashboard.php - Admin Dashboard
// =====================================================
// This page is ONLY for admin users.
// It shows ALL complaints from ALL students.
// Admin can:
//   1. View all complaints with student details
//   2. Change complaint status (Pending/In Progress/Solved)
//   3. Delete complaints
// =====================================================

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is admin
// Only admin can access this page
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Check if admin must change password first
// This prevents bypassing the password change by navigating directly to the dashboard URL
if (isset($_SESSION['must_change_password'])) {
    header("Location: change_password.php");
    exit();
}

// Include database connection
include 'db.php';

// ---- FETCH ALL COMPLAINTS ----
// JOIN users table to get student name and department
// This combines data from two tables using user_id
$sql = "SELECT complaints.*, users.name AS student_name, users.department 
        FROM complaints 
        JOIN users ON complaints.user_id = users.id 
        ORDER BY complaints.created_at DESC";
$result = mysqli_query($conn, $sql);

// ---- COUNT STATS ----
$total = 0;
$pending = 0;
$in_progress = 0;
$solved = 0;

$complaints = [];
while ($row = mysqli_fetch_assoc($result)) {
    $complaints[] = $row;
    $total++;
    if ($row['status'] == 'Pending') $pending++;
    elseif ($row['status'] == 'In Progress') $in_progress++;
    elseif ($row['status'] == 'Solved') $solved++;
}

// Check for success message
$success = "";
if (isset($_SESSION['success_msg'])) {
    $success = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}

// Check for error message
$error = "";
if (isset($_SESSION['error_msg'])) {
    $error = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart University</title>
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
                        <a class="nav-link active" href="admin_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reset_student_password.php">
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
            <h2><i class="bi bi-shield-lock"></i> Admin Dashboard</h2>
            <p>Manage all student complaints and service requests</p>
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

        <!-- Error Message -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-custom alert-danger-custom mb-4">
                <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- ---- STATS CARDS ---- -->
        <div class="row g-3 mb-4">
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

        <!-- ---- ADMIN TOOLS ---- -->
        <div class="content-card mb-4">
            <div class="card-header-custom">
                <h5><i class="bi bi-tools"></i> Admin Tools</h5>
            </div>
            <div class="card-body" style="padding: 24px;">
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="reset_student_password.php" style="text-decoration: none;">
                            <div class="stat-card" style="cursor: pointer;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #dc2626, #f87171);">
                                        <i class="bi bi-key-fill"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-dark);">Reset Student Password</div>
                                        <div style="font-size: 0.85rem; color: var(--text-muted);">Help students who forgot their password</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ---- ALL COMPLAINTS TABLE ---- -->
        <div class="content-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-list-ul"></i> All Complaints</h5>
                <span class="badge bg-primary" style="font-size: 0.85rem;"><?php echo $total; ?> Total</span>
            </div>

            <?php if (count($complaints) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-custom" id="adminComplaintsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Department</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $count = 1;
                            foreach ($complaints as $complaint):
                                $badge_class = '';
                                if ($complaint['status'] == 'Pending') $badge_class = 'badge-pending';
                                elseif ($complaint['status'] == 'In Progress') $badge_class = 'badge-in-progress';
                                elseif ($complaint['status'] == 'Solved') $badge_class = 'badge-solved';
                            ?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><strong><?php echo htmlspecialchars($complaint['student_name']); ?></strong></td>
                                <td><small><?php echo htmlspecialchars($complaint['department']); ?></small></td>
                                <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                <td><span class="badge-category"><?php echo htmlspecialchars($complaint['category']); ?></span></td>
                                <td>
                                    <small><?php echo htmlspecialchars(substr($complaint['description'], 0, 60)); ?><?php echo strlen($complaint['description']) > 60 ? '...' : ''; ?></small>
                                </td>
                                <td><span class="badge-status <?php echo $badge_class; ?>"><?php echo $complaint['status']; ?></span></td>
                                <td><small><?php echo date('M d, Y', strtotime($complaint['created_at'])); ?></small></td>
                                <td>
                                    <!-- Status Update Form -->
                                    <form method="POST" action="update_status.php" class="d-inline" id="statusForm_<?php echo $complaint['id']; ?>">
                                        <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                        <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto; border-radius: 6px; font-size: 0.8rem;" onchange="this.form.submit()">
                                            <option value="Pending" <?php echo ($complaint['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                            <option value="In Progress" <?php echo ($complaint['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                            <option value="Solved" <?php echo ($complaint['status'] == 'Solved') ? 'selected' : ''; ?>>Solved</option>
                                        </select>
                                    </form>

                                    <!-- Delete Button -->
                                    <a href="delete_complaint.php?id=<?php echo $complaint['id']; ?>"
                                       class="btn btn-sm btn-outline-danger btn-sm-custom ms-1"
                                       onclick="return confirm('Are you sure you want to delete this complaint?');"
                                       id="deleteBtn_<?php echo $complaint['id']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>No complaints have been submitted yet.</p>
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
