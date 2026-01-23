<?php
// === Arrays ===

// Array declaration using short array syntax []
$cars = ['Honda', 'Toyota', 'Ford'];

// Debugging Arrays
// print_r() displays human-readable information about a variable
print_r($cars);

// var_dump() displays structured information (type and value)
var_dump($cars);
echo '<br />';

// Accessing Array Elements
// Arrays are 0-indexed. Accessing the second element (index 1).
echo $cars[1];
echo '<br />';
?>
