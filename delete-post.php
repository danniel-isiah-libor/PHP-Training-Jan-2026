<?php

session_start();

require "./controllers/OOP/Database.php";

use OOP\Database;

if (isset($_SESSION['user'], $_POST['user-id'], $_POST['_method']) && (int)$_SESSION['user']['id'] === (int)$_POST['user-id'] && $_POST['_method'] === "DELETE") {

    $db = new Database;
    $conn = $db->connect();

    $sql = "DELETE FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $_GET['id']);
    $stmt->execute();

    $stmt->close();
    $conn->close();
    header("Location: ./home.php");
} else {
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? './register.php'));
    exit;
}
