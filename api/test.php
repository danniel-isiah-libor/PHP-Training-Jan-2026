<?php

$email = $_GET['email'];

echo json_encode([
    'status' => 'success',
    'body' => "Your Email is: " . $email
]);
