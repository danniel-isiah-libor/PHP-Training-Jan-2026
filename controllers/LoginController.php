<?php

$email = $_POST['email']; // email format and required
$password = $_POST['password']; // required min and max with num

$errors = [];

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
