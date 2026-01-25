<?php

namespace OOP;

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../../404.php");
    die();
}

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
            $_SESSION['user'] = [
                "email" => $this->email,
            ];

            header("Location: ../home.php");
        }
    }

    function save()
    {
        $this->authenticate();
    }

    private function authenticate() {}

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
        if (!isset($email) || empty($email)) {
            $this->errors['email'] = "Invalid credentials.";
        }
    }

    private function validatePassword(string $password)
    {

        if (!isset($password) || empty($password)) {
            $this->errors['email'] = "Invalid credentials.";
        }
    }

    public function __destruct()
    {
        $this->startSession();
    }
}
