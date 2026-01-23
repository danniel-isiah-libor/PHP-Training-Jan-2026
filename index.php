<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <h2>HELLO MUNDO!</h2>
 
    <?php
        /*
            This is a comment
        */

        echo '<h1>Hello World</h1>';

        $name = "Micah Tangonan";
        $age = 999;
        $isOld = true;
        $name = "Jake Villamore";
        echo "<br>$name</br>";

        $firstname = "Micah";
        $lastname = "Tangonan";

        echo $firstname . ' ' . $lastname;

        echo "<br>";

        echo "$firstname $lastname";

        echo "<br>";
        //arrays

        $phones = ['ROG', 'Razer', 'Alienware'];
        var_dump($phones);

        echo "<br>";

        echo $phones[0];
    
        echo "<br>";

        $myFName = "Argel";
        $myMName = "Jann";
        $myLName = "Abalos";
        $myAge = "92";
        $myOrg = "Philippine Military Academy";

        echo "<ul><li>Name: $myFName $myMName $myLName</li>
              <li>Age: $myAge</li> 
              <li>Organization: $myOrg</li></ul><br >";

    $grade = 1000000;          

    if ($grade >= 91 && $grade <= 100){
        echo 'EXCELLENT!';
    } else if ($grade >= 81 && $grade <= 90) {
        echo 'GOOD!';
    } else if ($grade >= 75 && $grade <=80) {
        echo 'PASSED!';
    } else if ($grade > 101){
        echo 'You have entered a Wrong Number';
    } else {
        echo 'FAILED!';
    }

    // $workExperience = ['PHILIPPINE MILITARY ACADEMY', 'CLERK I', '2 Years'];

    // echo '<br>';

    // foreach ($workExperience as $myExperience) {
    //     echo "Company Name:  $workExperience[0]<br>";
    //     echo "Position:  $workExperience[1]<br>";
    //     echo "Tenure:  $workExperience[2]<br>";                
    // }

    // $workExperience = [
    //     [
    //         'Company' => 'Philippine Military Academy',
    //         'Position' => 'Clerk I',
    //         'Tenure' => '2 Years'
    //     ]
    // ];

    echo '<br>';

    $rows = 6;
for ($num = 1;$num <= $rows; $num++){
    for ($x = 1; $x <=$num; $x++){
        echo "*";
    }
    echo "<br>";
}
    
    ?>

</body>
</html>