<?php
// =====================================================
// logout.php - Logout Page
// =====================================================
// This file destroys the user's session (logs them out)
// and redirects them to the login page.
// =====================================================

// Start the session (needed to destroy it)
session_start();

// Destroy all session data
// This removes user_id, user_name, role, etc.
session_unset();    // Remove all session variables
session_destroy();  // Destroy the session itself

// Redirect to login page
header("Location: login.php");
exit();
?>
