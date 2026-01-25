<?php

require_once './Company.php';

class Profile extends Company
{
    protected function getProfile()
    {
        return [
            'address' => '123 Main St',
            'phone' => '555-1234'
        ];
    }
}
