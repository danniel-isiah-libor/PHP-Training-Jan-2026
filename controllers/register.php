<?php

use App\Controllers\Register;

require_once "./oop/Database.php";
require_once "./oop/Register.php";

$class = new Register();

$class->save();
