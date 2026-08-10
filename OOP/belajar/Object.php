<?php
require_once "data/Person.php";

$amin = new Person("Amin", null);

echo "Nama\t: $amin->name" . PHP_EOL;
echo "Alamat\t: $amin->address" . PHP_EOL;
echo "Negara\t: $amin->country" . PHP_EOL . PHP_EOL;;

$eko = new Person("Eko", "Kepanjen");
$eko->country = "Inggris";

echo "Nama\t: $eko->name" . PHP_EOL;
echo "Alamat\t: $eko->address" . PHP_EOL;
echo "Negara\t: $eko->country" . PHP_EOL;



