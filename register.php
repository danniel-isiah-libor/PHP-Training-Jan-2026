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


    <!-- <h1>REGISTRATION</h1>

    <label for="fName">First Name: </label>
    <input type="text">
    <br>

    <label for="lName">Last Name: </label>
    <input type="text">
    <br>

    <label for="eMail">Email: </label>
    <input type="email">
    <br>

    <label for="pass">Password: </label>
    <input type="password">
    <br>

    <label for="confpass">Confirm Password: </label>
    <input type="password">

    <br>
    <button>Register</button> -->

    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="mx-auto h-10 w-auto" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Register an Account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form action="/controllers/registercont.php" method="POST" class="space-y-6">

                <?php
                $attribute = [
                    'label' => "First Name",
                    'type' => "text",
                    'id' => "firstName"
                ];
                require __DIR__ . "/components/input-field.php";
                ?>

                <?php
                $attribute = [
                    'label' => "Last Name",
                    'type' => "text",
                    'id' => "lastName"
                ];
                require "./components/input-field.php";
                ?>

                <?php
                $attribute = [
                    'label' => "Email",
                    'type' => "email",
                    'id' => "email"
                ];
                require "./components/input-field.php";
                ?>

                <?php
                $attribute = [
                    'label' => "Password",
                    'type' => "password",
                    'id' => "password"
                ];
                require "./components/input-field.php";
                ?>

                <?php
                $attribute = [
                    'label' => "Confirm Password",
                    'type' => "password",
                    'id' => "confirmPassword"
                ];
                require "./components/input-field.php";
                ?>

                <div>
                    <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Sign in</button>
                </div>
            </form>
            <p class="mt-10 text-center text-sm/6 text-gray-400">
                Not a member?
                <a href="./login.php" class="font-semibold text-indigo-400 hover:text-indigo-300">Login</a>
            </p>

        </div>
    </div>
</body>

</html>