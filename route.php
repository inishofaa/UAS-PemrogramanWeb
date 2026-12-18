<?php

$page = $_GET['page'] ?? '';

switch ($page) {
    case 'user':
        require_once 'users/index.php';
        break;

    case 'pendaftaran':
        require_once 'users/pendaftaran.php';
        break;
    
    case 'admin':
        require_once 'admin/index.php';
        break;
    
    case 'admin-pengumuman':
        require_once 'admin/pengumuman/index.php';
        break;

    case 'admin-warga':
        require_once 'admin/warga/index.php';
        break;

    case 'admin-tambah-warga':
        require_once 'admin/warga/tambah.php';
        break;

    case 'admin-edit-warga':
        require_once 'admin/warga/edit.php';
        break;

    case 'lihat-lampiran':
        require_once 'admin/lihat-lampiran.php';
        break;

    case 'pengaduan-tambah':
        require_once 'users/pengaduan/tambah.php';
        break;

    case 'pengaduan-riwayat':
        require_once 'users/pengaduan/riwayat.php';
        break;

    case 'admin-pengaduan':
        require_once 'admin/pengaduan/index.php';
        break;
        
    default:
        echo "Halaman tidak ditemukan!";
        break;
}
?>