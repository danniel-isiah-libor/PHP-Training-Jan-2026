<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    echo '<h1 style="color: red"> PROFILE </h1>';

    $name = "mike";
    $age = 30;
    $isAdmin = false;


    $firstname = "Mikee";
    $lastname = "Tangonan";

    echo "Welcome!";
    echo "<br>";
    echo "<br>";
    echo "$firstname $lastname";

    echo "<br>";
    //echo $age;
    echo "<br>";
    $coy = "Philippine Military Academy";
    echo "<br>";
    echo $coy;

    echo "<br>";


    /**$grade= 101;

if ($grade <=74){
    echo "Failed";
} elseif ($grade >=75 && $grade <=80) {
    echo "Pass";
} else if($grade >=81 && $grade <=90){
    echo "Good";
} elseif ($grade >=91 && $grade <=99){
    echo "Excellent!";
}elseif ($grade >=100){
    echo "Masyado ka na malakas para sa mundo ng mga Tao";
} */


    /**$match = match (country) {
    "AU" => "Austrilia",
    "US" => "United States",
    "PH" => "Philippines",
    default => "Unknown Co  untry",
};

echo $match;
     */

    // $grade=0;

    // while ($grade <=5){
    //     echo "your grade is: $grade <br>";
    //     $grade++;
    // }


    /**$num = 5;
    $res = "";

    for ($i = 0; $i <= $num; $i++) {
        for ($j = 1; $j <= $i; $j++) {
            echo "*";
        }
        echo "<br>";
    }**/


    echo "<br>";


    //function checkGrade($grade = 0)
    //  {

    //  if ($grade <= 74) {
    //      echo "Failed";
    // } elseif ($grade >= 75 && $grade <= 80) {
    //       echo "Pass";
    // } elseif ($grade >= 81 && $grade <= 90) {
    //echo "Good";
    //  } elseif ($grade >= 91 && $grade <= 99) {
    //      echo "Excellent!";
    //  } elseif ($grade >= 100) {
    //      echo "Masyado ka na malakas para sa mundo ng mga Tao";
    //   }
    // }


    // checkGrade(100);
    // echo "<br>";
    // checkGrade(0);
    // echo "<br>";
    // checkGrade();
    // echo "<br>";
    //checkGrade(90);

    echo "<br>";


    /**function getUser()
    {
        $name = "mike";
        $age = 30;
        $company = "PMA";

        $array = [
            'name' => $name,
            'age' => $age,
            'company' => $company
        ];
        return
    }

    $use = getUser();
    echo <div class="1user"></div>**/





    ?>
</body>


</html>