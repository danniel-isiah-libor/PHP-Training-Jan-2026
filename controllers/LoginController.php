<?php

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../404.php");
    die();
}

$email = htmlspecialchars($_POST['email']); // email format and required
$password = htmlspecialchars($_POST['password']); // required min and max with num

$errors = [];

validateFields();

function validateFields()
{
    global $email, $password, $errors;
    if (!isset($email) || empty($email) || !isset($password) || empty($password)) {
        $errors['email'] = "Invalid credentials.";
    }


    if (!empty($errors)) {
        session_start();

        $_SESSION['errors'] = $errors;

        header("Location: ../login.php");
        die(); // exit();
    }

    unset($_SESSION['errors']);
}
