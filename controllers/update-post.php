<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../oop/Database.php";
require_once "../oop/Post.php";

use oop\Post;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if (!$id) {
        header("Location: ../home.php");
        exit;
    }

    try {
        $post = new Post();
        $post->update($id);
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        error_log("Post update error: " . $e->getMessage());
        die();
    }
} else {
    header("Location: ../home.php");
    exit;
}
