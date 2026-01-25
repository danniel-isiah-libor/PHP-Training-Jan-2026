<?php

require "./Profile.php";

namespace OOP;

use OOP\Profile;

class User extends Profile
{
    function getUser()
    {
        return [
            'name' => 'John Doe',
            'email' => 'john.doe@gmail.com',
        ];
    }
}
