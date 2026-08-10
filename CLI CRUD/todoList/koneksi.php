<?php

$host = "localhost";
$username = "root";
$pw = "";
$db = "db_todo";

$dsn = "mysql:host=$host;dbname=$db";

try {
    $conn = new PDO($dsn, $username, $pw);
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}