<?php

namespace oop;

require_once './Profile.php';
require_once './UserInterface.php';

use oop\Profile;
use oop\UserInterface;

class User extends Profile implements UserInterface
{

  /**
   *@param
   *
   */
  function getUser()
  {
    return [
      'username' => 'Christian',
      'email' => 'christian@gmail.com'
    ];
  }

  function getProfile()
  {
    return [
      'address' => '456 Main St',
      'phone' => '555-1234'
    ];
  }

  static function getAuth()
  {
    //
  }
}
