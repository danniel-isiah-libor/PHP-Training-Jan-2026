<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<?php
session_start();
const title = "Login";
require "./components/head.php";

$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$old = isset($_SESSION['old']) ? $_SESSION['old'] : [];

// Store the intended URL if user is not logged in and this is the first visit
if (!isset($_SESSION['user']) && !isset($_SESSION['errors']) && isset($_SERVER['HTTP_REFERER'])) {
    $_SESSION['intended_url'] = $_SERVER['HTTP_REFERER'];
}

unset($_SESSION['errors'], $_SESSION['old']);

if (isset($_SESSION['user'])) {
    // Check if there's a stored redirect URL from when user clicked login
    $redirectUrl = $_SESSION['intended_url'] ?? ($_SERVER['HTTP_REFERER'] ?? './home.php');
    unset($_SESSION['intended_url']); // Clean up
    header("Location: " . $redirectUrl);
    die();
}

?>

<body class="h-full">
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company"
                class="mx-auto h-10 w-auto" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Log in to your account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md">
            <form action="./controllers/LoginController.php" method="POST" class="space-y-6">
                <?php
                $attribute = [
                    'label' => 'Email Address',
                    'type' => 'email',
                    'id' => 'email',
                ];
                require "./components/input-field.php";
                ?>

                <?php
                $attribute = [
                    'label' => 'Password',
                    'type' => 'password',
                    'id' => 'password',
                ];
                require "./components/input-field.php";
                ?>


                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Login</button>
                </div>
            </form>

            <p class="mt-10 text-center text-sm/6 text-gray-400">
                Don’t have an account?
                <a href="./register.php" class="font-semibold text-indigo-400 hover:text-indigo-300">Sign Up</a>
            </p>
        </div>
    </div>

</body>

</html>
