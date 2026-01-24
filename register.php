<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<?php
$title = "Register";
require "./components/head.php";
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
            <form action="./controllers/registercont.php" method="POST" class="space-y-6">

                <?php
                $attribute = [
                    'label' => "First Name",
                    'type' => "text",
                    'id' => "fname"
                ];
                require "./components/input-field.php";
                ?>

                <?php
                $attribute = [
                    'label' => "Last Name",
                    'type' => "text",
                    'id' => "lname"
                ];
                require "./components/input-field.php";
                ?>

                <div>
                    <label for="email" class="block text-sm/6 font-medium text-gray-100">Email address</label>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" required autocomplete="email" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-gray-100">Password</label>
                    </div>
                    <div class="mt-2">
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="confirmpassword" class="block text-sm/6 font-medium text-gray-100">Confirm Password</label>
                    </div>
                    <div class="mt-2">
                        <input id="confirmpassword" type="password" name="confirmpassword" required autocomplete="confirm-password" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                    </div>
                </div>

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