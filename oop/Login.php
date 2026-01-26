<?php

namespace oop;

use oop\Database;

class Login extends Database
{
    const LOGIN_PAGE = '../login.php';

    private $email;
    private $password;
    private $errors = [];
    private $user;

    public function __construct()
    {
        session_start();
        parent::__construct();

        $this->email = $_POST['email'] ?? '';
        $this->password = $_POST['password'] ?? '';
    }

    private function validateFields()
    {
        if (empty($this->email) || empty($this->password)) {
            $this->errors[] = "Invalid credentials.";
            return false;
        }

        $stmt = $this->sql->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $this->email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->errors[] = "Invalid credentials.";
            return false;
        }

        $this->user = $result->fetch_assoc();
        return true;
    }

    public function authenticate()
    {
        if (!$this->validateFields()) {
            $_SESSION['errors'] = $this->errors;
            header("Location: " . self::LOGIN_PAGE);
            exit;
        }

        if (!password_verify($this->password, $this->user['password'])) {
            $_SESSION['errors'] = ["Invalid credentials."];
            header("Location: " . self::LOGIN_PAGE);
            exit;
        }

        $_SESSION['user'] = $this->user;
        header("Location: ../profile.php");
        exit;
    }
}
