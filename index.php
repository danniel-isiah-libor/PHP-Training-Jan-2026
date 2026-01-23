<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    echo "<h1 style='color: red'>Hello World<h1>";

    $name= "john doe";
    $age= 30;
    $isAdmin= False;

    $name= "Jane Doe";

    echo $name;
    
    echo "<br>";

    $FirstName= "Alice";
    $LastName= "Smith";
    //old concatenation
    //     echo $FirstName . ' ' . $LastName;
    echo "<br>";
    //new
    echo "$FirstName $LastName";

     echo "<br>";

    //array
    $cars = ['honda','toyota','ford'];
    //print_r($cars);
    //var-dump($cars); to know actual data type for debugging purpose only
    echo $cars[1];

    echo "<br>";

    $name1 = "Jeffrey Rojas";
    $age1 = 43;
    $Email= "froxro@gmail.com";
    $CompanyProfile= "PMA";
    echo "<ul>";
    echo "<li>Name: $name1</li>";
    echo "<li>Age: $age1</li>";
    echo "<li>Email: $Email</li>";
    echo "<li>Company Profile: $CompanyProfile</li>";
    echo "</ul>";
    
?>
</body>
</html>