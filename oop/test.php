<?php

require_once '../oop/User.php';

$class = new User();

$userData = $class->getUser();
// $profileData = $class->getProfile();
// $companyData = $class->getCompany();

$array = [
    'user' => $userData,
    // 'profile' => $profileData,
    // 'company' => $companyData
];

var_dump($array);
