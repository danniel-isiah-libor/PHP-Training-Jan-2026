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

    // // $name = "John Doe"; // string
    // // $age = 30; // numeric - integer
    // // $isAdmin = false; // boolean

    // // $name = "Jane Doe";

    // // $firstName = "Alice";
    // // $lastName = "Smith";

    // // // old
    // // echo $firstName . ' ' . $lastName;

    // // echo "<br>";

    // // // new
    // // echo "$firstName $lastName";

    // // echo "<br>";

    // // // array
    // // $cars = ['honda', 'toyota', 'ford'];
    // // // print_r($cars);
    // // // var_dump($cars);
    // // echo $cars[2];

    function getUser()
    {
        $name = "Danniel Libor";
        $age = 27;
        $company = "Inventive Media";

        $array = [
            'name' => $name,
            'age' => $age,
            'company' => $company
        ]; // associative array

        return $array;
    }

    $user = getUser(); // associative array

    echo "<ul>";
    echo "<li>Name: " . $user['name'] . "</li>";
    echo "<li>Age: " . $user['age'] . "</li>";
    echo "<li>Company: " . $user['company'] . "</li>";
    echo "</ul>";

    // $value = null; // empty type and empty value
    // $value = ''; // string type with empty value
    // $value = []; // array type with empty value

    // var_dump($value);

    // // echo strpos("Hello world!", "world");
    // // echo str_replace("world", "PHP", "Hello world!");

    // $explodedName = explode(' ', $name);
    // /**
    //  * ['Danniel', 'Libor']
    //  */

    // var_dump($explodedName);

    // $x = (int)"1";
    // var_dump($x);

    // $y = 1;

    // var_dump($x + $y);

    // var_dump(rand());

    // define('DOMAIN_NAME', 'inventivemedia.cz');

    // const DOMAIN_NAME = 'inventivemedia.cz';

    // var_dump(__LINE__);

    // var_dump("1.5" !== 1.5);

    // $age = 18;

    // if ($age >= 18) {
    //     echo "You are an adult.";
    // } else if ($age == 17) {
    //     echo "You are almost an adult.";
    // } else {
    //     echo "You are a minor.";
    // }

    // echo "<br> DONE...";

    /**
     * below 75 = failed
     * 75-80 = pass
     * 81-90 = good
     * 91-100 = excellent
     */

    // $grade = 100;

    // function checkGrade($grade = 0)
    // {
    //     if ($grade < 75) {
    //         echo "Failed";
    //     } else if ($grade >= 75 && $grade <= 80) {
    //         echo "Pass";
    //     } else if ($grade >= 81 && $grade <= 90) {
    //         echo "Good";
    //     } else {
    //         echo "Excellent";
    //     }
    // }

    // checkGrade(100);

    // echo "<br>";

    // checkGrade(0);

    // echo "<br>";

    // checkGrade();

    // echo "<br>";

    // checkGrade(90);

    // $country = "AU";

    // switch ($country) {
    //     case "AU":
    //         echo "Australia";
    //         break;
    //     case "US":
    //         echo "United States";
    //         break;
    //     case "PH":
    //         echo "Philippines";
    //         break;
    //     default:
    //         echo "Unknown Country";
    //         break;
    // }

    // $match = match ($country) {
    //     "AU" => "Australia",
    //     "US" => "United States",
    //     "PH" => "Philippines",
    //     default => "Unknown Country",
    // };

    // echo $match;

    // $grade = 0;

    // while ($grade < 5) {
    //     echo "Your grade is: $grade <br>";
    //     $grade++;
    // }

    // do {
    //     echo "Your grade is: $grade <br>";
    //     $grade++;
    // } while ($grade < 5);

    // for ($grade = 0; $grade < 5; $grade++) {
    //     echo "Your grade is: $grade <br>";
    // }

    // $posts = [
    //     'one' => [
    //         'title' => 'Post 1',
    //         'body' => 'This is the body of post 1'
    //     ],
    //     'two' => [
    //         'title' => 'Post 2',
    //         'body' => 'This is the body of post 2'
    //     ],
    // ];

    // foreach ($posts as $post) {
    //     echo "Post Title: " . $post['title'] . "<br>";
    //     echo "Post Body: " . $post['body'] . "<br><br>";
    // }

    // echo  "<br> Finished loop.";

    /**
     * company name
     * position
     * tenure
     */
    $workExperiences = [
        (object)[
            'company' => 'Inventive Media',
            'position' => 'Web Developer',
            'tenure' => '2 years'
        ],
        (object)[
            'company' => 'Tech Solutions',
            'position' => 'Software Engineer',
            'tenure' => '3 years'
        ]
    ];

    displayWorkExperiences($workExperiences);

    function displayWorkExperiences($workExperiences)
    {
        echo "<ul>";

        foreach ($workExperiences as $workExperience) {
            // echo "<li>";
            // echo "Company: " . $workExperience['company'] . "<br>";
            // echo "Position: " . $workExperience['position'] . "<br>";
            // echo "Tenure: " . $workExperience['tenure'] . "<br>";
            // echo "</li>";

            echo "<li>";
            echo "Company: " . $workExperience->company . "<br>";
            echo "Position: " . $workExperience->position . "<br>";
            echo "Tenure: " . $workExperience->tenure . "<br>";
            echo "</li>";
        }

        echo "</ul>";
    }

    /**
     * *
     * **
     * ***
     * ****
     * *****
     */

    halfPyramid(5);

    function halfPyramid($rows)
    {
        $result = "";

        for ($x = 0; $x < $rows; $x++) {
            $result .= "*";

            echo $result . "<br>";
        }
    }

    require __DIR__ . '/vendor/autoload.php';
    // $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    var_dump($_ENV['DB_USERNAME']);

    echo "<br>";

    $x = 0;

    function compute()
    {
        global $x; // 3

        static $y = 1; // 3

        $x = $x + $y; // 6

        $y = $y + 1; // 4

        echo $x . "<br>";
    }

    compute(); // 1
    compute(); // 3
    compute(); // 6
    ?> -->
</body>

</html>