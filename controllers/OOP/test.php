<?php

require "./User.php";

namespace OOP;

use OOP\User;

$user1 = new User;

var_dump($user1->getProfile());
echo '<br>';
var_dump($user1->getUser());
