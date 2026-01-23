<?php

$name = 'Simon Javier';
$age = 21;
$email = 'simonjavier812@gmail.com';
$school = 'Laguna State Polytechnic University';

$cars = ['Honda', 'Toyota', 'Ford'];

// turns string to array. you can specify the separator
$explodedName = explode(' ', $name);

$carObject = (object) $cars;
var_dump($carObject->{'2'});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Course</title>
</head>
<body>
    <h1>Employee Profile</h1>
    <ul>
        <li>Name: <?php echo $name; ?></li>
        <li>Age: <?php echo $age; ?></li>
        <li>Email: <?php echo $email; ?></li>
        <li>School: <?php echo $school; ?></li>
    </ul>

</body>
</html>
