<?php

namespace oop;

use oop\Database;

class Post extends Database
{
  private $errors;

  public function __construct()
  {
    parent::__construct();
    $this->errors = [];
  }

  // Get all posts with user information
  public function getAllPosts()
  {
    $query = "SELECT posts.*, users.first_name, users.last_name, users.email 
              FROM posts
              LEFT JOIN users ON posts.user_id = users.id
              ORDER BY posts.created_at DESC";

    $result = $this->sql->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
  }

  // Get single post by ID with user information
  public function getPostById($postId)
  {
    $postId = $this->sql->real_escape_string($postId);
    $query = "SELECT posts.*, users.first_name, users.last_name, users.email 
              FROM posts
              LEFT JOIN users ON posts.user_id = users.id
              WHERE posts.id = '$postId'";

    $result = $this->sql->query($query);
    return $result->fetch_assoc();
  }

  // Get posts by user ID
  public function getPostsByUserId($userId)
  {
    $userId = $this->sql->real_escape_string($userId);
    $query = "SELECT * FROM posts 
              WHERE user_id = '$userId' 
              ORDER BY created_at DESC";

    $result = $this->sql->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
  }

  // Create new post
  public function create($title, $content, $userId)
  {
    // Validate fields
    if (empty($title)) {
      $this->errors['title'] = "Post Title is required.";
    }
    if (empty($content)) {
      $this->errors['content'] = "Post Content is required.";
    }

    if (!empty($this->errors)) {
      return ['success' => false, 'errors' => $this->errors];
    }

    // Sanitize inputs
    $title = $this->sql->real_escape_string($title);
    $content = $this->sql->real_escape_string($content);
    $userId = $this->sql->real_escape_string($userId);

    $query = "INSERT INTO posts (user_id, title, content, created_at, updated_at) 
              VALUES ('$userId', '$title', '$content', NOW(), NOW())";

    $result = $this->sql->query($query);

    if ($result) {
      return ['success' => true, 'post_id' => $this->sql->insert_id];
    } else {
      return ['success' => false, 'error' => $this->sql->error];
    }
  }

  // Update existing post
  public function update($postId, $title, $content, $userId)
  {
    // Check if user owns the post
    if (!$this->isPostOwner($postId, $userId)) {
      return ['success' => false, 'error' => 'You do not have permission to edit this post.'];
    }

    // Validate fields
    if (empty($title)) {
      $this->errors['title'] = "Post Title is required.";
    }
    if (empty($content)) {
      $this->errors['content'] = "Post Content is required.";
    }

    if (!empty($this->errors)) {
      return ['success' => false, 'errors' => $this->errors];
    }

    // Sanitize inputs
    $postId = $this->sql->real_escape_string($postId);
    $title = $this->sql->real_escape_string($title);
    $content = $this->sql->real_escape_string($content);

    $query = "UPDATE posts 
              SET title = '$title', content = '$content', updated_at = NOW() 
              WHERE id = '$postId'";

    $result = $this->sql->query($query);

    if ($result) {
      return ['success' => true];
    } else {
      return ['success' => false, 'error' => $this->sql->error];
    }
  }

  // Delete post
  public function delete($postId, $userId)
  {
    // Check if user owns the post
    if (!$this->isPostOwner($postId, $userId)) {
      return ['success' => false, 'error' => 'You do not have permission to delete this post.'];
    }

    $postId = $this->sql->real_escape_string($postId);

    $query = "DELETE FROM posts WHERE id = '$postId'";
    $result = $this->sql->query($query);

    if ($result) {
      return ['success' => true];
    } else {
      return ['success' => false, 'error' => $this->sql->error];
    }
  }

  // Check if user owns the post
  private function isPostOwner($postId, $userId)
  {
    $postId = $this->sql->real_escape_string($postId);
    $userId = $this->sql->real_escape_string($userId);

    $query = "SELECT user_id FROM posts WHERE id = '$postId'";
    $result = $this->sql->query($query);

    if ($result && $result->num_rows > 0) {
      $post = $result->fetch_assoc();
      return $post['user_id'] == $userId;
    }

    return false;
  }
}
