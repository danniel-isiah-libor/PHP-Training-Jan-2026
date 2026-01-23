<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo '<h1 style="color: red"> Hello, World! </h1>';

    // $name = "John Doe"; // string
    // $age = 30; // numeric - integer
    // $isAdmin = false; // boolean

    // $name = "Jane Doe";

    // $firstName = "Alice";
    // $lastName = "Smith";

    // // old
    // echo $firstName . ' ' . $lastName;

    // echo "<br>";

    // // new
    // echo "$firstName $lastName";

    // echo "<br>";

    // // array
    // $cars = ['honda', 'toyota', 'ford'];
    // // print_r($cars);
    // // var_dump($cars);
    // echo $cars[2];

    $name = "Danniel Libor";
    $age = 27;
    $company = "Inventive Media";

    echo "<ul>";
    echo "<li>Name: $name</li>";
    echo "<li>Age: $age</li>";
    echo "<li>Company: $company</li>";
    echo "</ul>";

    $value = null; // empty type and empty value
    $value = ''; // string type with empty value
    $value = []; // array type with empty value

    var_dump($value);

    // echo strpos("Hello world!", "world");
    // echo str_replace("world", "PHP", "Hello world!");

    $explodedName = explode(' ', $name);
    /**
     * ['Danniel', 'Libor']
     */

    var_dump($explodedName);

    $x = (int)"1";
    var_dump($x);

    $y = 1;

    // var_dump($x + $y);
    ?>
</body>

</html>