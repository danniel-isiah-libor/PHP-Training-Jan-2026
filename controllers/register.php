<?php

// if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//     header("Location: /404.php");
//     die();
// }

$firstName = htmlspecialchars($_POST['firstName']); // alpha and required
$lastName = htmlspecialchars($_POST['lastName']); // alpha and required
$email = htmlspecialchars($_POST['email']); // email format and required
$password = htmlspecialchars($_POST['password']); // required min and max with num
$confirmPassword = htmlspecialchars($_POST['confirmPassword']); // match password

$errors = [];

validateFields();

// TODO: saving...
// saving();
// authenticate();
redirection();











function redirection()
{
    global $firstName, $lastName, $email;

    session_start();

    $_SESSION['user'] = [
        'firstName' => $firstName,
        'lastName' => $lastName,
        'fullName' => $firstName . " " . $lastName,
        'email' => $email
    ];

    header("Location: /profile.php");
    die(); // exit();
}

function validateFields()
{
    global $firstName, $lastName, $email, $password, $confirmPassword, $errors;

    if (!isset($firstName) || empty($firstName)) {
        $errors['firstName'] = "First Name is required.";
    } else if (!preg_match("/^[a-zA-Z]+$/", $firstName)) {
        $errors['firstName'] = "First Name must contain only letters.";
    }

    if (!isset($lastName) || empty($lastName)) {
        $errors['lastName'] = "Last Name is required.";
    } else if (!preg_match("/^[a-zA-Z]+$/", $lastName)) {
        $errors['lastName'] = "Last Name must contain only letters.";
    }

    if (!isset($email) || empty($email)) {
        $errors['email'] = "Email is required.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email is not valid.";
    }

    if (!isset($password) || empty($password)) {
        $errors['password'] = "Password is required.";
    } else if (strlen($password) < 8 || strlen($password) > 12) {
        $errors['password'] = "Password must be between 8 and 12 characters.";
    } else if (!preg_match("/[0-9]/", $password)) {
        $errors['password'] = "Password must contain at least one number.";
    }

    if ($password !== $confirmPassword) {
        $errors['confirmPassword'] = "Passwords do not match.";
    }

    if (!empty($errors)) {
        session_start();

        $_SESSION['errors'] = $errors;

        header("Location: /register.php");
        die(); // exit();
    }
}
