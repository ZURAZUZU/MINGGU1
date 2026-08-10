<?php

class Manager {
    var $name;

    function sayHello (string $name): void
    {
        echo "Hi $name, my name is $this->name" . PHP_EOL;
    }
}

class vicePresident extends Manager {
    
}