<?php

require "./Profile.php";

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
