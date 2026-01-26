<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../oop/Database.php';
require_once '../oop/Register.php';

use oop\Register;

try {
    $class = new Register(); // construct is done...
    $class->save();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    error_log("Registration error: " . $e->getMessage());
    die();
}
