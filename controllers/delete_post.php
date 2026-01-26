<?php
require_once "../oop/Database.php";
require_once "../oop/Post.php";

use oop\Post;

// Enable error reporting for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['id'])) {
    header("Location: ../home.php");
    exit;
}

$postId = $_GET['id'];
$post = new Post();

$result = $post->delete($postId);

if ($result['status']) {
    $_SESSION['success'] = $result['message'];
} else {
    $_SESSION['errors'] = ['delete' => $result['message']];
}

header("Location: ../home.php");
exit;
