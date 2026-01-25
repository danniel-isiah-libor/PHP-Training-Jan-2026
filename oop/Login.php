<?php

class Login extends Database
{
    const LOGIN_PAGE = '../login.php';

    private $email, $password, $errors;

    /**
     * This creates a new class instance.
     */
    public function __construct()
    {
        session_start();

        $this->email = htmlspecialchars($_POST['email']);
        $this->password = htmlspecialchars($_POST['password']);

        $this->errors = [];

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
        }

        if (!empty($this->errors)) {
            session_start();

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
        // authenticating....
    }
}
