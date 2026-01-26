<?php

namespace oop;

use oop\Database;

class Login extends Database
{
    const LOGIN_PAGE = '../login.php';

    private $email, $password, $errors, $user;

    /**
     * This creates a new class instance.
     */
    public function __construct()
    {
        session_start();

        $this->email = htmlspecialchars($_POST['email']);
        $this->password = htmlspecialchars($_POST['password']);

        $this->errors = [];

        parent::__construct();

        $this->validateFields();
    }

    /**
     * Validates the input fields.
     * Collects errors if any field is invalid.
     * Redirects to login page if there are errors.
     */
    private function validateFields()
    {
        if (
            !isset($this->email) ||
            empty($this->email) ||

            !isset($this->password) ||
            empty($this->password)
        ) {
            $this->errors['email'] = "Invalid credentials.";
        } else if (isset($this->email) && !empty($this->email)) {
            $query = "SELECT * FROM users WHERE email_unique = '$this->email' LIMIT 1";

            $result = $this->sql->query($query);

            if ($result->num_rows < 1) {
                $this->errors['email'] = "Invalid credentials.";
            } else {
                $this->user = $result->fetch_assoc();
            }
        }

        if (!empty($this->errors)) {
            $_SESSION['errors'] = $this->errors;

            header("Location: " . self::LOGIN_PAGE);
            die(); // exit();
        }
    }

    /**
     * Authenticates the user.
     */
    public function authenticate()
    {
        $isVerified = password_verify($this->password, $this->user['password']);

        if (!$isVerified) {
            $this->errors['email'] = "Invalid credentials.";

            $_SESSION['errors'] = $this->errors;

            header("Location: " . self::LOGIN_PAGE);
            die(); // exit();
        }

        $_SESSION['user'] = $this->user;

        header("Location: ../profile.php");
        die();
    }
}
