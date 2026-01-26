<?php

use oop\Database;

class Post extends Database
{
    private $title, $body, $errors;

    public function __construct()
    {
        session_start();

        $this->title = htmlspecialchars($_POST['title']);
        $this->body = htmlspecialchars($_POST['body']);

        $this->errors = [];

        $this->validate();

        parent::__construct();
    }

    private function validate()
    {
        if (!isset($this->title) || empty($this->title)) {
            $this->errors['title'] = "Title is required.";
        } else if (strlen($this->title) > 100) {
            $this->errors['title'] = "Title must be less than 100 characters.";
        }

        if (!isset($this->body) || empty($this->body)) {
            $this->errors['body'] = "Body is required.";
        } else if (strlen($this->body) > 3000) {
            $this->errors['body'] = "Body must be less than 3000 characters.";
        }

        if (!empty($this->errors)) {
            $_SESSION['errors'] = $this->errors;

            header('Location: /create-post.php');
            die();
        }
    }

    public function list()
    {
        //
    }

    public function show()
    {
        //
    }

    public function create()
    {
        $userId = $_SESSION['user']['id'];

        $query = "INSERT INTO posts (user_id, title, body, created_at, updated_at) 
        VALUES ('$userId', '$this->title', '$this->body', NOW(), NOW())";

        $response = $this->sql->query($query);

        if ($response) {
            header('Location: /home.php');
            die();
        } else {
            die("Error creating post: " . $this->sql->error);
        }
    }

    public function update()
    {
        //
    }

    public function delete()
    {
        //
    }

    public function __destruct()
    {
        //
    }
}
