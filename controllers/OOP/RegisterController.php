<?php

class RegisterController
{
    function __construct(): void
    {
        echo "This is inside a constructor";
    }


    function store(): void
    {
        echo "This is inside store method.";
    }

    function __destruct(): void
    {
        echo "This is inside a desctructor";
    }
}

$register = new RegisterController;

$register->store();
