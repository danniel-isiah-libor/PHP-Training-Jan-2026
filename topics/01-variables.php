<?php
// === Variables & Data Types ===

echo '<h1 style="color: red">Employee Profile</h1>';

// Variable Declarations
$name = 'Lathrell Pagsuguiron'; // String
$age = 21; // Integer
$school = 'Technological Institute of the Philippines';
$company = 'Inventive Media';
$isAdmin = false; // Boolean

$firstName = 'Lathrell';
$lastName = 'Pagsuguiron';

// === Concatenation ===

/* 
    The concatenation operator in PHP is '.' (dot), not '+'. 
    This is considered the explicit concatenation method.
*/
echo $firstName . ' ' . $lastName;
echo '<br />'; // HTML line break

/* 
    Variable Interpolation (The "New" or simpler way).
    Variables inside double quotes ("") are parsed and replaced with their values.
    Single quotes ('') do NOT parse variables.
*/
echo "My name is $name";
echo '<br />';
echo "I am $age years old.";
echo '<br />';
echo "I study at $school.";
echo '<br />';

// === Templating Example ===
// Using double quotes is useful for generating HTML blocks with variables.
echo "
<h1>Company Profile</h1>
<ul>
    <li>My name is $name</li>
    <li>I am $age years old.</li>
    <li>I am a student at $school</li>
    <li>I am an intern at $company</li>
</ul>
";

// === Empty / Null Types ===
$value = null; // null type
$value = ''; // empty string
$value = []; // empty array
?>
