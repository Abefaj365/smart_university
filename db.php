<?php
// =====================================================
// db.php - Database Connection File
// =====================================================
// This file connects PHP to our MySQL database.
// We include this file in every page that needs
// to talk to the database.
// =====================================================

// Database connection settings
$host = "localhost";        // Server name (localhost for XAMPP)
$username = "root";         // Default XAMPP MySQL username
$password = "";             // Default XAMPP MySQL password (empty)
$database = "smart_university";  // Our database name

// Create connection using MySQLi
// mysqli = MySQL Improved - it's the PHP function to connect to MySQL
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    // If connection failed, show error and stop the script
    die("Connection failed: " . mysqli_connect_error());
}

// If we reach here, connection is successful!
// Now other files can use $conn to run database queries
?>
