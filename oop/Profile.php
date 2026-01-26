<?php

namespace oop;

require_once __DIR__ . '/Company.php';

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
