<?php

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../404.php");
    die();
}

$firstName = htmlspecialchars($_POST['first-name']); // alpha and required
$lastName = htmlspecialchars($_POST['last-name']); // alpha and required
$email = htmlspecialchars($_POST['email']); // email format and required
$password = htmlspecialchars($_POST['password']); // required min and max with num
$confirmPassword = htmlspecialchars($_POST['confirm-password']); // match password

$errors = [];

if (validateFields()) {
    session_start();
    $_SESSION['user'] = [
        "first-name" => $firstName,
        "last-name" => $lastName,
        "email" => $email,
    ];

    header("Location: ../home.php");
}



function validateFields()
{
    global $firstName, $lastName, $email, $password, $confirmPassword, $errors;
    if (!isset($firstName) || empty($firstName)) {
        $errors['first-name'] = "First Name is required.";
    } else if (!preg_match("/^[a-zA-Z]+$/", $firstName)) {
        $errors['first-name'] = "First Name must contain only letters.";
    }

    if (!isset($lastName) || empty($lastName)) {
        $errors['last-name'] = "Last Name is required.";
    } else if (!preg_match("/^[a-zA-Z]+$/", $lastName)) {
        $errors['last-name'] = "Last Name must contain only letters.";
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
        $errors['confirm-password'] = "Passwords do not match.";
    }

    if (!empty($errors)) {
        session_start();

        $_SESSION['errors'] = $errors;

        header("Location: ../register.php");
        die(); // exit();
    }

    unset($_SESSION['errors']);
    return true;
}
