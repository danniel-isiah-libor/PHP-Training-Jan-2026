<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

if (!$user) {
    header("Location: login.php");
    exit;
}

$title = "Profile";
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . "/components/head.php"; ?>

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