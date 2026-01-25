<?php

namespace App\Controllers;

use App\Controllers\Database;

/**
 * Login class to handle user authentication
 */
class Login extends Database
{
    const LOGIN_PAGE = "../login.php";

    private $email;
    private $password;
    private $errors = [];

    /**
     * Constructor to initialize login data
     */
    public function __construct()
    {
        $this->email = htmlspecialchars($_POST['email'] ?? '');
        $this->password = htmlspecialchars($_POST['password'] ?? '');

        parent::__construct();
    }

    /**
     * Validate login fields
     */
    public function validateFields()
    {
        $this->errors = [];

        if (!isset($this->email) || empty($this->email)) {
            $this->errors['email'] = "Invalid credentials.";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = "Invalid credentials.";
        }
        if (!isset($this->password) || empty($this->password)) {
            $this->errors['password'] = "Invalid credentials.";
        };
        if (!empty($this->errors)) {
            session_start();

            $_SESSION['errors'] = $this->errors;

            header("Location: " . self::LOGIN_PAGE);
            die(); // exit();
        }

        
    }

    /**
     * Authenticate user
     */
    public function authenticate()
    {

    }
}
