<?php

use App\Controllers\Login;

require_once "./oop/Login.php";

$class = new Login();

$class->authenticate();
