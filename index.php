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

    // $name= "john doe";
    // $age= 30;
    // $isAdmin= False;

    // $name= "Jane Doe";

    // echo $name;
    
    // echo "<br>";

    // $FirstName= "Alice";
    // $LastName= "Smith";
    // //old concatenation
    // //     echo $FirstName . ' ' . $LastName;
    // echo "<br>";
    // //new
    // echo "$FirstName $LastName";

    //  echo "<br>";

    // //array
    // $cars = ['honda','toyota','ford'];
    // //print_r($cars);
    // //var-dump($cars); to know actual data type for debugging purpose only
    // echo $cars[1];

    // echo "<br>";

    // $name1 = "Jeffrey Rojas";
    // $age1 = 43;
    // $Email= "froxro@gmail.com";
    // $CompanyProfile= "PMA";
    // echo "<ul>";
    // echo "<li>Name: $name1</li>";
    // echo "<li>Age: $age1</li>";
    // echo "<li>Email: $Email</li>";
    // echo "<li>Company Profile: $CompanyProfile</li>";
    // echo "</ul>";
    
// $score = 200;

// echo "Student Score: " . $score . "<br>";
// echo "Grade: ";

// // Grading logic using if-elseif-else statements
// if ($score >= 91) {
//     echo "Excellent";
// } elseif ($score >= 81) {
//     echo "Good";
// } elseif ($score >= 76) {
//     echo "Pass";
// } elseif ($score >= 75) {
//     echo "Failed";
// } else {
//     echo "F";
// }

// $workExperiences = ["Driver at Uber", "Sales Associate at Retail Store", "Intern at Tech Company"];

// $rows = 5;

// for ($i = 1; $i <= $rows; $i++) {
   
//     for ($j = 1; $j <= $i; $j++) {
//         echo "*";
//     }

//     echo "<br>";
// }


    /**
     * company name
     * position
     * tenure
     */
    // $workExperiences = [
    //     (object)[
    //         'company' => 'Inventive Media',
    //         'position' => 'Web Developer',
    //         'tenure' => '2 years'
    //     ],
    //     (object)[
    //         'company' => 'Tech Solutions',
    //         'position' => 'Software Engineer',
    //         'tenure' => '3 years'
    //     ]
    // ];

    // echo "<ul>";

    // foreach ($workExperiences as $workExperience) {
    //     echo "<li>";
    //     echo "Company: " . $workExperience['company'] . "<br>";
    //     echo "Position: " . $workExperience['position'] . "<br>";
    //     // echo "Tenure: " . $workExperience['tenure'] . "<br>";
    //     // echo "</li>";

    //     echo "<li>";
    //     echo "Company: " . $workExperience->company . "<br>";
    //     echo "Position: " . $workExperience->position . "<br>";
    //     echo "Tenure: " . $workExperience->tenure . "<br>";
    //     echo "</li>";
    // }

    // echo "</ul>";

    function getUser()
    {
        $name = "Danniel Libor";
        $age = "25";
        $company = "Inventive Media";

        $array = [
            'name' => $name,
            'age' => $age,
            'company' => $company
        ];
        return $array;
    }

    echo "<ul>";
    echo "<li>Name: " . getUser()['name'] . "</li>";
    echo "<li>Age: " . getUser()['age'] . "</li>";
    echo "<li>Company: " . getUser()['company'] . "</li>";
    echo "</ul>";



    ?>
</body>

</html>