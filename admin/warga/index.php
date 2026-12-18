<?php

// Memanggil konfigurasi database
require_once 'config.php';

// Membuat objek Database
$db = new Database();

// PROSES HAPUS DATA WARGA
if (isset($_POST['hapus'])) {

    $id = (int) $_POST['hapus'];

    $hasil = $db->del('warga', [
        'id_warga' => $id
    ]);

    if ($hasil > 0) {
        header("Location: /DESAKU/route.php?page=admin-warga&pesan=hapus_berhasil");
        exit;
    } else {
        header("Location: /DESAKU/route.php?page=admin-warga&pesan=hapus_gagal");
        exit;
    }
}

// Mengambil seluruh data warga
$dataWarga = $db->show('warga');

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Warga - DESAKU</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<div class="container-fluid p-4">

    <!-- Judul halaman -->
    <div class="mb-4">

            <h3>Data Warga</h3>

            
    </div>

    <!-- Tabel data warga -->
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            Daftar Warga
        </div>

        <div class="card-body">
            <!--NOTIFIKASI-->
            <?php if (isset($_GET['pesan'])) : ?>

                <?php if ($_GET['pesan'] == 'hapus_berhasil') : ?>

                    <div class="alert alert-success alert-dismissible fade show">
                        Data warga berhasil dihapus!

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>
                    </div>

                <?php elseif ($_GET['pesan'] == 'hapus_gagal') : ?>

                    <div class="alert alert-danger alert-dismissible fade show">
                        Data warga gagal dihapus.

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert>
                        </button>
                    </div>

                <?php endif; ?>

            <?php endif; ?>

            <div class="mb-3">
                
                <a href="/DESAKU/route.php?page=admin-tambah-warga" class="btn btn-success">

                    <i class="bi bi-plus-circle me-1"></i>
                     Tambah Warga
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>No. HP</th>
                            <th>Status</th>
                            <th>Aksi</th>
                            <th>Lampiran</th>
                        </tr>
                    </thead>

                    <tbody>
                        
                        <?php if (count($dataWarga) > 0) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataWarga as $warga) : ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td><?= htmlspecialchars($warga['nik']); ?></td>

                                    <td><?= htmlspecialchars($warga['nama']); ?></td>

                                    <td><?= htmlspecialchars($warga['jenis_kelamin'] ?? '-'); ?></td>

                                    <td><?= htmlspecialchars($warga['no_hp'] ?? '-'); ?></td>

                                    <td>
                                        <?php
                                        $status = $warga['status'];

                                        if ($status == 'Menunggu') {
                                            echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                                        } elseif ($status == 'Disetujui') {
                                            echo '<span class="badge bg-success">Disetujui</span>';
                                        } else {
                                            echo '<span class="badge bg-danger">Ditolak</span>';
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($warga['lampiran'])) : ?>
                                            <a href="/DESAKU/route.php?page=lihat-lampiran&id=<?= $warga['id_warga']; ?>"
                                               target="_blank" class="btn btn-sm btn-info text-white">
                                               <i class="bi bi-eye"></i> Lihat
                                            </a>
                                        <?php else : ?>
                                            <span class="text-muted">Belum Upload</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="/DESAKU/route.php?page=admin-edit-warga&id=<?= $warga['id_warga'] ?>"
                                           class="btn btn-sm btn-warning">
                                           Edit
                                        </a>

                                        <form action="/DESAKU/route.php?page=admin-warga" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus data warga ini?');">
                                    
                                            <input type="hidden"
                                                    name="hapus"
                                                    value="<?= $warga['id_warga']; ?>">
                                    
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                
                                        </form>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data warga.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a href="/DESAKU/route.php?page=admin" class="btn btn-secondary mt-3">
        Kembali ke Dashboard
    </a>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
