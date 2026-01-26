<!DOCTYPE html>
<html lang="en">

<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ./login.php");
}

$title = "Profile";
require "./components/head.php";
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<body>
    <?php
    $attribute = [
        'title' => "Profile",
    ];

    require("./components/header.php");
    ?>
    <ul>
        <li>ID: <?php echo $user['id'] ?></li>
        <li>Name: <?php echo $user['first_name'] . " " . $user['last_name'] ?></li>
        <li>Email: <?php echo $user['email']; ?></li>
    </ul>
</body>

</html>