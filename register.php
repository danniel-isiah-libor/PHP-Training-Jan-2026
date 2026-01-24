<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<?php
$title = "Register";
require "./components/head.php";

session_start();
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
session_destroy();
?>

<body class="h-full">

    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img src="images.png" alt="Your Company" class="mx-auto h-10 w-auto" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Register</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form action="./controllers/register.php" method="POST" class="space-y-6">

                <?php
                $attribute = [
                    'label' => 'First Name',
                    'id' => 'firstName',
                    'type' => 'text',
                    'name' => 'firstName',
                ];
                require "./components/input-field.php"
                ?>

                <?php
                $attribute = [
                    'label' => 'Last Name',
                    'id' => 'lastName',
                    'type' => 'text',
                    'name' => 'lastName',
                ];
                require "./components/input-field.php"
                ?>

                <?php
                $attribute = [
                    'label' => 'Email',
                    'id' => 'email',
                    'type' => 'email',
                    'name' => 'email',
                ];

                require "./components/input-field.php"
                ?>
                <?php
                $attribute = [
                    'label' => 'Password',
                    'id' => 'password',
                    'type' => 'password',
                    'name' => 'password',
                ];
                require "./components/input-field.php"
                ?>

                <?php
                $attribute = [
                    'label' => 'confirm Password',
                    'id' => 'confirmPassword',
                    'type' => 'password',
                    'name' => 'confirmPassword',
                ];

                require "./components/input-field.php"
                ?>
                <div>
                    <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Register</button>
                </div>
            </form>

            <p class="mt-10 text-center text-sm/6 text-gray-400">
                Already a member?
                <a href="./login.php" class="font-semibold text-indigo-400 hover:text-indigo-300">Log in</a>
            </p>
        </div>
    </div>


</body>

</html>