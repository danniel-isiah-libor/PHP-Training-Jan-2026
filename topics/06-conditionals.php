<?php
// === Control Structures ===

echo '<hr><h3>Conditionals</h3>';

$age = 17; // Re-assigning age for this example

if ($age >= 18) {
    echo 'You are an adult.';
} elseif ($age == 17) {
    echo 'You are almost an adult but still a minor.';
} else {
    echo 'You are a minor.';
}

echo '<br> Done..';

/*
- <75: FAILED
- 75-80: PASS
- 81-90: GOOD
- 91-100: EXCELLENT
*/
echo '<h4>Practice Now!</h4>';

$grade = 100;

// && (AND) while || (OR)
if ($grade < 75) {
    echo 'Failed';
} elseif ($grade <= 80) {
    echo 'Pass';
} elseif ($grade <= 90) {
    echo 'Good';
} elseif ($grade <= 100) {
    echo 'Excellent';
} else {
    echo 'ERROR';
}

?>
