<?php

namespace oop;

require_once './oop/Database.php';
require_once './oop/Login.php';

$class = new Login();

$class->authenticate();
