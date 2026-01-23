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
?>
