<?php

require_once '../oop/Database.php';
require_once '../oop/Post.php';

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// Enable errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    $post = new \oop\Post(); // instantiate Post
    var_dump($post);
    $post->create();          // call create() to save data
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}



/**require_once '../oop/Database.php';
require_once '../oop/Post.php';

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}*/
