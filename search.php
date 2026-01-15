<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Search Items</h2>
<form method="get">
    <input type="text" name="keyword" placeholder="Enter item name">
    <button type="submit">Search</button>
</form>

<?php
if (isset($_GET['keyword'])) {
    $key = $_GET['keyword'];

    $sql = "SELECT * FROM items WHERE name LIKE '%$key%'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<h3>Search Results:</h3>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo $row['name'] . "<br>";
        }
    } else {
        echo "No items found.";
    }
}
?>
