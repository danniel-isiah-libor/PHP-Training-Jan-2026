<?php

namespace oop;

session_start();

require_once './oop/Database.php';
require_once './oop/Post.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: ../create-post.php");
  exit();
}

$user = $_SESSION['user'];
$postObj = new Post();

$title = $_POST['postTitle'] ?? '';
$content = $_POST['postContent'] ?? '';

$result = $postObj->create($title, $content, $user['id']);

if ($result['success']) {
  $_SESSION['success'] = 'Post created successfully!';
  header("Location: ../home.php");
} else {
  if (isset($result['errors'])) {
    $_SESSION['errors'] = $result['errors'];
  } else {
    $_SESSION['errors'] = ['general' => $result['error']];
  }
  header("Location: ../create-post.php");
}

exit();
