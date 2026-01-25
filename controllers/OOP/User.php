<?php

namespace OOP;

require "./OOP/Profile.php";
require "./OOP/Database.php";


use OOP\Profile;
use OOP\Database;

class User extends Profile
{
    public function store(string $firstName, string $lastName, string $email, string $password)
    {
        $db = new Database;
        $conn = $db->connect();

        $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $firstName, $lastName, $email, $password);
        $stmt->execute();

        $stmt->close();
        $conn->close();
    }

    function read(string $email)
    {
        $db = new Database;
        $conn = $db->connect();

        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $_SESSION['user'] = $user;

        $stmt->close();
        $conn->close();
    }

    function getUser()
    {
        return [
            'name' => 'John Doe',
            'email' => 'john.doe@gmail.com',
        ];
    }
}
