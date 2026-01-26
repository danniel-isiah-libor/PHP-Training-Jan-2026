<!DOCTYPE html>
<html lang="en" class="h-full bg-white-800">

<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ./login.php");
    die();
}

$title = "Home";
require_once "./components/head.php";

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
                <h1 class="text-2xl font-semibold text-gray-900">Welcome, <?php echo $user['first_name']; ?>!</h1>
                <p class="mt-4 text-gray-600">This is your home page.</p>
            </div>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <form action="./controllers/register.php" method="post" class="space-y-6">
                    <input type="text" name="title" placeholder="Title" required><br><br>
                    <textarea name="body" placeholder="Body" required></textarea><br><br>
                    <div>
                        <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Submit</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>

</html>