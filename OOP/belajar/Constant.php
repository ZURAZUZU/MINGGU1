<?php
require_once "data/Person.php";

$amin = new Person("Amin", null);
$amin->info();
$amin->name = "Amin";
$amin->sayHello("Fatih");

$sebastian = new Person("Sebastian", "Bali");
$sebastian->info();
$sebastian->name = "Sebastian";
$sebastian->sayHello(null);

echo "AUTHOR: " . person::AUTHOR . PHP_EOL;

