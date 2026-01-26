<?php

namespace oop;

require_once __DIR__ . '/Database.php';

use oop\Database;

class Company extends Database
{
    protected function getCompany()
    {
        return [
            'company_name' => 'Acme Corp',
            'industry' => 'Technology'
        ];
    }
}
