<?php

namespace oop;

use oop\Database;

class Login extends Database
{

  private $email, $password, $errors;

  public function __construct()
  {
    parent::__construct();

    session_start();
    $this->email = htmlspecialchars($_POST['email']);
    $this->password = htmlspecialchars($_POST['password']);

    $this->errors = [];

    $this->validateFields();
  }

  private function validateFields()
  {
    if (!isset($this->email) || empty($this->email)) {
      $this->errors['email'] = 'Email is required';
    }

    if (!isset($this->password) || empty($this->password)) {
      $this->errors['password'] = 'Password is required';
    }

    if (!empty($this->errors)) {
      session_start();

      $_SESSION['errors'] = $this->errors;



      header("Location: /login.php");
      die();
      // exit();
    }
  }

  public function authenticate()
  {
    // Hash the password with md5 to match registration
    $hashedPassword = md5($this->password);

    // Query to check if email and password match
    $qry = "SELECT id, first_name, last_name, email FROM users WHERE email = '$this->email' AND password = '$hashedPassword'";

    $result = $this->sql->query($qry);

    if ($result->num_rows > 0) {
      // Get user data
      $user = $result->fetch_assoc();

      // Store user info in session
      $_SESSION['user'] = $user;

      header("Location: /profile.php");
      die();
    } else {
      // Login failed
      $_SESSION['errors']['login'] = 'Invalid email or password';
      header("Location: /login.php");
      die();
    }
  }
}
