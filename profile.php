<!DOCTYPE html>
<html lang="en" class="h-full bg-white-800">

<?php
$title = "Profile";
require "./components/head.php";

session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<body class="h-full">
    <div class="min-h-full">
        <?php
        $attribute = [
            'title' => $title
        ];
        require_once "./components/header.php";
        ?>

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <ul>
                    <li>User ID: <?php echo $user['id']; ?></li>
                    <li>Name: <?php echo $user['first_name'] . " " . $user['last_name']; ?></li>
                    <li>Email: <?php echo $user['email']; ?></li>
                    <li>Password: <?php echo $user['password']; ?></li>
                    <li>Created At: <?php echo $user['created_at']; ?></li>
                    <li>Updated At: <?php echo $user['updated_at']; ?></li>
                </ul>
            </div>
        </main>
    </div>
</body>

</html>