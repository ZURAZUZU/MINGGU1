<?php
include "koneksi.php";

function tambahPemain($conn) {
    echo "Masukkan nama pemain: ";
    $nama = trim(fgets(STDIN));
    
    echo "\n=== Daftar Karakter Tersedia ===\n";
    $stmt_heroes = $conn->query("SELECT id, nama_karakter, elemen FROM heroes");
    $heroes = $stmt_heroes->fetchAll(PDO::FETCH_ASSOC);

    if (empty($heroes)) {
        echo "\nKarakter masih kosong!\n";
        return;
    }

    foreach ($heroes as $hero) {
        echo "{$hero['id']}. {$hero['nama_karakter']} (Elemen: {$hero['elemen']})\n";
    }

    echo "\nPilih Nomor (ID) Karakter dari daftar di atas: ";
    $hero_id = trim(fgets(STDIN));

    $stmt_cek = $conn->prepare("SELECT id FROM heroes WHERE id = :id");
    $stmt_cek->execute([':id' => $hero_id]);
    $hero_valid = $stmt_cek->fetch(PDO::FETCH_ASSOC);

    if (!$hero_valid) {
        echo "Gagal! Nomor karakter tidak ada di daftar.\n";
        return;
    }

    try {
        $stmt_player = $conn->prepare("INSERT INTO player_inventory (nama_pemain, hero_id) VALUES (:nama, :hero_id)");
        $stmt_player->execute([
            ':nama' => $nama,
            ':hero_id' => $hero_id
        ]);

        echo "Sukses! Pemain '{$nama}' berhasil mendapatkan karakternya!\n";
    } catch (PDOException $e) {
        echo "Gagal menambahkan data: " . $e->getMessage() . "\n";
    }
}

function lihatPemain($conn) {
    echo "\n==== Daftar Pemain ====\n";

    $sql = "SELECT
                player_inventory.id AS id_pemain, 
                player_inventory.nama_pemain, 
                heroes.nama_karakter, 
                heroes.elemen 
            FROM player_inventory
            JOIN heroes ON player_inventory.hero_id = heroes.id
            ORDER BY player_inventory.id ASC";
    $stmt_player = $conn->query($sql);

    $daftarPemain = $stmt_player->fetchAll(PDO::FETCH_ASSOC);
    if(empty($daftarPemain)) {
        echo "Masih tidak ada player\n";
    }else {
        foreach ($daftarPemain as $pemain) {
            echo "[ID: {$pemain['id_pemain']}]. {$pemain['nama_pemain']} : {$pemain['nama_karakter']} - {$pemain['elemen']}\n";
        }
    }
}

function editPemain($conn) {
    echo "Masukkan nomor (ID) pemain yang diedit: ";
    $inputNomor = trim(fgets(STDIN));
    
    $stmtEdit = $conn->prepare("SELECT * FROM player_inventory WHERE id = :id");
    $stmtEdit->execute(['id' => $inputNomor]);
    $pemain = $stmtEdit->fetch(PDO::FETCH_ASSOC);

    if(!$pemain) {
        echo "Pemain tidak ditemukan\n";
        return;
    }

    echo "Nama saat ini: {$pemain['nama_pemain']}\n";
    echo "Masukkan nama baru / kosongkan: ";
    $namaBaru = trim(fgets(STDIN));
    
    if(empty($namaBaru)) {
        $namaBaru = $pemain['nama_pemain'];
    }

    echo "\n--- Daftar Karakter Tersedia ---\n";
    $stmt_heroes = $conn->query("SELECT id, nama_karakter FROM heroes");
    $heroes = $stmt_heroes->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($heroes as $hero) {
        echo "{$hero['id']}. {$hero['nama_karakter']}\n";
    }

    echo "ID Karakter saat ini: {$pemain['hero_id']}\n";
    echo "Pilih ID Karakter baru / kosongkan: ";
    $heroBaru = trim(fgets(STDIN));

    if (empty($heroBaru)) {
        $heroBaru = $pemain['hero_id'];
    } else {
        $stmt_cek_hero = $conn->prepare("SELECT id FROM heroes WHERE id = :id");
        $stmt_cek_hero->execute([':id' => $heroBaru]);
        if (!$stmt_cek_hero->fetch()) {
            echo "Gagal! ID Karakter tidak valid.\n";
            return;
        }
    }

    try {
        $stmt_update = $conn->prepare("UPDATE player_inventory SET nama_pemain = :nama, hero_id = :hero_id WHERE id = :id");
        $stmt_update->execute([
            ':nama' => $namaBaru,
            ':hero_id' => $heroBaru,
            ':id' => $inputNomor
        ]);
        
        echo "Edit berhasil disimpan ke Database!\n";
    } catch (PDOException $e) {
        echo "Terjadi kesalahan: " . $e->getMessage() . "\n";
    }
}

function hapusPemain($conn) {
    echo "Masukkan nomor(ID) pemain yang dihapus: ";
    $inputNomor = trim(fgets(STDIN));

    try{
        $stmt_hapus = $conn->prepare("DELETE FROM player_inventory WHERE id = :id");
        $stmt_hapus->execute(['id' => $inputNomor]);

        if ($stmt_hapus->rowCount() > 0 ){
            echo "Pemain telah dihapus\n";
        }else {
            echo "Id pemain tidak ditemukan\n";
        }
    }catch (PDOException $e) {
        echo "Terjadi error: " . $e->getMessage() . "\n";
    }
}


//==========================================================================================================
$berjalan = true;

while ($berjalan) {
    echo "\n==== Menu ====\n";
    echo "1. Tambah Pemain\n";
    echo "2. Daftar pemain\n";
    echo "3. Edit pemain\n";
    echo "4. Hapus pemain\n";
    echo "5. Exit\n";

    echo "Pilih 1-5: ";
    $pilihan = trim(fgets(STDIN));

    switch ($pilihan) {
        case "1" :
            tambahPemain($conn);
            break;
        case "2" :
            lihatPemain($conn);
            break;
        case "3" :
            lihatPemain($conn);
            editPemain($conn);
            break;
        case "4" :
            lihatPemain($conn);
            hapusPemain($conn);
            break;
        case "5" :
            echo "byeee";
            exit();
        default :
            echo "\n !!!! Pilih antara 1-5 !!!! \n";
            break;
    }
}