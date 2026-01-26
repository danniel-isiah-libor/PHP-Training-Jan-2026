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
  header("Location: ../home.php");
  exit();
}

$user = $_SESSION['user'];
$postObj = new Post();

$postId = $_POST['postId'] ?? null;
$title = $_POST['postTitle'] ?? '';
$content = $_POST['postContent'] ?? '';

if (!$postId) {
  header("Location: ../home.php");
  exit();
}

$result = $postObj->update($postId, $title, $content, $user['id']);

if ($result['success']) {
  $_SESSION['success'] = 'Post updated successfully!';
  header("Location: ../view-post.php?id=" . $postId);
} else {
  if (isset($result['errors'])) {
    $_SESSION['errors'] = $result['errors'];
  } else {
    $_SESSION['errors'] = ['general' => $result['error']];
  }
  header("Location: ../edit-post.php?id=" . $postId);
}

exit();
