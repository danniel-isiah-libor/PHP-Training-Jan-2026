<?php

require_once './Profile.php';

class User extends Profile
{

  function getUser()
  {
    return [
      'username' => 'Christian',
      'email' => 'christian@gmail.com'
    ];
  }
}
