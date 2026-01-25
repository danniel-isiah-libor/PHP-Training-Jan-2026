<?php

namespace OOP;

use mysqli;

class Database
{

    private $servername;
    private  $username;
    private $password;
    private $dbname;

    public $conn;

    function __construct()
    {
        $this->servername = "localhost";
        $this->username = "root";
        $this->password = "";
        $this->dbname = "blog";
    }

    public function connect()
    {
        // Create connection
        $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);

        // Check connection
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }


    public function close()
    {
        $this->conn->close();
    }
}
