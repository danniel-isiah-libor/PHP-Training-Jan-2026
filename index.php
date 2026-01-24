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

function displayWorkExperiences(array $workExperiences): void
{
    foreach ($workExperiences as $work) {
        echo "<h4><em>$work[companyName]</em></h4>";
        echo '<ul>';
        echo "<li>Position: $work[position]</li>";
        echo "<li>Tenure: $work[tenure]</li>";
        echo '</ul>';
    }
}

function getUserCountry(string $country): string
{
    $match = match ($country) {
        'AU' => 'Australia',
        'PH' => 'Philippines',
        'EU' => 'Europe',
        'US' => 'United States',
        default => 'Unknown Country',
    };

    return $match;
}

function checkUserAge(int $age): string
{
    if ($age <= 0) {
        return "You are still inside your mama's womb (or dad's kwan)";
    } elseif ($age < 18) {
        return 'You are a minor.';
    } elseif ($age < 60) {
        return 'You are an adult so act like one.';
    } elseif ($age < 100) {
        return 'You should have a senior citizen card.';
    } else {
        return 'Were you there when the meteor annihilated the dinosaurs?';
    }
}

function checkUserGrade(int $grade): array
{
    switch ($grade) {
        case $grade < 75:
            return ['FAILED', 'red'];
        case $grade < 81:
            return ['PASSED', 'yellow'];
            break;
        case $grade < 91:
            return ['GOOD', 'green'];
            break;
        case $grade <= 100:
            return ['EXCELLENT', 'blue'];
            break;
        default:
            return ['CHEATER', 'red'];
            break;
    }
}

function displayCount(int $count): array
{
    $result = [];
    for ($i = 1; $i <= $count; $i++) {
        array_push($result, $i);
    }
    return $result;
}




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
            <?php echo $user['name']; ?>
        </li>
        <li>Age:
            <?php echo $user['age']; ?>
        </li>
        <li>Email:
            <?php echo $user['email']; ?>
        </li>
        <li>School:
            <?php echo $user['school']; ?>
        </li>
        <li>Grade:
            <?php echo $user['grade']; ?>
        </li>
    </ul>

    <h3>
        <?php echo checkUserAge($user['age']) ?>
    </h3>

    <?php $gradeResult = checkUserGrade($user['grade']); ?>
    <h4 style="color: <?php echo $gradeResult[1] ?>;">
        <?php echo $gradeResult[0]; ?>
    </h4>

    <h4> You live in the
        <?php echo getUserCountry($user['country']) ?>.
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
