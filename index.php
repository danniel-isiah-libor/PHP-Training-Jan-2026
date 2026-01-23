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

      // profile
      $name = "Christian Catuday";
      $email = "christiancatuday13@gmail.com";
      $age = 22;
      $company = "Inventive Media";

      echo "
  
      <div class='container'>
        <h1>Profile</h1>
        <p>Name: $name</p>
        <p>Age: $age</p>
        <p>Email: $email</p>
        <p>Company: $company</p>
      </div>

      ";

      echo "<br>";
      echo "<br>";
      echo "<br>";

      // experiment
      echo "<h1>Experimenting</h2>";

      $value = null; // empty type and empty value
      //  $value = ''; // string type with empty value
      //  $value = []; // array type with empty value
      var_dump($value);

      echo "<br>";

      // string practice

      //  echo strlen($name);
      //  string position
      //  echo strpos("Hello world", "world");
      //  string replace
      //  str_replace("Catuday", "Perez", $name);

      // this turns name into array
      $explodedName = explode(' ', $name);
      var_dump($explodedName);

      echo "<br>";

      // type casting - it converts string to integer
      $x = (int)"1";
      var_dump($x);

      $y = 1;

      echo "<br>";

      // var_dump($x + $y);

      ?>
    </div>
  </section>
</body>

</html>