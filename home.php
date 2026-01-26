<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<?php
$title = "Home";
require __DIR__ . "/components/head.php";
?>

<body class="h-full">

    <div class="min-h-full">
        <?php
        $attribute = [
            'title' => $title
        ];
        require __DIR__ . "/components/header.php";
        ?>

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <!-- Your content -->
            </div>
        </main>
    </div>
</body>

</html>