<?php

require_once __DIR__ . "/vendor/autoload.php";

use Amin\Belajar1\{Database, Mahasiswa, Aplikasi};

$database = new Database();
$koneksi = $database->getConnection();
// if ($koneksi) {
//     echo "Koneksi database berhasil\n";
// }
$mahasiswa = new Mahasiswa($koneksi);

$aplikasi = new Aplikasi($mahasiswa);
$aplikasi->jalankan();