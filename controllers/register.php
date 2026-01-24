<?php
session_start();

$firstName = $_POST['first_name'] ?? '';
$lastName = $_POST['last_name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$errors = [];

if (empty($firstName)) {
    $errors['firstName'] = "First name is required.";
} elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $firstName)) {
    $errors['firstName'] = "First name can only contain letters, spaces, hyphens, and apostrophes.";
}

if (empty($lastName)) {
    $errors['lastName'] = "Last name is required.";
} elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $lastName)) {
    $errors['lastName'] = "Last name can only contain letters, spaces, hyphens, and apostrophes.";
}

if (empty($email)) {
    $errors['email'] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Invalid email format.";
}

if (empty($password)) {
    $errors['password'] = "Password is required.";
} elseif (strlen($password) < 6) {
    $errors['password'] = "Password must be at least 6 characters long.";
} elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
    $errors['password'] = "Password must contain at least one uppercase letter, one lowercase letter, and one number.";
}

if ($password !== $confirmPassword) {
    $errors['confirmPassword'] = "Passwords do not match.";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_input'] = $_POST;
    header("Location: ../register.php");
    exit();
}

// Registration successful - process the data
// TODO: Save to database

// For now, just display success
$_SESSION['success'] = "Registration successful! You can now login.";
header("Location: ../login.php");
exit();
