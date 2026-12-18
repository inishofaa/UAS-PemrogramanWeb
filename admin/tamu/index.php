<?php
require_once '../cek_admin.php';
require_once '../../config.php';

$db = new Database();

// Fungsi untuk mengamankan tampilan data
function aman($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

// ======================================
// PROSES TAMBAH DATA TAMU
// ======================================
if (isset($_POST['tambah'])) {

    $data = [
        'nama_tamu' => $_POST['nama_tamu'],
        'nik' => $_POST['nik'],
        'alamat_asal' => $_POST['alamat_asal'],
        'no_hp' => $_POST['no_hp'],
        'tujuan_kunjungan' => $_POST['tujuan_kunjungan'],
        'nama_warga_dituju' => $_POST['nama_warga_dituju'],
        'tanggal_kunjungan' => $_POST['tanggal_kunjungan'],
        'waktu_kunjungan' => $_POST['waktu_kunjungan']
    ];

    $db->insert('tamu', $data);

    header("Location: index.php?pesan=tambah");
    exit;
}

// ======================================
// PROSES EDIT DATA TAMU
// ======================================
if (isset($_POST['edit'])) {

    $id = $_POST['id_tamu'];

    $data = [
        'nama_tamu' => $_POST['nama_tamu'],
        'nik' => $_POST['nik'],
        'alamat_asal' => $_POST['alamat_asal'],
        'no_hp' => $_POST['no_hp'],
        'tujuan_kunjungan' => $_POST['tujuan_kunjungan'],
        'nama_warga_dituju' => $_POST['nama_warga_dituju'],
        'tanggal_kunjungan' => $_POST['tanggal_kunjungan'],
        'waktu_kunjungan' => $_POST['waktu_kunjungan']
    ];

    $db->save('tamu', $data, [
        'id_tamu' => $id
    ]);

    header("Location: index.php?pesan=edit");
    exit;
}

// ======================================
// PROSES HAPUS DATA TAMU
// ======================================
if (isset($_POST['hapus'])) {

    $id = $_POST['id_tamu'];

    $db->del('tamu', [
        'id_tamu' => $id
    ]);

    header("Location: index.php?pesan=hapus");
    exit;
}

// ======================================
// PESAN NOTIFIKASI
// ======================================
$pesan = "";

if (isset($_GET['pesan'])) {

    if ($_GET['pesan'] == 'tambah') {
        $pesan = "Data tamu berhasil ditambahkan!";
    } elseif ($_GET['pesan'] == 'edit') {
        $pesan = "Data tamu berhasil diperbarui!";
    } elseif ($_GET['pesan'] == 'hapus') {
        $pesan = "Data tamu berhasil dihapus!";
    }
}

// ======================================
// MENGAMBIL SELURUH DATA TAMU
// ======================================
$dataTamu = $db->show('tamu');

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Tamu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>Data Tamu</h3>

    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            Daftar Tamu
        </div>

        <div class="card-body">

            <!-- NOTIFIKASI -->
            <?php if ($pesan != "") { ?>

                <div class="alert alert-success alert-dismissible fade show">
                    <?= aman($pesan); ?>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>

            <?php } ?>

            <!-- TOMBOL TAMBAH -->
            <div class="mb-3">

                <button type="button" class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambah">

                    + Tambah Tamu

                </button>
                
            </div>

            <!-- TABEL DATA TAMU -->
            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Nama Tamu</th>
                            <th>NIK</th>
                            <th>Alamat Asal</th>
                            <th>No. HP</th>
                            <th>Tujuan Kunjungan</th>
                            <th>Warga yang Dituju</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php
                    $no = 1;

                    if ($dataTamu) {

                        foreach ($dataTamu as $tamu) {
                    ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= aman($tamu['nama_tamu']); ?></td>

                            <td><?= aman($tamu['nik']); ?></td>

                            <td><?= aman($tamu['alamat_asal']); ?></td>

                            <td><?= aman($tamu['no_hp']); ?></td>

                            <td><?= aman($tamu['tujuan_kunjungan']); ?></td>

                            <td><?= aman($tamu['nama_warga_dituju']); ?></td>

                            <td><?= aman($tamu['tanggal_kunjungan']); ?></td>

                            <td><?= aman($tamu['waktu_kunjungan']); ?></td>

                            <td>

                                <!-- TOMBOL EDIT -->
                                <button type="button"
                                        class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= aman($tamu['id_tamu']); ?>">

                                    Edit

                                </button>

                                <!-- FORM HAPUS -->
                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data tamu ini?');">

                                    <input type="hidden" name="id_tamu"
                                           value="<?= aman($tamu['id_tamu']); ?>">

                                    <button type="submit" name="hapus"
                                            class="btn btn-danger btn-sm">

                                        Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php
                        }

                    } else {
                    ?>

                        <tr>

                            <td colspan="10" class="text-center">
                                Belum ada data tamu.
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <!-- MODAL EDIT UNTUK SETIAP DATA -->
            <?php
            if ($dataTamu) {

                foreach ($dataTamu as $tamu) {
            ?>

                <div class="modal fade"
                     id="modalEdit<?= aman($tamu['id_tamu']); ?>"
                     tabindex="-1">

                    <div class="modal-dialog modal-lg">

                        <div class="modal-content">

                            <form method="POST">

                                <div class="modal-header">

                                    <h5 class="modal-title">
                                        Edit Data Tamu
                                    </h5>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <input type="hidden" name="id_tamu"
                                           value="<?= aman($tamu['id_tamu']); ?>">

                                    <div class="mb-3">

                                        <label class="form-label">Nama Tamu</label>

                                        <input type="text" name="nama_tamu"
                                               class="form-control"
                                               value="<?= aman($tamu['nama_tamu']); ?>"
                                               required>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">NIK</label>

                                        <input type="text" name="nik"
                                               class="form-control"
                                               maxlength="16"
                                               pattern="[0-9]{16}"
                                               value="<?= aman($tamu['nik']); ?>"
                                               required>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Alamat Asal</label>

                                        <textarea name="alamat_asal"
                                                  class="form-control"
                                                  required><?= aman($tamu['alamat_asal']); ?></textarea>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Nomor HP</label>

                                        <input type="text" name="no_hp"
                                               class="form-control"
                                               value="<?= aman($tamu['no_hp']); ?>"
                                               required>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Tujuan Kunjungan</label>

                                        <textarea name="tujuan_kunjungan"
                                                  class="form-control"
                                                  required><?= aman($tamu['tujuan_kunjungan']); ?></textarea>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Nama Warga yang Dituju</label>

                                        <input type="text" name="nama_warga_dituju"
                                               class="form-control"
                                               value="<?= aman($tamu['nama_warga_dituju']); ?>"
                                               required>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Tanggal Kunjungan</label>

                                        <input type="date" name="tanggal_kunjungan"
                                               class="form-control"
                                               value="<?= aman($tamu['tanggal_kunjungan']); ?>"
                                               required>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Waktu Kunjungan</label>

                                        <input type="time" name="waktu_kunjungan"
                                               class="form-control"
                                               value="<?= substr(aman($tamu['waktu_kunjungan']), 0, 5); ?>"
                                               required>

                                    </div>

                                </div>

                                <div class="modal-footer">

                                    <button type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">

                                        Batal

                                    </button>

                                    <button type="submit" name="edit"
                                            class="btn btn-warning">

                                        Simpan Perubahan

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            <?php
                }
            }
            ?>

        </div>

    </div>

    <a href="/DESAKU/route.php?page=admin" class="btn btn-secondary">
        Kembali ke Dashboard
    </a>

</div>

<!-- MODAL TAMBAH TAMU -->
<div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Data Tamu
                    </h5>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">Nama Tamu</label>

                        <input type="text" name="nama_tamu"
                               class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">NIK</label>

                        <input type="text" name="nik"
                               class="form-control"
                               maxlength="16"
                               pattern="[0-9]{16}"
                               title="NIK harus terdiri dari 16 angka"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Alamat Asal</label>

                        <textarea name="alamat_asal"
                                  class="form-control"
                                  required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Nomor HP</label>

                        <input type="text" name="no_hp"
                               class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Tujuan Kunjungan</label>

                        <textarea name="tujuan_kunjungan"
                                  class="form-control"
                                  required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Nama Warga yang Dituju</label>

                        <input type="text" name="nama_warga_dituju"
                               class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Tanggal Kunjungan</label>

                        <input type="date" name="tanggal_kunjungan"
                               class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Waktu Kunjungan</label>

                        <input type="time" name="waktu_kunjungan"
                               class="form-control" required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit" name="tambah"
                            class="btn btn-success">

                        Simpan Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
