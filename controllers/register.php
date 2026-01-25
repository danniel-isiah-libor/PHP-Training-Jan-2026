<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use App\Controllers\Register;

require_once "./oop/Database.php";
require_once "./oop/Register.php";

$class = new Register();

$class->save();
