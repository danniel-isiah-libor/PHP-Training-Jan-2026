<?php
// === String Manipulation ===

// Ensure variables exist if run in isolation (optional safety fallback)
if (!isset($age)) {
    $age = 21;
}
if (!isset($name)) {
    $name = 'Lathrell Pagsuguiron';
}

echo '<hr><h3>String Functions</h3>';

// Get string length
echo "Length of age ($age): " . strlen($age);
echo '<br />';

// Find position of the first occurrence of a substring
echo "Position of 'Lath' in 'Hi, I am Lath!': " . strpos('Hi, I am Lath!', 'Lath');
echo '<br />';

// Replace text within a string
$new_name = str_replace('Pagsuguiron', 'Tamboong', $name);
echo "Replaced Name: $new_name";
echo '<br />';

// Split a string by a delimiter into an array
$explodedName = explode(' ', $name);
echo 'Exploded Name (Array): ';
var_dump($explodedName);
echo '<br />';
?>
