<?php
// === Functions ===

echo '<hr><h3>Functions</h3>';

/**
 * Generates a half pyramid pattern of stars.
 *
 * @param int $rows The number of rows for the pyramid.
 * @return void
 */
function halfPyramid(int $rows): void
{
    echo "<strong>Generating a pyramid with $rows rows:</strong><br>";

    for ($i = 1; $i <= $rows; $i++) {
        for ($cols = 1; $cols <= $i; $cols++) {
            echo '* ';
        }
        echo '<br />';
    }
}

// Call the function
halfPyramid(7);

echo '<br />';

// === Function with Return Value ===

/**
 * Calculates the sum of two numbers.
 *
 * @param float $a First number
 * @param float $b Second number
 * @return float Check sum
 */
function add(float $a, float $b): float
{
    return $a + $b;
}

$sum = add(10.5, 5.5);
echo "Sum of 10.5 and 5.5 is: $sum";

echo '<h4>Function Implementation</h4>';

// Complex Array Example: Work Experiences

$workExperiences = [
    [
        'company' => "Lath's Auto Electrical Shop",
        'position' => 'Web Developer',
        'tenure' => '2 years',
    ],
    [
        'company' => 'Inventive Media',
        'position' => 'Intern',
        'tenure' => '1 month',
    ],
];
function displayWorkExperiences($workExperiences)
{
    echo '<ul>';
    foreach ($workExperiences as $experience) {
        echo '<li>';
        echo '<strong>Company:</strong> ' . $experience['company'] . ' | ';
        echo '<strong>Position:</strong> ' . $experience['position'] . ' | ';
        echo '<strong>Tenure:</strong> ' . $experience['tenure'];
        echo '</li>';
    }
    echo '</ul>';
}

displayWorkExperiences($workExperiences);

echo '<hr />';

/*
- <75: FAILED
- 75-80: PASS
- 81-90: GOOD
- 91-100: EXCELLENT
*/

function displayGrade(int $grade)
{
    if ($grade < 75) {
        return 'Failed';
    } elseif ($grade < 81) {
        return 'Pass';
    } elseif ($grade < 91) {
        return 'Good';
    } else {
        return 'Excellent';
    }
}

$myGrade = 67;
displayGrade($myGrade);

function getUser($name, $age, $school, $company)
{
    (string)$name;
    (int)$age;
    (string)$school;
    (string)$company;

    (array)$array = [
        'name' => $name,
        'age' => $age,
        'school' => $school,
        'company' => $company,
    ];

    return $array;
}

$user = getUser('Jiro', 22, 'FEU', 'TIP');

echo "<h1>Who's " . $user['name'] . " ?";
