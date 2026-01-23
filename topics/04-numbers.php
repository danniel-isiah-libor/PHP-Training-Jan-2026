<?php
// === Numbers & Type Juggling ===

echo '<hr><h3>Math & Casting</h3>';

$x = '1'; // String '1'
$y = 1; // Integer 1

// Arithmetic Addition
// PHP automatically type-juggles the string '1' to integer 1 for addition.
var_dump($x + $y); // Result: int(2)
echo '<br />';

// String Concatenation
// The dot operator treats both operands as strings.
var_dump($x . $y); // Result: string("11")
echo '<br />';

// === Boolean Casting ===
/*
    Type Casting: Explicitly converting a variable to another type.
*/
$x = (int) '1'; // Cast string '1' to integer 1
var_dump($x);
echo '<br />';

echo "The sum of $x + $y is " . ($x + $y) . '.';
echo '<br />';

// Generates a random integer between min and max
echo 'Random number (10-100): ' . rand(10, 100);
echo '<br />';
?>
