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
                    if ($this->mahasiswa->tambahData($inputNama, $inputNim, $inputJurusan)) {
                        echo "Data berhasil ditambahkan\n";
                    }
                    break;
                case '2':
                    echo "\n--- Daftar Mahasiswa ---\n";
                    $dataMahasiswa = $this->mahasiswa->tampilkanSemuaData();
                    $this->cetakDaftar($dataMahasiswa);
                    break;
                case '3':
                    echo "\n--- Daftar Mahasiswa ---\n";
                    $dataMahasiswa = $this->mahasiswa->tampilkanSemuaData();
                    $this->cetakDaftar($dataMahasiswa);
                    echo "Masukkan ID nama yang di-edit: ";
                    $id = trim(fgets(STDIN));
                    echo "Masukkan Nama: ";
                    $inputNama = trim(fgets(STDIN));
                    echo "Masukkan Nim: ";
                    $inputNim = trim(fgets(STDIN));
                    echo "Masukkan Id Jurusan [1] Kedokteran [2] Teknik Informatika: ";
                    $inputJurusan = trim(fgets(STDIN));
                    if ($this->mahasiswa->updateData($id, $inputNama, $inputNim, $inputJurusan)) {
                        echo "Edit data berhasil\n";
                    }
                    break;
                case '4':
                    echo "\n--- Daftar Mahasiswa ---\n";
                    $dataMahasiswa = $this->mahasiswa->tampilkanSemuaData();
                    $this->cetakDaftar($dataMahasiswa);
                    echo "Masukkan ID nama yang dihapus: ";
                    $id = trim(fgets(STDIN));
                    echo "Yakin ingin menghapus data ini [y/n]: ";
                    $konfirmasi = strtolower(trim(fgets(STDIN)));
                    if ($konfirmasi == "y") {
                        if ($this->mahasiswa->hapusData($id)) {
                            echo "Hapus mahasiswa berhasil\n";
                        }
                    }else {
                        echo "Hapus dibatalkan\n";
                    }
                    break;
                case '5':
                    echo "Sampai jumpa\n";
                    exit();
            }
        }
    }

    private function cetakDaftar(array $dataMahasiswa): void
    {
        if (empty($dataMahasiswa)) {
            echo "Tidak ada data yang ditemukan\n";
            return;
        }
        foreach ($dataMahasiswa as $mhs) {
            echo "{$mhs['id']}. " . "{$mhs['nama']} | " . "{$mhs['nim']} | " . "{$mhs['nm_jurusan']}" . PHP_EOL;
        }
    }
}