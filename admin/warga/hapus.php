
<?php

require_once '../../config.php';

// Membuat objek Database
$db = new Database();

// Memeriksa apakah permintaan menggunakan POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil ID warga
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

    if ($id > 0) {

        // Memanggil method del() dari class Database
        $hasil = $db->del('warga', [
            'id_warga' => $id
        ]);

        if ($hasil > 0) {

            // Jika berhasil dihapus
            header("Location: index.php?pesan=hapus_berhasil");
            exit;

        } else {

            // Jika data tidak ditemukan
            header("Location: index.php?pesan=hapus_gagal");
            exit;

        }

    }

}

// Jika bukan POST, kembali ke halaman Data Warga
header("Location: index.php");
exit;

?>
