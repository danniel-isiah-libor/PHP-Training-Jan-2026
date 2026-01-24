<?php

var_dump($_GET['id']);

$fname = $_POST['First Name'];
$lname = $_POST['Last Name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];

$errors = [];

if (!isset($fname) || empty($fname)) {
    $errors['First Name'] = "First Name is required.";
}

if (!isset($lname) || empty($lname)) {
    $errors['Last Name'] = "Last Name is required.";
}

if (!isset($password) || empty($password)) {
    $errors['Password'] = "Password is required.";
}

if (!empty('errors')) {
    session_start();

    $_SESSION('error') = $errors;

    session_destroy();
}
