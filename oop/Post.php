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
        $id = $_GET['id'];

        $query = "SELECT posts.id, posts.user_id, posts.title, posts.body, posts.updated_at, posts.file, users.first_name, users.last_name, users.email 
        FROM posts
        LEFT JOIN users ON posts.user_id = users.id
        WHERE posts.id = '$id' LIMIT 1";

        $result = $this->sql->query($query);

        if ($result->num_rows < 1) {
            header("Location: /404.php");
            die();
        } else {
            return $result->fetch_assoc();
        }
    }

    public function create()
    {
        $csvTempPath = $_FILES['csv-file']['tmp_name'];

        $path = '../uploads/' . $_FILES['csv-file']['name'];

        move_uploaded_file($csvTempPath, $path);

        var_dump(readfile($path));
        die();

        $temporaryPath = $_FILES['file-upload']['tmp_name'];

        $extension = pathinfo($_FILES['file-upload']['name'], PATHINFO_EXTENSION);

        $fileName = strtotime('now') . '_' . rand() . '.' . $extension;

        $response = move_uploaded_file($temporaryPath, '../uploads/' . $fileName);

        $userId = $_SESSION['user']['id'];

        $query = "INSERT INTO posts (user_id, title, body, created_at, updated_at, file) 
        VALUES ('$userId', '$this->title', '$this->body', NOW(), NOW(), '$fileName')";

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
        $post = $this->show();

        if ($post['user_id'] !== $_SESSION['user']['id']) {
            die("Unauthorized action.");
        }

        $id = $_GET['id'];

        $query = "UPDATE posts SET title = '$this->title', body = '$this->body', updated_at = NOW() 
        WHERE id = '$id'";

        $result = $this->sql->query($query);

        if (!$result) {
            die("Error updating post: " . $this->sql->error);
        } else {
            header('Location: /show-post.php/?id=' . $id);
            die();
        }
    }

    public function delete()
    {
        $post = $this->show();

        if ($post['user_id'] !== $_SESSION['user']['id']) {
            die("Unauthorized action.");
        }

        $id = $_GET['id'];

        $query = "DELETE FROM posts WHERE id = '$id'";

        $result = $this->sql->query($query);

        if (!$result) {
            die("Error deleting post: " . $this->sql->error);
        } else {
            header('Location: /home.php');
            die();
        }
    }

    public function __destruct()
    {
        //
    }
}
