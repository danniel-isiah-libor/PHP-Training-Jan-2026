<?php

namespace oop;

use oop\Database;

class Post extends Database
{
    private $title;
    private $body;
    private $errors = [];

    public function __construct()
    {
        parent::__construct(); // Initialize database first

        // Only set if POST exists to prevent undefined index errors
        $this->title = isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '';
        $this->body  = isset($_POST['body']) ? htmlspecialchars($_POST['body']) : '';

        $this->errors = [];
    }

    /** Validate title and body */
    private function validate()
    {
        if (!isset($this->title) || empty(trim($this->title))) {
            $this->errors['title'] = "Title is required.";
        } elseif (strlen($this->title) > 100) {
            $this->errors['title'] = "Title must be less than 100 characters.";
        }

        if (!isset($this->body) || empty(trim($this->body))) {
            $this->errors['body'] = "Body is required.";
        } elseif (strlen($this->body) > 3000) {
            $this->errors['body'] = "Body must be less than 3000 characters.";
        }

        if (!empty($this->errors)) {
            $_SESSION['errors'] = $this->errors;
            header('Location: ../create-post.php'); // adjust path based on your folder
            exit();
        }
    }

    /** Create a new post */
    public function create()
    {
        $this->validate(); // Ensure validation runs before insert

        $userId = $_SESSION['user']['id'];

        $query = "INSERT INTO post (user_id, title, body, created_at, updated_at) 
                  VALUES ('$userId', '$this->title', '$this->body', NOW(), NOW())";

        $response = $this->sql->query($query);

        if ($response) {
            $post_id = $this->sql->insert_id; // Get last inserted ID

            // Redirect to show the newly created post
            header('Location: ../show-post.php?id=' . $post_id);
            exit();
        } else {
            die("Error creating post: " . $this->sql->error);
        }
    }

    /** Show a single post by ID, including author info */
    public function show($id)
    {
        $id = (int)$id;
        $query = "SELECT post.*, users.first_name, users.last_name, users.email
                  FROM post
                  JOIN users ON post.user_id = users.id
                  WHERE post.id = $id
                  LIMIT 1";

        $result = $this->sql->query($query);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }

        return null;
    }

    /** List all posts */
    public function list()
    {
        $query = "SELECT post.*, users.first_name, users.last_name 
                  FROM post 
                  JOIN users ON post.user_id = users.id
                  ORDER BY post.created_at DESC";

        $result = $this->sql->query($query);
        $posts = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
        }

        return $posts;
    }

    /** Update a post */
    public function update($id)
    {
        $this->validate();

        $id = (int)$id;
        $query = "UPDATE post SET title='$this->title', body='$this->body', updated_at=NOW() 
                  WHERE id=$id AND user_id=" . $_SESSION['user']['id'];

        $response = $this->sql->query($query);
        return $response;
    }

    /** Delete a post */
    public function delete($id)
    {
        $id = (int)$id;
        $query = "DELETE FROM post WHERE id=$id AND user_id=" . $_SESSION['user']['id'];

        $response = $this->sql->query($query);
        return $response;
    }

    public function __destruct()
    {
        $this->sql->close();
    }
}
