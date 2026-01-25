<?php

require_once "./User.php";

$class = new User();

$data = $class->getProfile();

var_dump($data);
