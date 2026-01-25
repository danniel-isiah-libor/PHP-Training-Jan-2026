<?php

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../404.php");
    die();
}

require "./OOP/LoginController.php";

use OOP\LoginController;

$login = new LoginController;
