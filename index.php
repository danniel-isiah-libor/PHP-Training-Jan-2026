<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Training</title>
</head>
<body>

<?php
// echo '<script>alert("Hello, World!");</script>';
echo '<h1 style="color: red">Employee Profile</h1>';

$name = 'Lathrell Pagsuguiron'; // string
$age = 21; // integer
$school = 'Technological Institute of the Philippines';
$company = 'Inventive Media';
$isAdmin = false; // boolean

$firstName = 'Lathrell';
$lastName = 'Pagsuguiron';
/* 
The concatenation for PHP is '.' not '+'. This is the OLD way.
*/
echo $firstName . ' ' . $lastName;
echo '<br />'; // Break line if you want to use new line. It adopts the HTML tags convention.
//

/* 
The NEW way.
*/
echo "My name is $name";
echo '<br />';
echo "I am $age years old.";
echo '<br />';
echo "I study at $school.";
echo '<br />';

/* This is an array named `cars` */
$cars = ['Honda', 'Toyota', 'Ford'];

/* 
This is for debugging purposes.
*/
print_r($cars);
var_dump($cars);
echo '<br />';

// This will not cause an error because your just displaying the item inside the `cars` array.
echo $cars[1];

// Use double quotes if you want to concatenate a variable.
echo "
<h1>Company Profile</h1>
<ul>
    <li>My name is $name</li>
    <li>I am $age years old.</li>
    <li>I am a student at $school</li>
    <li>I am an intern at $company</li>
</ul>
";

$value = null; // empty type and empty value
$value = ''; // string type with empty value
$value = []; // array type with empty value

echo '<br />';

echo strlen($age);
echo '<br />';

echo strpos('Hi, I am Lath!', 'Lath');
echo '<br />';

$new_name = str_replace('Pagsuguiron', 'Tamboong', $name);
echo $new_name;
echo '<br />';

$explodedName = explode(' ', $name); // We need to use space in order to separate each of the item to make it an array
var_dump($explodedName);

$x = '1';
$y = 1;
echo '<br />';

var_dump($x + $y); // Adds $x and $y as numbers (Addition)
echo '<br />';

var_dump($x . $y); // Joins $x and $y together as a text string (Concatenation)
echo '<br />';

/*
CASTING
*/

$x = (int) '1';
var_dump($x);
echo '<br />';

echo "The sum of $x + $y is 2.";
echo '<br />';
echo rand(10, 100);
echo '<br />';

define('DOMAIN_NAME', 'example.com');
const SITE_NAME = 'learnphp.com'; // This is the same as using the define function for making constant variables.

var_dump(DOMAIN_NAME); // If it is a constant, no need for $ symbol.
echo '<br />';

var_dump(__LINE__);

?>


</body>
</html>
