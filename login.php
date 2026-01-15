<?php
session_start();
include "db.php";

// Check if login form submitted
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query database for user
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    // If query fails
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    // Check if user exists
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['user'] = $username; // Save username in session
        header("Location: dashboard.php"); // Redirect to dashboard
        exit();
    } else {
        $error = "Invalid login"; // Show error
    }
}
?>

<h2>Login</h2>
<form method="post">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php 
if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>