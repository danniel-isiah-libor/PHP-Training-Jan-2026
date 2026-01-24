<?php
class Register
{
    function __construct()
    {
        echo "Register Class Initialized . <br>";
    }

    function store()
    {
        echo "Storing registration data...  <br>";
    }
    function __destruct()
    {
        echo "Register Class Destroyed  <br>";
    }
}

$class = new Register();
$class->store();
