<?php

class Login
{
    private $email;
    private $password;
    private $errors = [];

    public function __construct()
    {
        $this->email = htmlspecialchars($_POST['email']) ?? '';
        $this->password = htmlspecialchars($_POST['password']) ?? '';
    }

    public function validateFields()
    {
        $this->errors;

        if (!isset($this->email) || empty($this->email)) {
            $errors['email'] = "Invalid credentials.";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid credentials.";
        }
        if (!isset($this->password) || empty($this->password)) {
            $errors['password'] = "Invalid credentials.";
        };
    }

    public function authenticate()
    {
        //
    }
}
