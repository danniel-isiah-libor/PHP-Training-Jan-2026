<?php

$firstName = htmlspecialchars($_POST['firstName']); // alpha and required
$lastName = htmlspecialchars($_POST['lastName']); // alpha and required
$email = htmlspecialchars($_POST['email']); // email format and required
$password = htmlspecialchars($_POST['password']); // required min and max with num
$confirmPassword = htmlspecialchars($_POST['cpassword']); // match password

$errors = [];
$users = [];


validateFields();

if ($firstName && $lastName && $email && $password && ($password === $confirmPassword)) {
  session_start();

  $_SESSION['user'] = [
    'firstName' => $firstName,
    'lastName' => $lastName,
    'email' => $email
  ];

  header("Location: ../home.php");
}



function validateFields()
{
  global $firstName, $lastName, $email, $password, $confirmPassword, $errors;

  if (!isset($firstName) || empty($firstName)) {
    $errors['firstName'] = 'First Name is required';
  }
  if (!isset($lastName) || empty($lastName)) {
    $errors['lastName'] = 'Last Name is required';
  }

  if (!isset($email) || empty($email)) {
    $errors['email'] = 'Email is required';
  }

  if (!isset($password) || empty($password)) {
    $errors['password'] = 'Password is required';
  }

  if ($password !== $confirmPassword) {
    $errors['cpassword'] = 'Password do not match';
  }

  if (!empty($errors)) {
    session_start();

    $_SESSION['errors'] = $errors;



    header("Location: ../register.php");
    die();
    // exit();
  }
}
