<?php

$host = "localhost";
$usrname = "root";
$pw = "";
$db = "latihan_koleksi";

$dsn = "mysql:host=$host;dbname=$db";

try {
    $conn = new PDO ($dsn, $usrname, $pw);
}catch (PDOException $e) {
    echo "gagal: " . $e->getMessage();
}