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

    
    
    
    ?>

</body>
</html>