<?php
namespace Amin\Belajar1;

class Aplikasi
{
    private $mahasiswa;

    public function __construct(Mahasiswa $mahasiswa)
    {
        $this->mahasiswa = $mahasiswa;
    }

    public function jalankan()
    {
        while (true) {
            echo "\n--- MENU APLIKASI ---\n";
            echo "1. Tambah data\n";
            echo "2. Lihat data\n";
            echo "3. Edit data\n";
            echo "4. Hapus data\n";
            echo "5. Exit\n";

            echo "Pilih menu (1-5): ";
            $pilihan = trim(fgets(STDIN));

            switch ($pilihan) {
                case '1':
                    echo "Masukkan Nama: ";
                    $inputNama = trim(fgets(STDIN));
                    echo "Masukkan Nim: ";
                    $inputNim = trim(fgets(STDIN));
                    echo "Masukkan Id Jurusan [1] Kedokteran [2] Teknik Informatika: ";
                    $inputJurusan = trim(fgets(STDIN));
                    $this->mahasiswa->tambahData($inputNama, $inputNim, $inputJurusan);
                    break;
                case '2':
                    $this->mahasiswa->tampilkanSemuaData();
                    echo "\n--- Daftar Mahasiswa ---\n";
                    $dataMahasiswa = $this->mahasiswa->tampilkanSemuaData();
                    foreach ($dataMahasiswa as $id => $mhs) {
                        $nomor = $id + 1;
                        echo "{$nomor}. " . "{$mhs['nama']} | " . "{$mhs['nim']} | " . "{$mhs['nm_jurusan']}" . PHP_EOL;
                    }
                    break;
                case '3':
                    $this->mahasiswa->tampilkanSemuaData();
                    $dataMahasiswa = $this->mahasiswa->tampilkanSemuaData();
                    foreach ($dataMahasiswa as $id => $mhs) {
                        $nomor = $id + 1;
                        echo "{$nomor}. " . "{$mhs['nama']} | " . "{$mhs['nim']} | " . "{$mhs['nm_jurusan']}" . PHP_EOL;
                    }
                    echo "Masukkan ID nama yang di-edit: ";
                    $id = trim(fgets(STDIN));
                    echo "Masukkan Nama: ";
                    $inputNama = trim(fgets(STDIN));
                    echo "Masukkan Nim: ";
                    $inputNim = trim(fgets(STDIN));
                    echo "Masukkan Id Jurusan [1] Kedokteran [2] Teknik Informatika: ";
                    $inputJurusan = trim(fgets(STDIN));
                    $this->mahasiswa->updateData($id, $inputNama, $inputNim, $inputJurusan);
                    break;
                case '4':
                    $this->mahasiswa->tampilkanSemuaData();
                    $dataMahasiswa = $this->mahasiswa->tampilkanSemuaData();
                    foreach ($dataMahasiswa as $id => $mhs) {
                        $nomor = $id + 1;
                        echo "{$nomor}. " . "{$mhs['nama']} | " . "{$mhs['nim']} | " . "{$mhs['nm_jurusan']}" . PHP_EOL;
                    }
                    echo "Masukkan ID nama yang dihapus: ";
                    $id = trim(fgets(STDIN));
                    $this->mahasiswa->hapusData($id);
                    break;
                case '5':
                    exit();
            }
        }
    }
}