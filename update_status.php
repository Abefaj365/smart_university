<?php
// =====================================================
// update_status.php - Update Complaint Status
// =====================================================
// This file handles the status update when admin
// changes the dropdown on the admin dashboard.
// It receives the complaint_id and new status via POST.
// Only admin can use this.
// =====================================================

// Start session
session_start();

// Check if user is logged in AND is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Include database connection
include 'db.php';

// Check if the form was submitted with POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get data from the form
    $complaint_id = intval($_POST['complaint_id']); // intval() ensures it's a number
    $status = $_POST['status'];

    // Validate that status is one of the allowed values
    $allowed_statuses = ['Pending', 'In Progress', 'Solved'];

    if (in_array($status, $allowed_statuses) && $complaint_id > 0) {
        // Update the complaint status in database
        $sql = "UPDATE complaints SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $status, $complaint_id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_msg'] = "Complaint status updated to '$status' successfully!";
        } else {
            $_SESSION['error_msg'] = "Error updating status. Please try again.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['error_msg'] = "Invalid status or complaint ID.";
    }
}

// Redirect back to admin dashboard
header("Location: admin_dashboard.php");
exit();
?>
