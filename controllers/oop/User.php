<?php

namespace App\Controllers;

require_once "./controllers/oop/Profile.php";

class User extends Profile
{
    public function getUser()
    {
        $profile = $this->getUser();
        return [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'profile' => $profile
        ];
    }

    static public function getAuth()
    {
        return [
            'username' => 'johndoe',
            'roles' => ['admin', 'editor']
        ];
    }
}
