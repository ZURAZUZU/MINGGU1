<?php
namespace Amin\Belajar1;

use PDO;
use PDOException;

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "cli_crud";
    private $koneksi;

    public function getConnection()
    {
        $this->koneksi = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db;
            $this->koneksi = new PDO($dsn, $this->user, $this->pass);

            $this->koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Koneksi database gagal: " . $e->getMessage() . "\n";
        }

        return $this->koneksi;
    }
}