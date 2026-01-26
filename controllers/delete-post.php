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

if (!$postId) {
  header("Location: ../home.php");
  exit();
}

$result = $postObj->delete($postId, $user['id']);

if ($result['success']) {
  $_SESSION['success'] = 'Post deleted successfully!';
  header("Location: ../home.php");
} else {
  $_SESSION['errors'] = ['general' => $result['error']];
  header("Location: ../view-post.php?id=" . $postId);
}

exit();
