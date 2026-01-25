<?php

namespace App\Controllers;

require_once "./controllers/oop/Database.php";
require_once "./controllers/oop/UserInterface.php";

class Profile extends Database implements UserInterface
{
    public function getUser()
    {
        return [
            'address' => '123 Main St.',
            'phone' => '555-1234'
        ];
    }
}
