<?php

namespace OOP;

require "./OOP/User.php";

use OOP\User;

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../../404.php");
    die();
}

class RegisterController
{
    private $firstName;
    private $lastName;
    private $email;
    private $password;
    private $confirmPassword;
    private $errors = [];

    function __construct()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            header("Location: ../404.php");
            die();
        }

        $this->firstName = htmlspecialchars($_POST['first-name']); // alpha and required
        $this->lastName = htmlspecialchars($_POST['last-name']); // alpha and required
        $this->email = htmlspecialchars($_POST['email']); // email format and required
        $this->password = htmlspecialchars($_POST['password']); // required min and max with num
        $this->confirmPassword = htmlspecialchars($_POST['confirm-password']); // match password
        $this->errors = [];
    }

    function startSession()
    {
        session_start();

        if (!$this->isValidated()) {
            $_SESSION['errors'] = $this->errors;
            $_SESSION['old'] = $_POST;


            header("Location: ../register.php");
            die(); // exit();
        } else {
            $this->save();
        }
    }

    function save()
    {
        $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
        $user = new User;
        $user->store($this->firstName, $this->lastName, $this->email, $hashedPassword);
        $this->authenticate();
    }

    private function authenticate()
    {
        $user = new User;
        $user->read($this->email);
        header("Location: ../home.php");
    }

    private function emailExists(string $email): bool
    {
        $user = new User;
        $user->read($email);
        return  $_SESSION['user']['id'] !== null;
    }

    private function isValidated(): bool
    {

        $this->validateFirstName($this->firstName);
        $this->validateLastName($this->lastName);
        $this->validateEmail($this->email);
        $this->validatePassword($this->password, $this->confirmPassword);

        if (!empty($this->errors)) {
            return false;
        } else {
            unset($_SESSION['errors']);
            return true;
        }
    }

    private function validateFirstName(string $firstName)
    {
        if (!isset($firstName) || empty($firstName)) {
            $this->errors['first-name'] = "First Name is required.";
        } else if (!preg_match("/^[a-zA-Z]+$/", $firstName)) {
            $this->errors['first-name'] = "First Name must contain only letters.";
        }
    }

    private function validateLastName(string $lastName)
    {
        if (!isset($lastName) || empty($lastName)) {
            $this->errors['last-name'] = "Last Name is required.";
        } else if (!preg_match("/^[a-zA-Z]+$/", $lastName)) {
            $this->errors['last-name'] = "Last Name must contain only letters.";
        }
    }

    private function validateEmail(string $email)
    {
        if (!isset($email) || empty($email)) {
            $this->errors['email'] = "Email is required.";
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = "Email is not valid.";
        } else if ($this->emailExists($this->email)) {
            $this->errors['email'] = "Email already exists.";
        }
    }

    private function validatePassword(string $password, string $confirmPassword)
    {

        if (!isset($password) || empty($password)) {
            $this->errors['password'] = "Password is required.";
        } else if (strlen($password) < 8 || strlen($password) > 12) {
            $this->errors['password'] = "Password must be between 8 and 12 characters.";
        } else if (!preg_match("/[0-9]/", $password)) {
            $this->errors['password'] = "Password must contain at least one number.";
        }

        if ($password !== $confirmPassword) {
            $this->errors['confirm-password'] = "Passwords do not match.";
        }
    }

    public function __destruct()
    {
        $this->startSession();
    }
}
