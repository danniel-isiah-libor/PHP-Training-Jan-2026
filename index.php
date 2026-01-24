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
            // var_dump(__DIR__);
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
            // $match = match ($country) {
            //     "AU"    => "Australia",
            //     "US"    => "United States",
            //     "PH"    => "Philippines",
            //     default => "Unknown Country",
            // };

            // echo $match;

            // while loop
            // $grade = 0;

            // while ($grade < 5) {
            //     echo "Your grade is: $grade <br>";
            //     $grade++;
            // }

            // do-while loop
            // do {
            //     echo "Your grade is: $grade <br>";
            //     $grade++;
            // } while ($grade < 5);

            // for loop
            // for ($grade = 0; $grade < 5; $grade++) {
            //     echo "Your grade is: $grade <br>";
            // }

            // foreach loop
            // $cars = ['honda', 'toyota', 'ford'];

            // foreach ($cars as $car) {
            //     echo "Car: $car <br>";
            // }

            // echo "Finish loop";

            // associative array
            // $posts = [
            //     1 => [
            //         'title' => 'Post 1',
            //         'body'  => 'This is the body of post 1',
            //     ],
            //     2 => [
            //         'title' => 'Post 2',
            //         'body'  => 'This is the body of post 2',
            //     ],

            // ];

            // foreach ($posts as $post) {
            //     echo "Post Title: " . $post['title'] . "<br>";
            //     echo "Post body: " . $post['body'] . "<br>";
            // }

            // associative array / multi-dimensional array activity
            // $workExperiences = [
            //     1 => [
            //         'name'         => "Christian Catuday",
            //         'email'        => "christiancatuady13@gmail.com",
            //         'age'          => 22,
            //         'company_name' => "Inventive Media",
            //         'position'     => "Web Developer",
            //         'tenure'       => "3 years",
            //     ],

            // ];

            // echo "<h1>Profile</h1>";
            // echo "<br>";
            // foreach ($workExperiences as $item) {
            //     echo "Name: " . $item['name'] . "<br>";
            //     echo "Email: " . $item['email'] . "<br>";
            //     echo "Age: " . $item['age'] . "<br>";
            //     echo "Company Name: " . $item['company_name'] . "<br>";
            //     echo "Position: " . $item['position'] . "<br>";
            //     echo "Tenure: " . $item['tenure'] . "<br>";
            // }

            // nested loop activity half pyramid
            // echo "<h1>Nested Loop Practice </h1> <br>";
            // $num = 5;
            // for ($i = 0; $i < $num; $i++) {
            //     echo "<br>";
            //     for ($j = 0; $j <= $i; $j++) {
            //         echo "*";
            //     }
            // }

            // function of half pyramid
            // function halfPyramid($rows)
            // {
            //     for ($i = 0; $i < $rows; $i++) {
            //         echo "<br>";
            //         for ($j = 0; $j <= $i; $j++) {
            //             echo "*";
            //         }
            //     }

            // }

            // halfPyramid(10);

            // object arrays
            // echo "<h1>Object Array Practice </h1> <br>";

            // $workExperiences = [
            //     1 => (object) [
            //         'name'         => "Christian Catuday",
            //         'email'        => "christiancatuady13@gmail.com",
            //         'age'          => 22,
            //         'company_name' => "Inventive Media",
            //         'position'     => "Web Developer",
            //         'tenure'       => "3 years",
            //     ],

            // ];

            // foreach ($workExperiences as $item) {
            //     echo "Name: " . $item->name . "<br>";
            //     echo "Email: " . $item->email . "<br>";
            // }

            $workExperiences = [
                1 => (object) [
                    'name'         => "Christian Catuday",
                    'email'        => "christiancatuady13@gmail.com",
                    'age'          => 22,
                    'company_name' => "Inventive Media",
                    'position'     => "Web Developer",
                    'tenure'       => "3 years",
                ],

            ];

            // function practice - makes the code reusable
            function displayWorkExperiences($workExperiences)
            {
                echo "<h1>Object Array Practice </h1> <br>";

                foreach ($workExperiences as $item) {
                    echo "Name: " . $item->name . "<br>";
                    echo "Email: " . $item->email . "<br>";
                }
            }

            // function with default values
            function setHeight($minHeight = 50)
            {
                echo "The height is: $minHeight <br>";
            }

            function showGrade($grade = 75)
            {
                echo "Your grade: $grade";

                echo "<br>";

                if ($grade >= 75 && $grade <= 80) {
                    echo "Result: pass <br>";
                } elseif ($grade > 80 && $grade <= 90) {
                    echo "Result: good <br>";
                } elseif ($grade > 90 && $grade <= 100) {
                    echo "Result: excellent <br>";
                } else {
                    echo "Result: failed <br>";
                }
            }

            // showGrade(80);
            // showGrade();
            // showGrade(65);

            // displayWorkExperiences($workExperiences);
            // echo "<br>";
            // setHeight(70);

            function getUser()
            {
                $name    = 'Christian';
                $age     = 27;
                $company = "Inventive Media";

                $array = [
                    'name'    => $name,
                    'age'     => $age,
                    'company' => $company,
                ];

                return $array;
            }

            // implode - array to string
            echo implode(",", getUser());
            echo "<br>";
            echo "Name: " . getUser()['name'] . "<br>";

            ?>
        </div>
    </section>
</body>

</html>