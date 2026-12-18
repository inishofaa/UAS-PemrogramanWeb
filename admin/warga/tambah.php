
<?php

require_once 'config.php';

$db = new Database();

$pesan = "";

// Mengambil data RT beserta RW dan Dusun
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

// Proses ketika tombol simpan ditekan
if (isset($_POST['simpan'])) {

    $nik = trim($_POST['nik']);

    // Validasi NIK
    if (!ctype_digit($nik) || strlen($nik) != 16) {

        $pesan = "NIK harus terdiri dari 16 angka.";

    } else {

        // Menampung data dari form
        $data = [
            'nik' => $nik,
            'nama' => trim($_POST['nama']),
            'tempat_lahir' => $_POST['tempat_lahir'],
            'tanggal_lahir' => $_POST['tanggal_lahir'] ?: null,
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'alamat' => $_POST['alamat'],
            'no_hp' => $_POST['no_hp'],
            'id_rt' => $_POST['id_rt']
        ];

        // Memanggil method insert dari class Database
        $hasil = $db->insert('warga', $data);

        if ($hasil == 1) {
            header("Location: /DESAKU/route.php?page=admin-warga");
            exit;
        } else {
            $pesan = "Data gagal disimpan. Pastikan NIK belum terdaftar.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Warga - PUSIWARGA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white p-3">
                    <h4 class="mb-0">Form Pendaftaran Warga</h4>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted">
                        Silakan lengkapi informasi warga berikut.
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
                                   inputmode="numeric"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text"
                                       name="tempat_lahir"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date"
                                       name="tanggal_lahir"
                                       class="form-control">
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>

                            <select name="jenis_kelamin"
                                    class="form-select"
                                    required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Dusun / RW / RT</label>

                            <select name="id_rt"
                                    class="form-select"
                                    required>

                                <option value="">Pilih Wilayah</option>

                                <?php foreach ($daftarRT as $rt) : ?>

                                    <option value="<?= $rt['id_rt']; ?>">
                                        <?= htmlspecialchars(
                                            $rt['nama_dusun'] .
                                            ' / RW ' . $rt['nomor_rw'] .
                                            ' / RT ' . $rt['nomor_rt']
                                        ); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="/DESAKU/route.php?page=admin-warga""
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="reset"
                                    class="btn btn-outline-secondary">
                                Reset
                            </button>

                            <button type="submit"
                                    name="simpan"
                                    class="btn btn-primary">
                                Simpan Data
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
