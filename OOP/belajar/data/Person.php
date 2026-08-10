<?php

class Person
{
    const AUTHOR = "Amin Back-End Devoloper";
    var string $name;
    var ?string $address = null;
    var string $country = "Indonesia";


    function __construct(string $name, ?string $address)
    {
        $this->name = $name;
        $this->address = $address;
    }
    function sayHello(?string $name)
    {
        if (is_null($name)) {
            echo "Halo, namaku $this->name" . PHP_EOL . PHP_EOL;
        } else {
            echo "Halo $name, namaku $this->name" . PHP_EOL . PHP_EOL;
        }
    }
    function info()
    {
        echo "AUTHOR: " . self::AUTHOR . PHP_EOL;
    }
    function __destruct()
    {
        echo "Object person $this->name is destruct" . PHP_EOL;
    }
}