<?php
$email = $_POST['email'];
$password = $_POST['password'];

$errors = [];

if (isset($email) || empty($email)) {
    $errors['email'] = "A valid email is required.";
}
if (!isset($password) || empty($password)) {
    $errors['password'] = "Password is required.";
}
if (!empty($errors)) {
    session_start();

    $_SESSION['errors'] = $errors;

    header("Location: ../login.php");
    die(); // exit();
}
