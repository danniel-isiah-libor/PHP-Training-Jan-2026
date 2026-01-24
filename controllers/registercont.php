<?php

var_dump($_GET['id']);

$fname = $_POST['First Name'];
$lname = $_POST['Last Name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];

$errors = [];

if (!isset($fname) || empty($fname)) {
    $errors['firstName'] = "First Name is required.";
} else if (!preg_match("/^[a-zA-Z]+$/", $fname)) {
    $errors['firstName'] = "First Name must contain only letters.";
}

if (!isset($lname) || empty($lname)) {
    $errors['lastName'] = "Last Name is required.";
} else if (!preg_match("/^[a-zA-Z]+$/", $lname)) {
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

if (!empty($errors)) {
    session_start();

    $_SESSION['errors'] = $errors;

    header("Location: /register.php");
    die(); // exit();
}
