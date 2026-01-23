<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./style.css">
</head>

<body>

  <section class="php-practice">
    <div class="container">
      <?php

          // // profile
          // $name = "Christian Catuday";
          // $email = "christiancatuday13@gmail.com";
          // $age = 22;
          // $company = "Inventive Media";

          // echo "

          // <div class='container'>
          //   <h1>Profile</h1>
          //   <p>Name: $name</p>
          //   <p>Age: $age</p>
          //   <p>Email: $email</p>
          //   <p>Company: $company</p>
          // </div>

          // ";

          // echo "<br>";
          // echo "<br>";
          // echo "<br>";

          // // experiment
          // echo "<h1>Experimenting</h2>";

          // $value = null; // empty type and empty value
          // //  $value = ''; // string type with empty value
          // //  $value = []; // array type with empty value
          // var_dump($value);

          // echo "<br>";

          // // string practice

          // //  echo strlen($name);
          // //  string position
          // //  echo strpos("Hello world", "world");
          // //  string replace
          // //  str_replace("Catuday", "Perez", $name);

          // // this turns name into array
          // $explodedName = explode(' ', $name);
          // var_dump($explodedName);

          // echo "<br>";

          // // type casting - it converts string to integer
          // $x = (int)"1";
          // var_dump($x);

          // $y = 1;

          // echo "<br>";

          // ====================================

          // var_dump($x + $y);

          // constant value

          // define('DOMAIN_VALUE', 'inventivemedia.com');
          // const DOMAIN_VALUE = "inventivemedia.com";
          // // var_dump(__DIR__);
          // var_dump(__LINE__);

          // var_dump("1" == 1);

          //comparison
          // $age = 27;
          // var_dump($age < 30 or $age > 30);

          // conditional statements
          // $age = 17;
          // if ($age >= 18) {
          //   echo "You are an adult";
          // } else {
          //   if ($age == 17) {
          //     echo "You are almost an adult";
          //   } else {
          //     echo "You are a minor";
          //   }
          // }

          // conditional statement practice
          // echo "<h1>Conditional Statement Practice</h1>";

          // echo "<br>";

          // $grade = 81;

          // echo "Your grade: $grade";

          // echo "<br>";

          // if ($grade >= 75 && $grade <= 80) {
          //   echo "Result: pass";
          // } elseif ($grade > 80 && $grade <= 90) {
          //   echo "Result: good";
          // } elseif ($grade > 90 && $grade <= 100) {
          //   echo "Result: excellent";
          // } else {
          //   echo "Result: failed";
          // }

          // switch statement
          $country = "AU";

          // switch($country) {
          //   case "AU":
          //     echo "Australia";
          //     break;
          //   case "PH":
          //     echo "Philippines";
          //     break;
          //   default:
          //     echo "Unknown country";
          //     break;
          // }

          // match statement - new in PHP 8
          $match = match ($country) {
              "AU"    => "Australia",
              "US"    => "United States",
              "PH"    => "Philippines",
              default => "Unknown Country",
          };

          echo $match;
      ?>
    </div>
  </section>
</body>

</html>