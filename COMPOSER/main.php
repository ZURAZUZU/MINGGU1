<?php

require_once __DIR__ . "/vendor/autoload.php";

use Amin\Belajar1\{Database, Mahasiswa, Aplikasi};

$database = new Database();
$koneksi = $database->getConnection();
if (!$koneksi) {
    echo "Tidak bisa melanjutkan tanpa koneksi database.\n";
    exit(1);
}
$mahasiswa = new Mahasiswa($koneksi);

$aplikasi = new Aplikasi($mahasiswa);
$aplikasi->jalankan();