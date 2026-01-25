<?php

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../404.php");
    die();
}

require "./OOP/LoginController.php";

$login = new LoginController;
