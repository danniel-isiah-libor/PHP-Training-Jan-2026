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
        <li>Name: <?php echo $user['fullName']; ?></li>
        <li>Email: <?php echo $user['email']; ?></li>
    </ul>
</body>

</html>