<?php

namespace OOP;

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../../404.php");
    die();
}

require "./OOP/User.php";

use OOP\User;

class LoginController
{
    const LOGIN_PAGE = "../login.php";

    private $email;
    private $password;
    private $errors;

    function __construct()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            header("Location: ../404.php");
            die();
        }

        $this->email = htmlspecialchars($_POST['email']); // email format and required
        $this->password = htmlspecialchars($_POST['password']); // required min and max with num
        $this->errors = [];
    }

    function startSession()
    {
        session_start();

        if (!$this->isValidated()) {
            $_SESSION['errors'] = $this->errors;
            $_SESSION['old'] = $_POST;

            header("Location: " . self::LOGIN_PAGE);
            die(); // exit();
        } else {
            // Check if there's a stored redirect URL from when user clicked login
            $redirectUrl = $_SESSION['intended_url'] ?? '../home.php';
            unset($_SESSION['intended_url']); // Clean up the session
            header("Location: " . $redirectUrl);
        }
    }


    private function authenticate()
    {
        $user = new User;
        $user->read($this->email);

        if (!$_SESSION['user']['id']) {
            return null;
        }

        return $user;
    }


    private function isValidated(): bool
    {

        $this->validateEmail($this->email);
        $this->validatePassword($this->password);

        if (!empty($this->errors)) {
            return false;
        } else {
            unset($_SESSION['errors']);
            return true;
        }
    }

    private function validateEmail(string $email)
    {
        if (!isset($email) || empty($email) || !$this->authenticate()) {
            $this->errors['email'] = "Invalid credentials.";
        }
    }

    private function validatePassword(string $password)
    {

        if (!isset($password) || empty($password) || !password_verify($password, $_SESSION['user']['password'])) {
            $this->errors['email'] = "Invalid credentials.";
        }
    }

    public function __destruct()
    {
        $this->startSession();
    }
}
