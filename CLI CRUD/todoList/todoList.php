<?php
include 'koneksi.php';

function tampilkanTugas($conn) {
    $stmt = $conn->query("SELECT * FROM tb_tugas");
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($list as $tugas) {
        echo $tugas['id'] . ". " . $tugas["nm_tugas"] . "\n";
    }
    echo "--------------------\n";
}

function tambahTugas($conn, $tugasBaru) {
    if ($tugasBaru != "") {
        $stmt = $conn->prepare("INSERT INTO tb_tugas(nm_tugas) VALUES (:tugas)");
        $stmt->execute(['tugas' => $tugasBaru]);
        echo "Tugas berhasil ditambahkan!\n";
    } else {
        echo "Tugas tidak boleh kosong.\n"; 
    }
}

function hapusTugas($conn, $id) {
    if (is_numeric($id)) {
        $stmt = $conn->prepare("DELETE FROM tb_tugas WHERE id = (:id)");
        $stmt->execute(['id'=>$id]);

        echo "Tugas berhasil dihapus!\n";
    } else {
        echo "Nomor tugas tidak valid.\n";
    }
}

function editTugas($conn, $id, $tugasBaru) {
    if (is_numeric($id)) {
        $stmt = $conn->prepare("UPDATE tb_tugas SET nm_tugas = :tugasBaru WHERE id = :id");
        $stmt->execute([
            'tugasBaru' => $tugasBaru,
            'id' => $id
        ]);
        
        echo "Tugas berhasil diperbarui!\n";
    } else {
        echo "Nomor tugas tidak valid.\n";
    }
}

$berjalan = true;

while ($berjalan) {
    echo "\n=== Aplikasi To-Do List ===\n";
    echo "1. Tambah Tugas\n";
    echo "2. Lihat Tugas\n";
    echo "3. Hapus Tugas\n";
    echo "4. Edit Tugas\n";
    echo "5. Keluar\n";
    
    echo "Pilih menu (1-5): ";
    $pilihan = trim(fgets(STDIN));

    switch ($pilihan) {
        case '1':
            echo "Masukkan nama tugas: ";
            $inputTugas = trim(fgets(STDIN));
            tambahTugas($conn, $inputTugas);
            break;
            
        case '2':
            tampilkanTugas($conn);
            break;
            
        case '3':
            tampilkanTugas($conn);
            echo "Masukkan ID tugas yang ingin dihapus: ";
            $inputNomor = trim(fgets(STDIN));
            hapusTugas($conn, $inputNomor);
            break;
            
        case '4':
            tampilkanTugas($conn);
            echo "Masukkan ID tugas yang ingin di-edit: ";
            $inputNomor = trim(fgets(STDIN));
            
            echo "Masukkan nama tugas baru: ";
            $inputTugas = trim(fgets(STDIN));
            
            editTugas($conn, $inputNomor, $inputTugas);
            break;
            
        case '5':
            echo "Sampai jumpa!\n";
            $berjalan = false;
            break;
            
        default:
            echo "Pilihan tidak valid. Silakan pilih 1-5.\n";
            break;
    }
}