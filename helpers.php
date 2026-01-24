<?php

function halfPyramid(int $rows): void
{
    $result = '';
    for ($i = 1; $i <= $rows; $i++) {
        echo $result .= '*';
        echo '<br>';
    }
}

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
