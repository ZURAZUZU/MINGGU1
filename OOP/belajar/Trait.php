<?php

require_once "data/SayGoodBye.php";

use Data\Traits\{Person, SayGoodBye, SayHello};

$person = new Person();
$person->goodbye("Eko");
$person->hello("Amin");

$person->name = "Jamal";
var_dump($person);