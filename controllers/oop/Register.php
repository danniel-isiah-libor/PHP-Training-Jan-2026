<?php

namespace App\Controllers;

use App\Controllers\Database;

/**
 * Register class to handle user registration
 */
class Register extends Database
{
    private $firstName;
    private $lastName;
    private $email;
    private $password;
    private $confirmPassword;
    private $errors = [];

    /**
     * Constructor to initialize registration data
     */
    public function __construct()
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Validate request method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../register.php");
            exit();
        }

        // Initialize parent (Database) constructor
        parent::__construct();

        $this->firstName = htmlspecialchars($_POST['first_name'] ?? '');
        $this->lastName = htmlspecialchars($_POST['last_name'] ?? '');
        $this->email = htmlspecialchars($_POST['email'] ?? '');
        $this->password = htmlspecialchars($_POST['password'] ?? '');
        $this->confirmPassword = htmlspecialchars($_POST['confirm_password'] ?? '');
    }

    /**
     * Validate registration fields
     */
    public function validateFields()
    {
        $this->errors = [];

        if (empty($this->firstName)) {
            $this->errors['firstName'] = "First name is required.";
        } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $this->firstName)) {
            $this->errors['firstName'] = "First name can only contain letters, spaces, hyphens, and apostrophes.";
        }

        if (empty($this->lastName)) {
            $this->errors['lastName'] = "Last name is required.";
        } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $this->lastName)) {
            $this->errors['lastName'] = "Last name can only contain letters, spaces, hyphens, and apostrophes.";
        }

        if (empty($this->email)) {
            $this->errors['email'] = "Email is required.";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = "Invalid email format.";
        }

        if (empty($this->password)) {
            $this->errors['password'] = "Password is required.";
        } elseif (strlen($this->password) < 6) {
            $this->errors['password'] = "Password must be at least 6 characters long.";
        } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $this->password)) {
            $this->errors['password'] = "Password must contain at least one uppercase letter, one lowercase letter, and one number.";
        }

        if ($this->password !== $this->confirmPassword) {
            $this->errors['confirmPassword'] = "Passwords do not match.";
        }

        if (!empty($this->errors)) {
            $_SESSION['errors'] = $this->errors;
            $_SESSION['old_input'] = $_POST;
            header("Location: ../register.php");
            die();
        }

        return true;
    }

    /**
     * Save user data
     */
    public function save()
    {
        // Validate fields first
        $this->validateFields();

        // Prepare the INSERT statement
        $query = "INSERT INTO users (first_name, last_name, email, password, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())";

        $statement = $this->sql->prepare($query);

        if (!$statement) {
            die("Prepare failed: " . $this->sql->error);
        }

        // Hash the password for security
        $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);

        // Bind parameters: s = string (4 strings)
        $statement->bind_param("ssss", $this->firstName, $this->lastName, $this->email, $hashedPassword);

        // Execute and check for success
        if ($statement->execute()) {
            $_SESSION['user'] = [
                'first_name' => $this->firstName,
                'last_name' => $this->lastName,
                'fullName' => $this->firstName . " " . $this->lastName,
                'email' => $this->email
            ];

            header("Location: ../profile.php");
            exit();
        } else {
            die("Execute failed: " . $statement->error);
        }
    }

    public function authenticate()
    {
        $query = "SELECT * FROM users WHERE email = '" . $this->email . "' LIMIT 1";
        $result = $this->sql->query($query);

        $user = $result->fetch_assoc();

        $_SESSION['user'] = $user;
        header("Location: ../profile.php");
        exit();
    }
}
