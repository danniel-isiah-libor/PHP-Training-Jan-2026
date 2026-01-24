<?php

$email = htmlspecialchars($_POST['email']);
$password = htmlspecialchars($_POST['password']);

$errors = [];

validateFields();

// TODO: authentication...
// authenticate();










function validateFields()
{
    global $email, $password, $errors;

    if (
        !isset($email) ||
        empty($email) ||

        !isset($password) ||
        empty($password)
    ) {
        $errors['email'] = "Invalid credentials.";
    }

    if (!empty($errors)) {
        session_start();

        $_SESSION['errors'] = $errors;

        header("Location: /login.php");
        die(); // exit();
    }
}
