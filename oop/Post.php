<?php

use oop\Database;

class Post extends Database
{
    private $title, $body, $errors;

    public function __construct()
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        parent::__construct();
    }

    public function formInitialize()
    {
        $this->title = htmlspecialchars($_POST['title']);
        $this->body = htmlspecialchars($_POST['body']);

        $this->errors = [];

        $this->validate();

        return $this;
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

        return $this;
    }

    public function list()
    {
        $query = "SELECT posts.id, posts.title, posts.body, posts.updated_at, users.first_name, users.last_name, users.email FROM posts
        LEFT JOIN users ON posts.user_id = users.id
        ORDER BY posts.updated_at DESC";

        $results = $this->sql->query($query);

        $posts = [];

        while ($row = $results->fetch_assoc()) {
            $posts[] = $row;
        }

        return $posts;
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
