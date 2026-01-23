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
$lastname = "Tangonan" ;


echo "$firstname $lastname";

echo "<br>";
echo $age;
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
    default => "Unknown Country",
};

echo $match;
*/

// $grade=0;

// while ($grade <=5){
//     echo "your grade is: $grade <br>";
//     $grade++;
// }


 $num=5;
 $res = "";

 for ($i = 0; $i <= $num; $i++){
    for ($j= 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
 }

 
 echo "<br>";
 


?>
</body>


</html>