<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">

<?php
session_start();

if (isset($_SESSION['user'])) {
  header("Location: ../profile.php");
}

$title = "Register";
require "./components/head.php";


$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
?>

<body class="h-full">
  <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
      <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="mx-auto h-10 w-auto" />
      <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Register</h2>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <form action="./controllers/register.php" method="POST" class="space-y-6">
        <?php
        // $fNameLabel = "First Name";
        // $fNameType = "text";
        // $fNameId = "firstname";

        $attribute = [
          'label' => 'First Name',
          'type' => 'text',
          'id' => 'firstName'
        ];


        require "./components/input-field.php";
        ?>

        <?php
        // $fNameLabel = "First Name";
        // $fNameType = "text";
        // $fNameId = "firstname";

        $attribute = [
          'label' => 'Last Name',
          'type' => 'text',
          'id' => 'lastName'
        ];


        require "./components/input-field.php";
        ?>

        <?php
        // $fNameLabel = "First Name";
        // $fNameType = "text";
        // $fNameId = "firstname";

        $attribute = [
          'label' => 'Email Address',
          'type' => 'email',
          'id' => 'email'
        ];


        require "./components/input-field.php";
        ?>

        <?php
        // $fNameLabel = "First Name";
        // $fNameType = "text";
        // $fNameId = "firstname";

        $attribute = [
          'label' => 'Password',
          'type' => 'password',
          'id' => 'password'
        ];


        require "./components/input-field.php";
        ?>

        <?php
        // $fNameLabel = "First Name";
        // $fNameType = "text";
        // $fNameId = "firstname";

        $attribute = [
          'label' => 'Confirm Password',
          'type' => 'password',
          'id' => 'cpassword'
        ];


        require "./components/input-field.php";
        ?>

        <div>
          <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 cursor-pointer">Register</button>
        </div>

        <div>
          <div class="text-center text-white">
            <p>Already have an account? <a href="./login.php" class="text-indigo-500 underline">Login</a></p>
          </div>
        </div>
      </form>
    </div>
  </div>
</body>

</html>