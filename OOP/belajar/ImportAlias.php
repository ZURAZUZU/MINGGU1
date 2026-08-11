<?php

require_once "data/Conflict.php";
require_once "data/Helper.php";

use Data\one\Conflict as conflict1;
use Data\two\Conflict as conflict2;
use function Helper\helpMe as help;
use const Helper\APPLICATION as APP;

$conflict1 = new conflict1();
$conflict2 = new conflict2();

help();
echo APP . PHP_EOL;