<?php
// =====================================================
// delete_complaint.php - Delete a Complaint
// =====================================================
// This file deletes a complaint when admin clicks
// the delete button. It receives the complaint ID
// via URL parameter (?id=...).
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

// Check if complaint ID was provided in the URL
if (isset($_GET['id'])) {

    // Get the complaint ID and make sure it's a number
    $complaint_id = intval($_GET['id']);

    if ($complaint_id > 0) {
        // Delete the complaint from database
        $sql = "DELETE FROM complaints WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $complaint_id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_msg'] = "Complaint deleted successfully!";
        } else {
            $_SESSION['error_msg'] = "Error deleting complaint. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Redirect back to admin dashboard
header("Location: admin_dashboard.php");
exit();
?>
