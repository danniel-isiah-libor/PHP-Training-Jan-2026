<?php

namespace oop;

use oop\Database;

class Register extends Database
{
    private $firstName,
        $lastName,
        $email,
        $password,
        $confirmPassword,
        $errors;

    /**
     * This creates a new class instance.
     */
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->firstName = htmlspecialchars($_POST['firstName'] ?? ''); // alpha and required
        $this->lastName = htmlspecialchars($_POST['lastName'] ?? ''); // alpha and required
        $this->email = htmlspecialchars($_POST['email'] ?? ''); // email format and required
        $this->password = htmlspecialchars($_POST['password'] ?? ''); // required min and max with num
        $this->confirmPassword = htmlspecialchars($_POST['confirmPassword'] ?? ''); // match password

        $this->errors = [];

        $this->validateFields();

        parent::__construct();
    }

    /**
     * Validates the input fields.
     * Collects errors if any field is invalid.
     * Redirects to register page if there are errors.
     */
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
            $this->errors['confirmPassword'] = "Passwords do not match.";
        }

        if (!empty($this->errors)) {
            $_SESSION['errors'] = $this->errors;

            header("Location: ../register.php");
            die(); // exit();
        }
    }

    /**
     * Saves the user.
     */
    public function save()
    {
        $password = password_hash($this->password, PASSWORD_BCRYPT); // ARGON2I

        /**
         * long method...
         */
        $query = "INSERT INTO users (first_name, last_name, email, password, created_at, updated_at)
        VALUES (?,?,?,?,NOW(),NOW())";

        $statement = $this->sql->prepare($query);

        if ($statement === false) {
            die("Prepare failed: " . $this->sql->error);
        }

        $statement->bind_param(
            "ssss",
            $this->firstName,
            $this->lastName,
            $this->email,
            $password
        );

        if (!$statement->execute()) {
            die("Execute failed: " . $statement->error);
        }

        /**
         * shortcut...
         */
        // $query = "INSERT INTO users (first_name, last_name, email, password, created_at, updated_at)
        // VALUES ('$this->firstName', '$this->lastName', '$this->email', '$password', NOW(), NOW())";

        // $this->sql->query($query);

        $this->authenticate();
    }

    /**
     * Authenticates the user.
     */
    private function authenticate()
    {
        $query = "SELECT * FROM users WHERE email = '$this->email' LIMIT 1";

        $result = $this->sql->query($query);

        $user = $result->fetch_assoc();

        $_SESSION['user'] = $user;

        header("Location: ../profile.php");
        die(); // exit();
    }
}
