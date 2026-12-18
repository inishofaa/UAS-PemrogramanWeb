<?php

// bagian session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'admin/cek_admin.php';
require_once 'config.php';

$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;


$warga = $db->get('warga', [
    'id_warga' => $id
]);

// Memeriksa data dan lampiran
if (!$warga || empty($warga['lampiran'])) {
    exit("Data lampiran tidak ditemukan.");
}

$namaFile = basename($warga['lampiran']);

$lokasiFile = $_SERVER['DOCUMENT_ROOT'].'/DESAKU/uploads/lampiran/' . $namaFile;

// Memeriksa apakah file tersedia
if (!is_file($lokasiFile)) {
    exit("File lampiran tidak ditemukan di folder penyimpanan.");
}

// Memeriksa tipe file
$finfo = new finfo(FILEINFO_MIME_TYPE);
$tipeFile = $finfo->file($lokasiFile);

// Format yang diperbolehkan
$formatDiizinkan = [
    'image/jpeg',
    'image/png',
    'application/pdf'
];

if (!in_array($tipeFile, $formatDiizinkan, true)) {
    exit("Format file tidak diizinkan.");
}


while (ob_get_level() > 0) {
    ob_end_clean();
}

// Proses Kirim file 
header('Content-Type: ' . $tipeFile);
header('Content-Length: ' . filesize($lokasiFile));
header('Content-Disposition: inline; filename="' . basename($lokasiFile) . '"');
header('X-Content-Type-Options: nosniff');

readfile($lokasiFile);
exit;

// Menampilkan file
header('Content-Type: ' . $tipeFile);
header('Content-Disposition: inline; filename="lampiran-' . $id . '"');
header('X-Content-Type-Options: nosniff');

readfile($lokasiFile);
exit;
