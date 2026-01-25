<?php

namespace oop;

use Error;
use mysqli;

class Database
{
  public $sql;
  public function __construct()
  {
    $servername = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "blog";

    $this->sql = new mysqli($servername, $userName, $password, $dbName);

    if ($this->sql->connect_error) {
      die("Connected failed" . $this->sql->connect_error);
    }
  }

  public function __destruct()
  {
    $this->sql->close();
  }
}

$class = new Database();
