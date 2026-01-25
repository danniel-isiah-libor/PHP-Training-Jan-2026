<?php

class Register
{

    /**
     * THIS IS A CONTSTRUCTOR 
     */
    function __construct()
    {
        echo "This is a constructor <br />";
    }

    /**
     * THIS IS A STORE 
     */
    function store()
    {
        echo "This is a store method <br />";
    }

    /**
     * THIS IS A DESTRUCTOR 
     */
    function __destruct()
    {
        echo "This is a destructor <br />";
    }
}

$class = new Register();
$class->store();
