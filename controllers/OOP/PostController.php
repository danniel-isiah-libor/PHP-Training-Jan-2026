<?php

namespace OOP;

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../../404.php");
    die();
}

require "./OOP/Database.php";

use OOP\Database;

class PostController
{
    const POST_PAGE = "../create-post.php";

    private $title;
    private $body;
    private $errors;

    function __construct()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            header("Location: ../404.php");
            die();
        }

        $this->title = trim(htmlspecialchars($_POST['post-title']));
        $this->body = trim(htmlspecialchars($_POST['post-body']));
        $this->errors = [];
    }

    function save()
    {
        session_start();

        if (!$this->isValidated()) {
            $_SESSION['errors'] = $this->errors;
            $_SESSION['old'] = $_POST;

            header("Location: " . self::POST_PAGE);
            die(); // exit();
        } else {

            $db = new Database;
            $conn = $db->connect();

            if (
                $_SERVER['REQUEST_METHOD'] === 'POST' &&
                ($_POST['_method'] ?? '') === 'PATCH'
            ) {
                $sql = "UPDATE posts SET title = ?, body = ? WHERE id = ?";
            } else {
                $sql = "INSERT INTO posts (user_id, title, body) VALUES (?, ?, ?)";
            }

            $stmt = $conn->prepare($sql);

            if (
                $_SERVER['REQUEST_METHOD'] === 'POST' &&
                ($_POST['_method'] ?? '') === 'PATCH'
            ) {
                $stmt->bind_param("sss", $this->title, $this->body, $_POST['post-id']);
            } else {
                $stmt->bind_param("sss", $_SESSION['user']['id'], $this->title, $this->body);
            }
            $stmt->execute();

            $stmt->close();
            $conn->close();

            $redirectUrl = '../home.php';
            header("Location: " . $redirectUrl);
        }
    }


    private function isValidated(): bool
    {

        $this->validateTitle($this->title);
        $this->validateBody($this->body);

        if (!empty($this->errors)) {
            return false;
        } else {
            unset($_SESSION['errors']);
            return true;
        }
    }

    private function validateTitle(string $title)
    {
        if (!isset($title) || empty($title)) {
            $this->errors['post-title'] = "Title is required.";
        } elseif (strlen($title) > 100) {
            $this->errors['post-title'] = "Title length maximum is 100.";
        }
    }


    private function validateBody(string $body)
    {

        if (!isset($body) || empty($body)) {
            $this->errors['post-body'] = "Body is required.";
        } elseif (strlen($body) > 1000) {
            $this->errors['post-body'] = "Body length maximum is 1000.";
        }
    }

    public function __destruct()
    {
        $this->save();
    }
}
