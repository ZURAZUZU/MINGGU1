<?php

require_once "data/Manager.php";

$manager = new Manager();
$manager->name = "Amin";
$manager->sayHello("Budi");

$vp = new VicePresident();
$vp->name = "Fatih";
$vp->sayHello("Budi");