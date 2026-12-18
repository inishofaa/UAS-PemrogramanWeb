<?php
// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: /DESAKU/login.php");
    exit;
}

// Memastikan akun memiliki role user
if ($_SESSION['role'] !== 'user') {
    header("Location: /DESAKU/admin/index.php");
    exit;
}

// Memanggil koneksi database
require_once 'config.php';

$db = new Database();

$pesan = "";
$error = "";

// Memeriksa apakah user sudah pernah mendaftar
$pendaftaran = $db->get('warga', [
    'id_user' => $_SESSION['id_user']
]);

// Mengambil daftar RT
$dataRT = $db->sql("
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


// PROSES PENDAFTARAN
if (isset($_POST['daftar']) && !$pendaftaran) {

    $nik = trim($_POST['nik']);

    // Validasi NIK
    if (!preg_match('/^[0-9]{16}$/', $nik)) {

        $error = "NIK harus terdiri dari 16 angka.";

    } elseif (
        !isset($_FILES['lampiran']) ||
        $_FILES['lampiran']['error'] !== UPLOAD_ERR_OK
    ) {

        $error = "Lampiran kartu identitas wajib diunggah.";

    } else {

        $folderUpload = 'uploads/lampiran/';
        $ukuranMaksimal = 2 * 1024 * 1024; // 2 MB

        // Validasi ukuran file
        if ($_FILES['lampiran']['size'] > $ukuranMaksimal) {

            $error = "Ukuran file maksimal 2 MB.";

        } else {

            // Periksa tipe file sebenarnya
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['lampiran']['tmp_name']);

            $formatDiizinkan = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'application/pdf' => 'pdf'
            ];

            if (!isset($formatDiizinkan[$mime])) {

                $error = "Format file harus JPG, PNG, atau PDF.";

            } elseif (!is_dir($folderUpload)) {

                $error = "Folder penyimpanan lampiran tidak ditemukan.";

            } else {

                // Buat nama file acak
                $namaFile = bin2hex(random_bytes(16)) .
                    '.' . $formatDiizinkan[$mime];

                $tujuanFile = $folderUpload . $namaFile;

                // Pindahkan file ke folder uploads
                if (!move_uploaded_file(
                    $_FILES['lampiran']['tmp_name'],
                    $tujuanFile
                )) {

                    $error = "File gagal diunggah.";

                } else {

                    $data = [
                        'id_user' => $_SESSION['id_user'],
                        'nik' => $nik,
                        'nama' => trim($_POST['nama']),
                        'tempat_lahir' => trim($_POST['tempat_lahir']),
                        'tanggal_lahir' => $_POST['tanggal_lahir'],
                        'jenis_kelamin' => $_POST['jenis_kelamin'],
                        'alamat' => trim($_POST['alamat']),
                        'no_hp' => trim($_POST['no_hp']),
                        'id_rt' => $_POST['id_rt'],
                        'lampiran' => $namaFile
                    ];

                    try {

                        $db->insert('warga', $data);

                        header("Location: /DESAKU/route.php?page=pendaftaran&pesan=berhasil");
                        exit;

                    } catch (Exception $e) {

                        // Hapus file jika penyimpanan database gagal
                        if (file_exists($tujuanFile)) {
                            unlink($tujuanFile);
                        }

                        $error = "Pendaftaran gagal. Periksa kembali data yang dimasukkan.";
                    }
                }
            }
        }
    }
}

if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') {
    $pesan = "Pendaftaran berhasil dikirim. Silakan menunggu pemeriksaan admin.";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Warga Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Formulir Pendaftaran Warga Baru</h4>
        </div>

        <div class="card-body">

            <?php if ($pesan != "") { ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($pesan); ?>
                </div>

            <?php } ?>

            <?php if ($error != "") { ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error); ?>
                </div>

            <?php } ?>

            <?php if ($pendaftaran) { ?>

                <div class="alert alert-info">
                    <h5>Pendaftaran Sudah Dilakukan</h5>

                    <p class="mb-1">
                        Nama:
                        <?= htmlspecialchars($pendaftaran['nama']); ?>
                    </p>

                    <p class="mb-0">
                        Status:
                        <strong>
                            <?= htmlspecialchars($pendaftaran['status']); ?>
                        </strong>
                    </p>
                </div>

                <div class="mt-3">
                    <a href="/DESAKU/route.php?page=user" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                

            <?php } else { ?>

                <p class="text-muted">
                    Silakan lengkapi data diri untuk melakukan pendaftaran warga baru.
                </p>

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">NIK</label>

                        <input type="text"
                               name="nik"
                               class="form-control"
                               maxlength="16"
                               pattern="[0-9]{16}"
                               title="NIK harus terdiri dari 16 angka"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tempat Lahir</label>

                        <input type="text"
                               name="tempat_lahir"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>

                        <input type="date"
                               name="tanggal_lahir"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>

                        <select name="jenis_kelamin"
                                class="form-select"
                                required>

                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>

                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>

                        <input type="text"
                               name="no_hp"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Lampiran Kartu Identitas
                        </label>

                        <input type="file"
                               name="lampiran"
                               id="lampiran"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf"
                               required>
                        <small class="text-muted">
                            Format JPG, PNG, atau PDF.
                        </small>
                        <div class="mt-2">
                            <button type="button"
                                    class="btn btn-info btn-sm"
                                    id="lihatFile"
                                    onclick="previewFile()"
                                    disabled>
                               <i class="bi bi-eye"></i> Lihat File
                            </button>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">RT</label>

                        <select name="id_rt"
                                class="form-select"
                                required>

                            <option value="">-- Pilih RT --</option>

                            <?php foreach ($dataRT as $rt) { ?>

                                <option value="<?= $rt['id_rt']; ?>">

                                    <?= htmlspecialchars(
                                        "RT " . $rt['nomor_rt'] .
                                        " / RW " . $rt['nomor_rw'] .
                                        " - " . $rt['nama_dusun']
                                    ); ?>

                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="d-flex gap-2">

                        <button type="submit"
                                name="daftar"
                                class="btn btn-primary">

                            Kirim Pendaftaran

                        </button>

                        <a href="/DESAKU/route.php?page=user"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                    </div>

                </form>

                


            <?php } ?>

        </div>

    </div>

</div>

<script>
function previewFile() {
    const input = document.getElementById('lampiran');

    if (input.files.length > 0) {
        const file = input.files[0];
        const url = URL.createObjectURL(file);

        window.open(url, '_blank');
    }
}

document.getElementById('lampiran').addEventListener('change', function() {
    document.getElementById('lihatFile').disabled =
        this.files.length === 0;
});
</script>

</body>
</html>
