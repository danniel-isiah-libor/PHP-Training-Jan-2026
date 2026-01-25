<?php
require_once "./controllers/oop/Register.php";


session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    die();
}

$firstName = htmlspecialchars($_POST['first_name']);
$lastName = htmlspecialchars($_POST['last_name']);
$email = htmlspecialchars($_POST['email']);
$password = htmlspecialchars($_POST['password']);
$confirmPassword = htmlspecialchars($_POST['confirm_password']);

$errors = [];

validateFields();

// Saving user to database logic goes here

// Session...
// Store session...
$_SESSION['user'] = [
    'first_name' => $firstName,
    'last_name' => $lastName,
    'email' => $email
];

// Redirect to profile
header("Location: ../profile.php");
exit();

function validateFields()
{

    global $firstName, $lastName, $email, $password, $confirmPassword, $errors;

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
        die();
    }
}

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
