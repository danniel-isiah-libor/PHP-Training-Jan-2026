<?php
// === Switch Implementation ===

echo '<hr><h3>Switch Statement</h3>';

$country = 'US';

// Traditional Switch Statement
switch ($country) {
    case 'AU':
        echo 'Country: Australia';
        break;
    case 'US':
        echo 'Country: United States';
        break;
    case 'PH':
        echo 'Country: Philippines';
        break;
    default:
        echo 'Country: Unknown';
        break;
}
echo '<br />';

// === Match Expression (PHP 8.0+) ===
// Match is similar to switch but shorter, returns a value, and doesn't require "break".

$match = match ($country) {
    'AU' => 'Australia',
    'US' => 'United States',
    'PH' => 'Philippines',
    default => 'Unknown Country',
};

echo "Match Result: $match";
echo '<br />';

// === Advanced Match Usage ===
// Using match(true) allows for conditional checks similar to if-elseif.

/*
Grading System:
- <75: FAILED
- 75-80: PASS
- 81-90: GOOD
- 91-100: EXCELLENT
*/

$grade = 99;

$match_grade = match (true) {
    $grade < 75 => 'FAILED',
    $grade <= 80 => 'PASS',
    $grade <= 90 => 'GOOD',
    $grade <= 100 => 'EXCELLENT',
    default => 'Check Number',
};

echo "Grade ($grade): $match_grade";
echo '<br />';
?>
