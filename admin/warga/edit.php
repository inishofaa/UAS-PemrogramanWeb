
<?php

require_once 'config.php';

$db = new Database();

// ambil ID warga dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// ambil data warga berdasarkan ID
$warga = $db->get('warga', [
    'id_warga' => $id
]);


if (!$warga) {
    die("Data warga tidak ditemukan.");
}

// ambil daftar wilayah RT
$daftarRT = $db->sql("
    SELECT
        rt.id_rt,
        rt.nomor_rt,
        rw.nomor_rw,
        dusun.nama_dusun
    FROM rt
    INNER JOIN rw ON rt.id_rw = rw.id_rw
    INNER JOIN dusun ON rw.id_dusun = dusun.id_dusun
    ORDER BY dusun.nama_dusun, rw.nomor_rw, rt.nomor_rt
");

$pesan = "";

// Proses update ketika tombol ditekan
if (isset($_POST['update'])) {

    $nik = trim($_POST['nik']);

    if (!ctype_digit($nik) || strlen($nik) != 16) {

        $pesan = "NIK harus terdiri dari 16 angka.";

    } else {

        // Menampung perubahan data
        $data = [
            'nik' => $nik,
            'nama' => trim($_POST['nama']),
            'tempat_lahir' => $_POST['tempat_lahir'],
            'tanggal_lahir' => $_POST['tanggal_lahir'] ?: null,
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'alamat' => $_POST['alamat'],
            'no_hp' => $_POST['no_hp'],
            'id_rt' => $_POST['id_rt'],
            'status' => $_POST['status']
        ];

        // Memanggil method save()
        $hasil = $db->save(
            'warga',
            $data,
            ['id_warga' => $id]
        );

        if ($hasil == 1) {
            header("Location: /DESAKU/route.php?page=admin-warga");
            exit;
        } else {
            $pesan = "Data gagal diperbarui.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Warga - PUSIWARGA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-warning p-3">
                    <h4 class="mb-0">Edit Data Warga</h4>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted">
                        Perbarui informasi data warga.
                    </p>

                    <?php if ($pesan != "") : ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesan); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text"
                                   name="nik"
                                   class="form-control"
                                   maxlength="16"
                                   value="<?= htmlspecialchars($_POST['nik'] ?? $warga['nik']); ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? $warga['nama']); ?>"
                                   required>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text"
                                       name="tempat_lahir"
                                       class="form-control"
                                       value="<?= htmlspecialchars($_POST['tempat_lahir'] ?? $warga['tempat_lahir'] ?? ''); ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date"
                                       name="tanggal_lahir"
                                       class="form-control"
                                       value="<?= htmlspecialchars($_POST['tanggal_lahir'] ?? $warga['tanggal_lahir'] ?? ''); ?>">
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>

                            <select name="jenis_kelamin" class="form-select">

                                <option value="Laki-laki"
                                    <?= ($warga['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    <?= ($warga['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>
                                    Perempuan
                                </option>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"><?= htmlspecialchars($_POST['alamat'] ?? $warga['alamat'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="<?= htmlspecialchars($_POST['no_hp'] ?? $warga['no_hp'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Dusun / RW / RT</label>

                            <select name="id_rt" class="form-select" required>

                                <?php foreach ($daftarRT as $rt) : ?>

                                    <option value="<?= $rt['id_rt']; ?>"
                                        <?= ($rt['id_rt'] == $warga['id_rt']) ? 'selected' : ''; ?>>

                                        <?= htmlspecialchars(
                                            $rt['nama_dusun'] .
                                            ' / RW ' . $rt['nomor_rw'] .
                                            ' / RT ' . $rt['nomor_rt']
                                        ); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status Pendaftaran</label>

                            <select name="status" class="form-select">

                                <?php foreach (['Menunggu', 'Disetujui', 'Ditolak'] as $status) : ?>

                                    <option value="<?= $status; ?>"
                                        <?= ($warga['status'] == $status) ? 'selected' : ''; ?>>

                                        <?= $status; ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="/DESAKU/route.php?page=admin-warga" class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit"
                                    name="update"
                                    class="btn btn-warning">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
