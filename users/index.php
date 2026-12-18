<?php
// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa login
if (!isset($_SESSION['id_user'])) {
    header("Location: /DESAKU/login.php");
    exit;
}

// Memastikan role adalah user
if ($_SESSION['role'] !== 'user') {
    header("Location: /DESAKU/admin/index.php");
    exit;
}

// Memanggil database
require_once __DIR__ .'/../config.php';

$db = new Database();

// Mengambil data pendaftaran user
$pendaftaran = $db->get('warga', [
    'id_user' => $_SESSION['id_user']
]);

$dataPengumuman = $db->show('pengumuman');

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard User - DESAKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-image: url('/DESAKU/assets/img/bgdesa.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #212529;
            color: white;
        }

        .sidebar a {
            display: block;
            color: #ced4da;
            text-decoration: none;
            padding: 12px 20px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #0d6efd;
            color: white;
        }

        .content {
            padding: 25px;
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
            <hr class="text-secondary">
            

                <a href="/DESAKU/route.php?page=user"><class="active">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>

                <a href="/DESAKU/route.php?page=user">
                    Pendaftaran Warga
                </a>

                <a href="/DESAKU/route.php?page=pengaduan-riwayat">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Pengaduan
                </a>

                <hr class="text-secondary">

                <a href="/DESAKU/logout.php" class="btn btn-danger">
                    Logout
                </a>

            

        </div>

        <!-- KONTEN UTAMA -->
        <div class="col-md-10 p-0">

            <!-- NAVBAR -->
            <nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">

                <div class="container-fluid">

                    <span class="navbar-brand">
                        Dashboard User
                    </span>

                    <div class="ms-auto">
                        Selamat datang,
                        <strong>
                            <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>
                        </strong>
                    </div>

                </div>

            </nav>

            <!-- ISI DASHBOARD -->
            <div class="content">

                <!-- TULISAN BERJALAN -->
                <div class="alert alert-light">
                    <marquee behavior="scroll" direction="left">
                        Selamat datang di DESAKU! Gunakan menu Pendaftaran Warga
                        untuk mengajukan pendaftaran sebagai warga baru.
                    </marquee>
                </div>

                <div class="row g-3 mt-2">

                    <!-- CARD PENDAFTARAN -->
                    <div class="col-md-12">

                        <div class="card shadow-sm border-0">

                            <div class="card-body">

                                <h5 class="card-title">
                                    Pendaftaran Warga
                                </h5>

                                <?php if ($pendaftaran) { ?>

                                    <h4 class="text-warning">
                                        <?= htmlspecialchars($pendaftaran['status']); ?>
                                    </h4>

                                    <p class="text-muted">
                                        Status pendaftaran kamu saat ini.
                                    </p>

                                <?php } else { ?>

                                    <h4 class="text-secondary">
                                        Belum Mendaftar
                                    </h4>

                                    <p class="text-muted">
                                        Kamu belum mengisi formulir pendaftaran warga.
                                    </p>

                                <?php } ?>

                                <a href="/DESAKU/route.php?page=pendaftaran"
                                   class="btn btn-primary">

                                    <?= $pendaftaran ? 'Lihat Pendaftaran' : 'Daftar Sekarang'; ?>

                                </a>

                            </div>

                        </div>

                    </div>

                    <!-- card pengumuman --> 
                    <div class="col-md-12">

                        <div class="card shadow-sm border-0">

                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-megaphone"></i>
                                    Pengumuman Desa 
                                </h5>

                                <hr>

                                <?php
                                $adaPengumuman = false;

                                foreach ($dataPengumuman as $p) :
                                    if ($p['status'] == 'Aktif') :
                                        $adaPengumuman =  true;
                                ?>

                                    <div class="border rounded p-3 mb-3">
                                        <h6 class="fw-bold">
                                            <?= htmlspecialchars($p['judul']); ?>
                                        </h6>

                                            <p class="mb-2">
                                                <?= nl2br(htmlspecialchars($p['isi'])); ?>
                                            </p>

                                            <small class="text-muted">
                                                Tanggal:
                                                <?= htmlspecialchars($p['tanggal_dibuat']); ?>
                                            </small>
                                    </div>
                                <?php
                                    endif;
                                endforeach;

                                if (!$adaPengumuman) :
                                ?>
                                  <p class="text-muted mb-0">
                                    Belum ada pengumuman terbaru.
                                  </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
