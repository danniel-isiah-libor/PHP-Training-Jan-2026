<?php

namespace oop;

use oop\Database;

class Company extends Database
{
  public function getCompany()
  {
    return [
      'company_name' => 'Acme Corp',
      'industry' => 'Technology',
    ];
  }
}
