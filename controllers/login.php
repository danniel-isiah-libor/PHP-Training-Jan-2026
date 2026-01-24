<?php

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$errors = [];

validateFields();

function validateFields()
{
    global $email, $password, $errors;

    if (!isset($email) || empty($email)) {
        $errors['email'] = "Invalid credentials.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid credentials.";
    }
    if (!isset($password) || empty($password)) {
        $errors['password'] = "Invalid credentials.";
    };
}
