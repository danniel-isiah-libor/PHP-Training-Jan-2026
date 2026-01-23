<?php
// === Loops ===

echo '<hr><h3>Loops</h3>';

// 1. For Loop
echo '<h4>For Loop</h4>';
for ($i = 0; $i < 5; $i++) {
    echo "Iteration: $i <br />";
}

// 2. Foreach Loop (Indexed Array)
echo '<h4>Foreach Loop (Indexed Array)</h4>';
$cars = ['Honda', 'Toyota', 'Ford'];
foreach ($cars as $car) {
    echo "Car: $car <br />";
}

// 3. Foreach Loop (Associative Array)
echo '<h4>Foreach Loop (Associative Array)</h4>';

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

echo '<ul>';
foreach ($workExperiences as $experience) {
    echo '<li>';
    echo '<strong>Company:</strong> ' . $experience['company'] . ' | ';
    echo '<strong>Position:</strong> ' . $experience['position'] . ' | ';
    echo '<strong>Tenure:</strong> ' . $experience['tenure'];
    echo '</li>';
}
echo '</ul>';

// 4. Nested Loops (Half Pyramid)
echo '<h4>Nested Loop (Half Pyramid)</h4>';

/*
Display:
*
**
***
****
*****
*/

for ($row = 1; $row <= 5; $row++) {
    // Outer loop for rows
    for ($col = 1; $col <= $row; $col++) {
        // Inner loop for columns (stars)
        echo '* ';
    }
    echo '<br />';
}
?>
