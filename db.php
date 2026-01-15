<?php
// Show errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to MySQL database
$conn = mysqli_connect("localhost", "root", "", "assignment");

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

