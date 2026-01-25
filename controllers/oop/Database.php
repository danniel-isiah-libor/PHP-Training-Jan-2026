<?php

namespace App\Controllers;

use mysqli;

abstract class Database
{
    public $sql;
    public function __construct()
    {
        // Open database connection...
        $serverName = "localhost";
        $username = "root";
        $password = "";
        $dbName = "blog";

        $this->sql = new mysqli($serverName, $username, $password, $dbName);

        if ($this->sql->connect_error) {
            die("Connection failed: " . $this->sql->connect_error);
        } else {
            echo "Connected successfully";
        }
    }

    public function __destruct()
    {
        // Close database connection...
        $this->sql->close();
    }
};
