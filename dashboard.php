<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}
?>

<h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>

<p>
    <a href="search.php">Go to Search</a><br><br>
    <a href="logout.php">Logout</a>
</p>