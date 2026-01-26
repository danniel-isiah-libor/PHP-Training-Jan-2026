<?php

require_once '../oop/Database.php';
require_once '../oop/Login.php';

use oop\Login;

$class = new Login(); // construct is done ... including validation and database connection...

$class->authenticate();

// require_once '../oop/User.php';
// require_once '../collections/User.php';

// use oop\User as JohnClass;
// use collections\User as JaneClass;

// $johnClass = new JohnClass; // oop 
// $janeClass = new JaneClass; // collections
