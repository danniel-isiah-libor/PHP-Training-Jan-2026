<?php

namespace oop;

use oop\Database;

class Post extends Database
{
    private $title, $body, $image, $errors = [];

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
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

        // Validate image if uploaded
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            $max_size = 10 * 1024 * 1024; // 10MB

            if (!in_array($_FILES['image']['type'], $allowed_types)) {
                $this->errors['image'] = "Only JPG, PNG, and GIF images are allowed.";
            } else if ($_FILES['image']['size'] > $max_size) {
                $this->errors['image'] = "Image size must be less than 10MB.";
            }
        }

        return empty($this->errors);
    }

    private function handleImageUpload()
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/posts/';

            // Create directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid('post_', true) . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                return 'uploads/posts/' . $file_name;
            }
        }
        return null;
    }

    public function list()
    {
        $stmt = $this->sql->prepare("SELECT * FROM posts");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function show() {}
    public function create()
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header("Location: ../login.php");
            exit;
        }

        // Get and sanitize input
        $this->title = htmlspecialchars($_POST['title'] ?? '');
        $this->body = htmlspecialchars($_POST['body'] ?? '');

        // Validate input
        if (!$this->validate()) {
            $_SESSION['errors'] = $this->errors;
            header("Location: ../create_post.php");
            exit;
        }

        // Handle image upload
        $this->image = $this->handleImageUpload();

        // Insert into database - always include image field (NULL if no image)
        $stmt = $this->sql->prepare("INSERT INTO posts (user_id, title, body, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user['id'], $this->title, $this->body, $this->image);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Post created successfully!';
            header("Location: ../home.php");
            exit;
        } else {
            $_SESSION['errors'] = ['database' => 'Failed to create post. Please try again.'];
            header("Location: ../create_post.php");
            exit;
        }
    }
    public function read()
    {
        //   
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
