<!DOCTYPE html>
<html lang="en" class="h-full bg-white-800">

<?php
$title = "Home";
require_once "./components/head.php";

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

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
                <!-- Your content -->
            </div>
        </main>
    </div>
</body>

</html>