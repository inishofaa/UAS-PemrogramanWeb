<?php


require_once 'admin/cek_admin.php';
require_once 'config.php';

$db = new Database();

$pesan = "";

// PROSES TAMBAH PENGUMUMAN
if (isset($_POST['tambah'])) {

    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $status = $_POST['status'];

    if ($judul == "" || $isi == "") {

        $pesan = "Judul dan isi wajib diisi!";

    } else {

        $data = [
            'judul' => $judul,
            'isi' => $isi,
            'status' => $status
        ];

        $db->insert('pengumuman', $data);

        header('Location: /DESAKU/route.php?page=admin-pengumuman&pesan=tambah');
        exit;
    }
}


// PROSES EDIT PENGUMUMAN
if (isset($_POST['edit'])) {

    $id = $_POST['id_pengumuman'];
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $status = $_POST['status'];

    if ($judul == "" || $isi == "") {

        $pesan = "Judul dan isi wajib diisi!";

    } else {

        $data = [
            'judul' => $judul,
            'isi' => $isi,
            'status' => $status
        ];

        $db->save(
            'pengumuman',
            $data,
            ['id_pengumuman' => $id]
        );

        header('Location: /DESAKU/route.php?page=admin-pengumuman&pesan=edit');
        exit;
    }
}


// PROSES HAPUS PENGUMUMAN
if (isset($_POST['hapus'])) {

    $id = $_POST['id_pengumuman'];

    $db->del(
        'pengumuman',
        ['id_pengumuman' => $id]
    );

    header('Location: /DESAKU/route.php?page=admin-pengumuman&pesan=hapus');
    exit;
}


// MENGAMBIL DATA PENGUMUMAN
$dataPengumuman = $db->show('pengumuman');


// MENGAMBIL DATA UNTUK EDIT
$dataEdit = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $dataEdit = $db->get(
        'pengumuman',
        ['id_pengumuman' => $id]
    );
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengumuman - INFO DESAKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Pengelolaan Pengumuman</h3>
            
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Daftar Pengumuman
        </div>

        <div class="card-body">
            <!-- PESAN BERHASIL -->
            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php
                    if ($_GET['pesan'] == 'tambah') {
                        echo "Pengumuman berhasil ditambahkan!";
                    } elseif ($_GET['pesan'] == 'edit') {
                        echo "Pengumuman berhasil diperbarui!";
                    } elseif ($_GET['pesan'] == 'hapus') {
                        echo "Pengumuman berhasil dihapus!";
                    }
                    ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            <?php endif; ?>
                
            <div class="mb-3">
                <button type="button"
                        class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambah">

                    + Tambah Pengumuman

                </button>

            </div>

            <!-- TABEL PENGUMUMAN -->
            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Isi Pengumuman</th>
                            <th>Tanggal Dibuat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>
                        <?php if (count($dataPengumuman) > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataPengumuman as $p): ?>

                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= htmlspecialchars($p['judul']) ?>
                                    </td>

                                    <td>
                                        <?= nl2br(htmlspecialchars($p['isi'])) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['tanggal_dibuat']) ?>
                                    </td>

                                    <td>

                                        <?php if ($p['status'] == 'Aktif'): ?>

                                            <span class="badge bg-success">
                                                Aktif
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                Tidak Aktif
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <a href="/DESAKU/route.php?page=admin-pengumuman&edit=<?= $p['id_pengumuman'] ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">

                                            <input type="hidden"
                                                   name="id_pengumuman"
                                                   value="<?= $p['id_pengumuman'] ?>">

                                            <button type="submit"
                                                    name="hapus"
                                                    class="btn btn-danger btn-sm">

                                                Hapus

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="6" class="text-center">
                                    Belum ada data pengumuman.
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


<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Pengumuman
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Judul Pengumuman
                        </label>

                        <input type="text"
                               name="judul"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Isi Pengumuman
                        </label>

                        <textarea name="isi"
                                  class="form-control"
                                  rows="4"
                                  required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="form-select">

                            <option value="Aktif">
                                Aktif
                            </option>

                            <option value="Tidak Aktif">
                                Tidak Aktif
                            </option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            name="tambah"
                            class="btn btn-primary">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- MODAL EDIT -->
<?php if ($dataEdit): ?>

<div class="modal fade show"
     id="modalEdit"
     style="display: block; background: rgba(0,0,0,0.5);"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Pengumuman
                    </h5>

                    <a href="/DESAKU/route.php?page=admin-pengumuman"
                       class="btn-close">
                    </a>

                </div>

                <div class="modal-body">

                    <input type="hidden"
                           name="id_pengumuman"
                           value="<?= htmlspecialchars($dataEdit['id_pengumuman']) ?>">

                    <div class="mb-3">

                        <label class="form-label">
                            Judul Pengumuman
                        </label>

                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="<?= htmlspecialchars($dataEdit['judul']) ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Isi Pengumuman
                        </label>

                        <textarea name="isi"
                                  class="form-control"
                                  rows="4"
                                  required><?= htmlspecialchars($dataEdit['isi']) ?></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select name="status"
                                class="form-select">

                            <option value="Aktif"
                                <?= $dataEdit['status'] == 'Aktif' ? 'selected' : '' ?>>
                                Aktif
                            </option>

                            <option value="Tidak Aktif"
                                <?= $dataEdit['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>
                                Tidak Aktif
                            </option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <a href="/DESAKU/route.php?page=admin-pengumuman"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            name="edit"
                            class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endif; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
