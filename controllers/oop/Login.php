<?php

/**
 * Login class to handle user authentication
 */
class Login
{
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
    }

    /**
     * Authenticate user
     */
    public function authenticate()
    {
        //
    }
}
