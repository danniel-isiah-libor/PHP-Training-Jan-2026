<?php

use App\Controllers\Database;

require_once __DIR__ . "/controllers/oop/Database.php";

class TestConnection extends Database
{
    public function __construct()
    {
        parent::__construct();
    }
}

new TestConnection();
