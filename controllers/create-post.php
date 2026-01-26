<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../oop/Database.php";
require_once "../oop/Post.php";

use oop\Post;

try {
    $class = new Post();
    $class->create();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    error_log("Post creation error: " . $e->getMessage());
    die();
}
