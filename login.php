<?php
session_start();
//login.php
// Capture old input and errors
$old_email = $_SESSION['old']['email'] ?? '';
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Login</title>
</head>

<body class="h-full">

    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img src="p.png" alt="Your Company" class="mx-auto h-20 w-auto rounded-full object-cover" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Login to your account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form action="./controllers/login.php" method="POST" class="space-y-6">

                <!-- Display errors if any -->
                <?php if (!empty($errors)): ?>
                    <div class="mb-4 text-red-500 text-sm">
                        <?= implode('<br>', $errors) ?>
                    </div>
                <?php endif; ?>

                <!-- Email field -->
                <?php
                $attribute = [
                    'label' => 'Email',
                    'id' => 'email',
                    'type' => 'email',
                    'name' => 'email',
                    'value' => $old_email
                ];
                require "./components/input-field.php";
                ?>

                <!-- Password field -->
                <?php
                $attribute = [
                    'label' => 'Password',
                    'id' => 'password',
                    'type' => 'password',
                    'name' => 'password',
                ];
                require "./components/input-field.php";
                ?>

                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                        Login
                    </button>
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