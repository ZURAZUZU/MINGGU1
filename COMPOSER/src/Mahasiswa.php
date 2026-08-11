<?php
namespace Amin\Belajar1;

use PDO;
use PDOException;

class Mahasiswa
{
    private $koneksi;

    public function __construct(PDO $koneksiDatabase)
    {
        $this->koneksi = $koneksiDatabase;
    }

    public function tambahData($nama, $nim, $jurusan_id)
    {
        try {
            $query = "INSERT INTO mahasiswa (nama, nim, jurusan_id) VALUES (:nama, :nim, :jurusan_id)";
            $stmt = $this->koneksi->prepare($query);
            $stmt->execute([
                ':nama' => $nama,
                ':nim' => $nim,
                ':jurusan_id' => $jurusan_id
            ]);
            return true;
        } catch (PDOException $e) {
            echo "Gagal menambahkan data mahasiswa: " . $e->getMessage() . "\n";
            return false;
        }
    }

    public function tampilkanSemuaData()
    {
        try {
            $query = "
                SELECT mahasiswa.*, jurusan.nm_jurusan
                FROM mahasiswa
                JOIN jurusan
                ON mahasiswa.jurusan_id = jurusan.id
                ORDER BY mahasiswa.id ASC
            ";
            $stmt = $this->koneksi->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "Gagal mengambil data: " . $e->getMessage();
            return [];
        }
    }

    public function updateData($id, $nama, $nim, $jurusan_id)
    {
        try {
            $query = "UPDATE mahasiswa SET nama = :nama, nim = :nim, jurusan_id = :jurusan_id WHERE id = :id";
            $stmt = $this->koneksi->prepare($query);

            $stmt->execute([
                ':nama' => $nama,
                ':nim' => $nim,
                ':jurusan_id' => $jurusan_id,
                ':id' => $id
            ]);
            
            return true;
        } catch (PDOException $e) {
            echo "Gagal mengubah data: " . $e->getMessage() . "\n";
            return false;
        }
    }

    public function hapusData($id)
    {
        try {
            $query = "DELETE FROM mahasiswa WHERE id = :id";
            $stmt = $this->koneksi->prepare($query);

            $stmt->execute([
                ':id' => $id
            ]);

            return true;
        } catch (PDOException $e) {
            echo "Gagal menghapus data: " . $e->getMessage() . "\n";
            return false;
        }
    }
}

