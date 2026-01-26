<?php

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../404.php");
    die();
}

require "./OOP/PostController.php";

use OOP\PostController;

$post = new PostController;
