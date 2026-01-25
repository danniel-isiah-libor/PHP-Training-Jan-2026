<?php

// require_once '../oop/User.php';

// $class = new User();

// $userData = $class->getUser();
// // $profileData = $class->getProfile();
// // $companyData = $class->getCompany();

// $array = [
//     'user' => $userData,
//     // 'profile' => $profileData,
//     // 'company' => $companyData
// ];

// var_dump($array);

// echo "<br>";

// $auth = User::getAuth();
// $role = User::USER_ROLE;

// var_dump($auth);

// echo "<br>";

// var_dump($role);

require_once '../oop/User.php';

use oop\User;

$class = new User();

$data = $class->getProfile();

var_dump($data);
