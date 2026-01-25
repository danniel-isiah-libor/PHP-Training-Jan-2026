<!DOCTYPE html>
<html lang="en">

<?php
$title = "Profile";
require "./components/head.php";

session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<body>
    <ul>
        <li>User ID: <?php echo $user['id']; ?></li>
        <li>Name: <?php echo $user['first_name'] . " " . $user['last_name']; ?></li>
        <li>Email: <?php echo $user['email']; ?></li>
        <li>Password: <?php echo $user['password']; ?></li>
        <li>Created At: <?php echo $user['created_at']; ?></li>
        <li>Updated At: <?php echo $user['updated_at']; ?></li>
    </ul>
</body>

</html>