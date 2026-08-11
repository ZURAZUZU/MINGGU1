<?php

require_once "data/Manager.php";

$manager = new Manager();
$manager->name = "Budi";
$manager->sayHello("Fatih");

$vp = new VicePresident();
$vp->name = "Mamat";
$vp->sayHello("Fatih");