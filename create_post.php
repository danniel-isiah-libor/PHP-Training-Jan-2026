<!DOCTYPE html>
<html lang="en" class="h-full bg-white-800">

<?php
session_start();

$title = "Create Post";
$errors = (!isset($_SESSION['errors'])) ? [] : $_SESSION['errors'];
unset($_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . "/components/head.php"; ?>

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
                <?php
                require_once "./components/create.php";
                ?>
            </div>
        </main>
    </div>
</body>

</html>