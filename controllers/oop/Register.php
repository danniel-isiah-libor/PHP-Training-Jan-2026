<?php

class Register
{
  function __construct()
  {
    echo "This is construct method <br>";
  }

  function store()
  {
    echo "This is store method <br>";
  }

  function __destruct()
  {
    echo "This is destruct method <br>";
  }
}

$class = new Register();
$class->store();
