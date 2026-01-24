<?php

require './helpers.php';
require __DIR__ . '/vendor/autoload.php';

$user = [
    'name' => 'Simon Javier',
    'age' => 210,
    'email' => 'simonjavier812@gmail.com',
    'school' => 'Laguna State Polytechnic University',
    'grade' => 60,
    'country' => 'PH',
    'cars' => ['Honda', 'Toyota', 'Ford'],
    'hobbies' => ['Gaming', 'Listening to Music', 'Coding'],
];

const MYCAR = 'Volvo';

// turns string to array. you can specify the separator
$explodedName = explode(' ', $user['name']);

$carObject = (object) $user['cars'];
/* var_dump($carObject->{'2'}); */

/* echo __DIR__; */

$workExperiences = [
    [
        'companyName' => 'Inventive Media',
        'position' => 'Web Developer',
        'tenure' => '2025-Present',
    ],
    [
        "companyName" => "Municipality of Cavinti",
        "position" => "Encoder",
        "tenure" => "2024-2025",
    ],
];

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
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
        <li>Name:
            <?= $user['name']; ?>
        </li>
        <li>Age:
            <?= $user['age']; ?>
        </li>
        <li>Email:
            <?= $user['email']; ?>
        </li>
        <li>School:
            <?= $user['school']; ?>
        </li>
        <li>Grade:
            <?= $user['grade']; ?>
        </li>
    </ul>

    <h3>
        <?= checkUserAge($user['age']) ?>
    </h3>

    <?php $gradeResult = checkUserGrade($user['grade']); ?>
    <h4 style="color: <?= $gradeResult[1] ?>;">
        <?= $gradeResult[0]; ?>
    </h4>

    <h4> You live in the
        <?= getUserCountry($user['country']) ?>.
    </h4>

    <h3>List of Cars</h3>
    <ul>
        <?php
        foreach ($user['cars'] as $car) {
            echo "<li>$car</li>";
        } ?>
    </ul>

    <h3>List of Hobbies</h3>
    <ul>
        <?php
        foreach ($user['hobbies'] as $hobby) {
            echo "<li>$hobby</li>";
        }
        ?>
    </ul>

    <h3>Can you count up to 10?</h3>
    <?php
    foreach (displayCount(10) as $count) {
        echo $count;
    }
    ?>

    <h3>Work Experience</h3>
    <?php displayWorkExperiences($workExperiences); ?>
    <h3>Half Pyramid</h3>
    <?php halfPyramid(10); ?>

</body>

</html>
