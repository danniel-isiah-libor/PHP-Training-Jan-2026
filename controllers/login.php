<?php

$email = $_POST['email']; // email format and required
$password = $_POST['password']; // required min and max with num

$errors = [];

validationFields();


function validationFields()
{
  if (!isset($email) || empty($email)) {
    $errors['email'] = 'Email is required';
  }

  if (!isset($password) || empty($password)) {
    $errors['password'] = 'Password is required';
  }

  if (!empty($errors)) {
    session_start();

    $_SESSION['errors'] = $errors;



    header("Location: ../login.php");
    die();
    // exit();
  }
}

var_dump($errors);
