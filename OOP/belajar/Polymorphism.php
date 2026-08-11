<?php

require_once "data/Programmer.php";

$company = new Company();
$company->programmer = new Programmer("Amin");
var_dump($company);

$company->programmer = new BackendProgrammer("Amin");
var_dump($company);

$company->programmer = new FrontendProgrammer("Amin");
var_dump($company);

sayHelloProgrammer(new Programmer("Amin"));
sayHelloProgrammer(new BackendProgrammer("Amin"));
sayHelloProgrammer(new FrontendProgrammer("Amin"));