<?php
require_once 'admin/cek_admin.php';
require_once 'config.php';

// Memanggil konfigurasi database

// Membuat objek Database
$db = new Database();

// Mengambil data dari database
$dataWarga = $db->show('warga');
$dataTamu = $db->show('tamu');
$dataPengumuman = $db->show('pengumuman');

// Menghitung jumlah data
$jumlahWarga = count($dataWarga);
$jumlahTamu = count($dataTamu);
$jumlahPengumuman = count($dataPengumuman);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Pusat Informasi Warga</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #1e293b;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #2563eb;
            color: white;
        }

        .content {
            padding: 25px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
        }
    </style>

</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-3">

            <div class="mb-4 d-flex align-items-center gap-2">
                <img src="/DESAKU/assets/img/logo desa.png" alt="DESAKU" style="width: 45px; height: auto;" class="rounded">
                <h5 class="text-white mb-0 fw-bold">DESAKU</h5>
            </div>


            <a href="/DESAKU/route.php?page=admin" class="active">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            <a href="/DESAKU/route.php?page=admin-warga">
                <i class="bi bi-people me-2"></i>
                Data Warga
            </a>

            <a href="/DESAKU/admin/tamu/index.php">
                <i class="bi bi-person-walking me-2"></i>
                Data Tamu
            </a>

            <a href="/DESAKU/route.php?page=admin-pengumuman">
                <i class="bi bi-megaphone me-2"></i>
                Pengumuman
            </a>

            <a href="/DESAKU/route.php?page=admin-pengaduan">
                <i class="bi bi-chat-left-text me-2"></i>
                Pengaduan Masyarakat
            </a>

            <hr class="text-secondary">

            

            <a href="/DESAKU/logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>


        <!-- KONTEN UTAMA -->
        <div class="col-md-10 p-0">

            <!-- NAVBAR -->
            <nav class="navbar bg-white shadow-sm px-4">

                <span class="navbar-brand">
                    Dashboard Admin
                </span>

                <span class="text-secondary">
                    Administrator
                </span>

            </nav>


            <!-- CONTENT -->
            <div class="content">

                <h3 class="mb-1">Selamat Datang, Admin!</h3>

                <p class="text-muted mb-4">
                    Sistem Informasi Pusat Informasi Warga
                </p>


                <!-- STATISTIK -->
                <div class="row g-3">

                    <div class="col-md-4">

                        <div class="card stat-card shadow-sm">
                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <div>
                                        <p class="text-muted mb-1">
                                            Total Warga
                                        </p>

                                        <h3>
                                            <?= $jumlahWarga; ?>
                                        </h3>
                                    </div>

                                    <i class="bi bi-people fs-1 text-primary"></i>

                                </div>

                            </div>
                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="card stat-card shadow-sm">
                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <div>
                                        <p class="text-muted mb-1">
                                            Total Tamu
                                        </p>

                                        <h3>
                                            <?= $jumlahTamu; ?>
                                        </h3>
                                    </div>

                                    <i class="bi bi-person-walking fs-1 text-success"></i>

                                </div>

                            </div>
                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="card stat-card shadow-sm">
                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <div>
                                        <p class="text-muted mb-1">
                                            Total Pengumuman
                                        </p>

                                        <h3>
                                            <?= $jumlahPengumuman; ?>
                                        </h3>
                                    </div>

                                    <i class="bi bi-megaphone fs-1 text-warning"></i>

                                </div>

                            </div>
                        </div>

                    </div>

                </div>


                <!-- INFORMASI -->
                <div class="card shadow-sm border-0 mt-4">

                    <div class="card-body">

                        <h5>Informasi Sistem</h5>

                        <p class="text-muted mb-0">
                            Selamat datang di halaman administrator
                            Pusat Informasi Warga. Melalui dashboard ini,
                            admin dapat mengelola data warga, laporan tamu,
                            dan pengumuman desa.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
