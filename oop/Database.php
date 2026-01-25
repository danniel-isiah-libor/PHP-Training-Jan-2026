<?php

namespace oop;

abstract class Database
{
    public function __construct()
    {
        // open connection ....
        echo "Database connected<br>";
    }

    public function __destruct()
    {
        // close connection ....
        echo "Database disconnected<br>";
    }
}
