<?php

require_once "./controllers/oop/Profile.php";

class User extends Profile
{
    function getUser()
    {
        $profile = $this->getProfile();
        return [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'profile' => $profile
        ];
    }
}
