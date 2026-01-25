<?php

namespace oop;

use mysqli;

abstract class Database
{
    public $sql;

    public function __construct()
    {
        $serverName = 'localhost';
        $userName = 'root';
        $password = '';
        $dbName = 'blog';

        $this->sql = new mysqli($serverName, $userName, $password, $dbName);

        if ($this->sql->connect_error) {
            die("Connection failed: " . $this->sql->connect_error);
        }
    }

    public function __destruct()
    {
        $this->sql->close();
    }
}
