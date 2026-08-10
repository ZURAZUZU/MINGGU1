<?php
$todoList = [];

function tampilkanTugas($list) {
    if (count($list) == 0) {
        echo "Daftar tugas masih kosong.\n";
    } else {
        echo "\n--- Daftar Tugas ---\n";
        foreach ($list as $index => $tugas) {
            echo ($index + 1) . ". " . $tugas . "\n";
        }
    }
}

function tambahTugas(&$list, $tugasBaru) {
    if ($tugasBaru != "") {
        $list[] = $tugasBaru;
        echo "Tugas berhasil ditambahkan!\n";
    } else {
        echo "Tugas tidak boleh kosong.\n"; 
    }
}

function hapusTugas(&$list, $nomor) {
    $index = $nomor - 1;
    
    if (is_numeric($nomor) && isset($list[$index])) {
        $tugasDihapus = $list[$index];
        unset($list[$index]);
        
        $list = array_values($list);
        echo "Tugas '$tugasDihapus' berhasil dihapus!\n";
    } else {
        echo "Nomor tugas tidak valid.\n";
    }
}

function editTugas(&$list, $nomor, $tugasBaru) {
    $index = $nomor - 1;

    if (is_numeric($nomor) && isset($list[$index])) {
        $list[$index] = $tugasBaru;
        echo "Tugas berhasil di-edit!\n";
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
            tambahTugas($todoList, $inputTugas);
            break;
        case '2':
            tampilkanTugas($todoList);
            break;
        case '3':
            tampilkanTugas($todoList);
            if (count($todoList) > 0) {
                echo "Masukkan nomor tugas yang ingin dihapus: ";
                $inputNomor = trim(fgets(STDIN));
                hapusTugas($todoList, $inputNomor);
            }
            break;
        case '4':
            tampilkanTugas($todoList);
            if (count($todoList) > 0) {
                echo "Masukkan nomor tugas yang ingin di-edit: ";
                $inputNomor = trim(fgets(STDIN));
                echo "Masukkan nama tugas: ";
                $inputTugas = trim(fgets(STDIN));
                editTugas($todoList, $inputNomor, $inputTugas);
            }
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