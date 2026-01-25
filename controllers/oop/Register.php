<?php

namespace oop;

use oop\Database;

class Register extends Database
{
  private $firstName, $lastName, $email, $password, $confirmPassword, $errors;

  public function __construct()
  {
    // Call parent constructor to initialize database connection
    parent::__construct();

    // if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //     header("Location: /404.php");
    //     die();
    // }

    session_start();

    $this->firstName = htmlspecialchars($_POST['firstName']); // alpha and required
    $this->lastName = htmlspecialchars($_POST['lastName']); // alpha and required
    $this->email = htmlspecialchars($_POST['email']); // email format and required
    $this->password = htmlspecialchars($_POST['password']); // required min and max with num
    $this->confirmPassword = htmlspecialchars($_POST['cpassword']); // match password

    $this->errors = [];

    $this->validateFields();
  }

  private function validateFields()
  {
    if (!isset($this->firstName) || empty($this->firstName)) {
      $this->errors['firstName'] = "First Name is required.";
    } else if (!preg_match("/^[a-zA-Z]+$/", $this->firstName)) {
      $this->errors['firstName'] = "First Name must contain only letters.";
    }

    if (!isset($this->lastName) || empty($this->lastName)) {
      $this->errors['lastName'] = "Last Name is required.";
    } else if (!preg_match("/^[a-zA-Z]+$/", $this->lastName)) {
      $this->errors['lastName'] = "Last Name must contain only letters.";
    }

    if (!isset($this->email) || empty($this->email)) {
      $this->errors['email'] = "Email is required.";
    } else if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
      $this->errors['email'] = "Email is not valid.";
    }

    if (!isset($this->password) || empty($this->password)) {
      $this->errors['password'] = "Password is required.";
    } else if (strlen($this->password) < 8 || strlen($this->password) > 12) {
      $this->errors['password'] = "Password must be between 8 and 12 characters.";
    } else if (!preg_match("/[0-9]/", $this->password)) {
      $this->errors['password'] = "Password must contain at least one number.";
    }

    if ($this->password !== $this->confirmPassword) {
      $this->errors['cpassword'] = "Passwords do not match.";
    }

    if (!empty($this->errors)) {
      $_SESSION['errors'] = $this->errors;

      header("Location: /register.php");
      die(); // exit();
    }
  }

  public function save()
  {
    // Hash password with md5
    $hashedPassword = md5($this->password);

    // Simple insert query
    $query = "INSERT INTO users (first_name, last_name, email, password, created_at, updated_at) 
    VALUES ('$this->firstName', '$this->lastName', '$this->email', '$hashedPassword', NOW(), NOW())";

    $result = $this->sql->query($query);

    if ($result) {
      echo "User registered successfully!";
    } else {
      echo "Error: " . $this->sql->error;
      die();
    }

    $this->authenticate();
  }

  private function authenticate()
  {
    $query = "SELECT * FROM users WHERE email = '$this->email' LIMIT 1";
    $result = $this->sql->query($query);

    $user = $result->fetch_assoc();

    // authenticating....
    $_SESSION['user'] = $user;

    header("Location: ../../profile.php");
    die(); // exit();
  }
}
