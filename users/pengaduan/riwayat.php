
<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memastikan user sudah login
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: /DESAKU/login.php");
    exit;
}

// Memanggil koneksi database
require_once 'config.php';

$db = new Database();

// Mengambil pengaduan milik user yang login
$idUser = $_SESSION['id_user'];

$dataPengaduan = $db->sql(
    "SELECT * FROM pengaduan
     WHERE id_user = '$idUser'
     ORDER BY tanggal_pengaduan DESC"
);

?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Riwayat Pengaduan Saya</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kategori</th>
                            <th>Isi Pengaduan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Tanggapan Admin</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($dataPengaduan)) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataPengaduan as $p) : ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($p['kategori']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($p['isi_pengaduan']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($p['tanggal_pengaduan']); ?>
                                </td>

                                <td>
                                    <?php if ($p['status'] == 'Menunggu') : ?>
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>

                                    <?php elseif ($p['status'] == 'Diproses') : ?>
                                        <span class="badge bg-primary">
                                            Diproses
                                        </span>

                                    <?php elseif ($p['status'] == 'Selesai') : ?>
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>

                                    <?php else : ?>
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= !empty($p['tanggapan'])
                                        ? htmlspecialchars($p['tanggapan'])
                                        : 'Belum ada tanggapan'; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada pengaduan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <a href="/DESAKU/route.php?page=user"
               class="btn btn-secondary">
                Kembali ke Dashboard
            </a>

        </div>
    </div>
</div>
