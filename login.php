<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: /profile.php");
    die();
}

$title = "Login";
require __DIR__ . "/components/head.php";

session_start();
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}

$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$_SESSION['errors'] = [];
?>

<body class="h-full">
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img src="./image.jpg" alt="Your Company" class="mx-auto h-10 w-auto" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Login to your account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form action="./controllers/login.php" method="POST" class="space-y-6">
                <?php
                $attribute = [
                    'label' => "Email",
                    'type' => "email",
                    'id' => "email"
                ];
                require __DIR__ . "/components/input-field.php";
                ?>

                <?php
                $attribute = [
                    'label' => "Password",
                    'type' => "password",
                    'id' => "password"
                ];
                require __DIR__ . "/components/input-field.php";
                ?>

                <div>
                    <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Login</button>
                </div>
            </form>

            <p class="mt-10 text-center text-sm/6 text-gray-400">
                Not a member?
                <a href="./register.php" class="font-semibold text-indigo-400 hover:text-indigo-300">Register</a>
            </p>
        </div>
    </div>
</body>

</html>