
<?php

// Memeriksa hak akses Admin
require_once 'admin/cek_admin.php';

// Memanggil konfigurasi database
require_once 'config.php';

// Membuat objek Database
$db = new Database();

// Menyiapkan variabel
$pesan = "";

// Mengambil ID pengaduan dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;


// =====================================
// PROSES SIMPAN TANGGAPAN ADMIN
// =====================================

if (isset($_POST['simpan'])) {

    $status = $_POST['status'];
    $tanggapan = trim($_POST['tanggapan']);

    // Memastikan status sesuai pilihan
    $daftarStatus = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

    if (
        in_array($status, $daftarStatus, true) &&
        $id > 0
    ) {

        $data = [
            'status' => $status,
            'tanggapan' => $tanggapan
        ];

        $db->save('pengaduan', $data, [
            'id_pengaduan' => $id
        ]);

        header("Location: /DESAKU/route.php?page=admin-pengaduan&id=$id&pesan=berhasil");
        exit;

    } else {
        $pesan = "Status pengaduan tidak valid.";
    }
}


// =====================================
// MENGAMBIL DATA DETAIL PENGADUAN
// =====================================

if ($id > 0) {

    $pengaduan = $db->get('pengaduan', [
        'id_pengaduan' => $id
    ]);

    if (!$pengaduan) {
        die("Data pengaduan tidak ditemukan.");
    }

} else {

    // Mengambil seluruh pengaduan
    $dataPengaduan = $db->sql(
        "SELECT * FROM pengaduan
         ORDER BY tanggal_pengaduan DESC"
    );

}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaduan Masyarakat - DESAKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<div class="container-fluid p-4">


<?php if ($id == 0): ?>

    <!-- ================================= -->
    <!-- TAMPILAN DAFTAR PENGADUAN -->
    <!-- ================================= -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3>Pengaduan Masyarakat</h3>
            
        </div>

       

    </div>


    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Daftar Pengaduan Masyarakat
        </div>
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kategori</th>
                            <th>Isi Pengaduan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($dataPengaduan)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataPengaduan as $p): ?>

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
                                    <?= htmlspecialchars($p['status']); ?>
                                </td>

                                <td>
                                    <a href="/DESAKU/route.php?page=admin-pengaduan&id=<?= (int) $p['id_pengaduan']; ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada pengaduan dari warga.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a href="/DESAKU/route.php?page=admin"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Dashboard
    </a>


<?php else: ?>

    <!-- ================================= -->
    <!-- TAMPILAN DETAIL PENGADUAN -->
    <!-- ================================= -->

    <div class="mb-4">

        <h3>Pengaduan Masyarakat</h3>

    </div>


    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Detail Pengaduan
        </div>
        <div class="card-body">

            <h5 class="mb-3">Informasi Pengaduan</h5>

            <p>
                <strong>Kategori:</strong>
                <?= htmlspecialchars($pengaduan['kategori']); ?>
            </p>

            <p>
                <strong>Tanggal:</strong>
                <?= htmlspecialchars($pengaduan['tanggal_pengaduan']); ?>
            </p>

            <p>
                <strong>Isi Pengaduan:</strong><br>
                <?= nl2br(htmlspecialchars($pengaduan['isi_pengaduan'])); ?>
            </p>

            <p>
                <strong>Lampiran:</strong>

                <?php if (!empty($pengaduan['lampiran'])): ?>

                    <a href="/DESAKU/uploads/pengaduan/<?= rawurlencode(basename($pengaduan['lampiran'])); ?>"
                       target="_blank">
                        Lihat Lampiran
                    </a>

                <?php else: ?>

                    <span class="text-muted">Tidak ada lampiran.</span>

                <?php endif; ?>

            </p>

            <hr>

            <h5 class="mb-3">Tanggapan Admin</h5>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil'): ?>

                <div class="alert alert-success">
                    Tanggapan dan status berhasil diperbarui.
                </div>

            <?php endif; ?>

            <?php if (!empty($pesan)): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan); ?>
                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Status Pengaduan
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="Menunggu"
                            <?= $pengaduan['status'] == 'Menunggu' ? 'selected' : ''; ?>>
                            Menunggu
                        </option>

                        <option value="Diproses"
                            <?= $pengaduan['status'] == 'Diproses' ? 'selected' : ''; ?>>
                            Diproses
                        </option>

                        <option value="Selesai"
                            <?= $pengaduan['status'] == 'Selesai' ? 'selected' : ''; ?>>
                            Selesai
                        </option>

                        <option value="Ditolak"
                            <?= $pengaduan['status'] == 'Ditolak' ? 'selected' : ''; ?>>
                            Ditolak
                        </option>

                    </select>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Tanggapan
                    </label>

                    <textarea name="tanggapan"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan tanggapan untuk warga..."><?= htmlspecialchars($pengaduan['tanggapan'] ?? ''); ?></textarea>

                </div>


                <button type="submit" name="simpan"
                        class="btn btn-primary">

                    <i class="bi bi-save"></i>
                    Simpan Perubahan

                </button>


                <a href="/DESAKU/route.php?page=admin-pengaduan"
                   class="btn btn-secondary mt-3">

                    Kembali ke Dashboard

                </a>

            </form>

        </div>
    </div>

<?php endif; ?>

</div>

</body>
</html>
