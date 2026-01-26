<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<?php
session_start();
const title = "Register";
require "./components/head.php";

$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$old = isset($_SESSION['old']) ? $_SESSION['old'] : [];
unset($_SESSION['errors'], $_SESSION['old']);

if (isset($_SESSION['user'])) {
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? './home.php'));
}
?>

<body class="h-full">
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company"
                class="mx-auto h-10 w-auto" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Create an Account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md">
            <form action="./controllers/RegisterController.php" method="POST" class="space-y-6">
                <div class="flex flex-col gap-6 md:flex-row">
                    <div class="w-full">
                        <label for="first-name" class="block text-sm/6 font-medium text-gray-100">First Name</label>
                        <div class="mt-2">
                            <input id="first-name" type="text" name="first-name"
                                value="<?= htmlspecialchars($old['first-name'] ?? '') ?>" autocomplete="first-name"
                                class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />

                            <p class="text-xs text-red-600">
                                <?php
                                if (isset($errors['first-name'])) {
                                    echo $errors['first-name'];
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                    <div class="w-full">
                        <label for="last-name" class="block text-sm/6 font-medium text-gray-100">Last Name</label>
                        <div class="mt-2">
                            <input id="last-name" type="text" name="last-name"
                                value="<?= htmlspecialchars($old['last-name'] ?? '') ?>" autocomplete="last-name"
                                class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                            <p class="text-xs text-red-600">
                                <?php
                                if (isset($errors['last-name'])) {
                                    echo $errors['last-name'];
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>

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


                <?php
                $attribute = [
                    'label' => 'Confirm Password',
                    'type' => 'password',
                    'id' => 'confirm-password',
                ];
                require "./components/input-field.php";
                ?>
                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Sign
                        Up</button>
                </div>
            </form>

            <p class="mt-10 text-center text-sm/6 text-gray-400">
                Already have an account?
                <a href="./login.php" class="font-semibold text-indigo-400 hover:text-indigo-300">Login</a>
            </p>
        </div>
    </div>

</body>

</html>
