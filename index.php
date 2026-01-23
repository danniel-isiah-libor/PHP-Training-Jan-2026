<?php

require './helpers.php';
require __DIR__.'/vendor/autoload.php';

$name = 'Simon Javier';
$age = 210;
$email = 'simonjavier812@gmail.com';
$school = 'Laguna State Polytechnic University';
$grade = 60;
$country = 'PH';

$cars = ['Honda', 'Toyota', 'Ford'];
$hobbies = ['Gaming', 'Listening to Music', 'Coding'];

const MYCAR = 'Volvo';

// turns string to array. you can specify the separator
$explodedName = explode(' ', $name);

$carObject = (object) $cars;
/* var_dump($carObject->{'2'}); */

/* echo __DIR__; */

$workExperiences = [
    'Inventive Media' => [
        'position' => 'Web Developer',
        'tenure' => '2025-Present',
    ],
    'Municipality of Cavinti' => [
        'position' => 'Encoder',
        'tenure' => '2024-2025',
    ],
];

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

var_dump($_ENV['DB_USERNAME']);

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
        <li>Grade: <?php echo $grade; ?></li>
    </ul>

    <h3>
        <?php
            if ($age <= 0) {
                echo "You are still inside your mama's womb (or dad's kwan)";
            } elseif ($age < 18) {
                echo 'You are a minor.';
            } elseif ($age < 60) {
                echo 'You are an adult so act like one.';
            } elseif ($age < 100) {
                echo 'You should have a senior citizen card.';
            } else {
                echo 'Were you there when the meteor annihilated the dinosaurs?';
            } ?>
    </h3>
    <h3 style="color:blue;">
        <?php
            switch ($grade) {
                case $grade < 75:
                    echo 'FAILED';
                    break;
                case $grade < 81:
                    echo 'PASSED';
                    break;
                case $grade < 91:
                    echo 'GOOD';
                    break;
                case $grade <= 100:
                    echo 'EXCELLENT';
                    break;
                default:
                    echo 'CHEATER';
                    break;
            }?>
    </h3>
    <h4> You live in the 
<?php
$match = match ($country) {
    'AU' => 'Australia',
    'PH' => 'Philippines',
    'EU' => 'Europe',
    'US' => 'United States',
    default => 'Unknown Country',
};
echo $match; ?>.
    </h4>

    <h3>List of Cars</h3>
    <ul>
        <?php
            foreach ($cars as $car) {
                echo "<li>$car</li>";
            } ?>
    </ul>

    <h3>List of Hobbies</h3>
    <ul>
        <?php
        for ($i = 0; $i < count($hobbies); $i++) {
            echo "<li>$hobbies[$i]</li>";
        } ?>
    </ul>

    <h3>Can you count up to 10?</h3>
    <?php
        $count = 1;

while ($count <= 10) {
    echo "$count ";
    $count++;
}?>

    <h3>Work Experience</h3>
    <?php
        foreach ($workExperiences as $companyName => $description) {
            echo "<h4><em>$companyName</em></h4>";
            echo '<ul>';
            echo "<li>Position: $description[position]</li>";
            echo "<li>Tenure: $description[tenure]</li>";
            echo '</ul>';
        } ?>
    <h3>Half Pyramid</h3>
    <?php halfPyramid(10); ?>

</body>
</html>
