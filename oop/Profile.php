<?php

namespace oop;

require_once '../Company.php';

use oop\Company;

class Profile extends Company
{
    public function getProfile()
    {
        return [
            'address' => '123 Main St',
            'phone' => '555-1234'
        ];
    }
}
