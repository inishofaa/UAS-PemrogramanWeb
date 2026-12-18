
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

$error = "";

// PROSES KIRIM PENGADUAN
if (isset($_POST['kirim'])) {

    $kategori = $_POST['kategori'];
    $isi = trim($_POST['isi_pengaduan']);

    $kategoriDiizinkan = [
        'Infrastruktur',
        'Kebersihan',
        'Keamanan',
        'Pelayanan Desa',
        'Lainnya'
    ];

    if (!in_array($kategori, $kategoriDiizinkan, true)) {
        $error = "Kategori pengaduan tidak valid.";
    } elseif ($isi === "") {
        $error = "Isi pengaduan wajib diisi.";
    } else {

        $namaFile = null;
        $tujuanFile = null;

        // Folder penyimpanan foto pengaduan
        $folderUpload = 'uploads/pengaduan/';

        // PROSES UPLOAD FOTO JIKA ADA
        if (isset($_FILES['lampiran']) &&
            $_FILES['lampiran']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['lampiran']['error'] !== UPLOAD_ERR_OK) {
                $error = "Foto gagal diunggah.";

            } elseif ($_FILES['lampiran']['size'] > 2 * 1024 * 1024) {
                $error = "Ukuran foto maksimal 2 MB.";

            } else {

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['lampiran']['tmp_name']);

                $formatDiizinkan = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png'
                ];

                if (!isset($formatDiizinkan[$mime])) {
                    $error = "Foto harus berformat JPG atau PNG.";

                } elseif (!is_dir($folderUpload)) {
                    $error = "Folder pengaduan tidak ditemukan.";

                } else {

                    $namaFile = bin2hex(random_bytes(16)) .
                        '.' . $formatDiizinkan[$mime];

                    $tujuanFile = $folderUpload . $namaFile;

                    if (!move_uploaded_file(
                        $_FILES['lampiran']['tmp_name'],
                        $tujuanFile
                    )) {
                        $error = "Foto gagal disimpan.";
                    }
                }
            }
        }

        // SIMPAN PENGADUAN KE DATABASE
        if ($error === "") {

            $data = [
                'id_user' => $_SESSION['id_user'],
                'kategori' => $kategori,
                'isi_pengaduan' => $isi,
                'lampiran' => $namaFile
            ];

            try {

                $db->insert('pengaduan', $data);

                header("Location: /DESAKU/route.php?page=pengaduan-tambah&pesan=berhasil");
                exit;

            } catch (Exception $e) {

                // Hapus foto jika penyimpanan database gagal
                if ($tujuanFile && file_exists($tujuanFile)) {
                    unlink($tujuanFile);
                }

                $error = "Pengaduan gagal dikirim. Silakan coba kembali.";
            }
        }
    }
}
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memastikan user sudah login
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: /DESAKU/login.php");
    exit;
}
?>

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
</style>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Pengaduan Masyarakat</h5>
        </div>

        <div class="card-body">
            <?php if ($error !== "") : ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') : ?>
                <div class="alert alert-success">
                    Pengaduan berhasil dikirim!
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <!-- Kategori Pengaduan -->
                <div class="mb-3">
                    <label class="form-label">Kategori Pengaduan</label>

                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Infrastruktur">Infrastruktur</option>
                        <option value="Kebersihan">Kebersihan</option>
                        <option value="Keamanan">Keamanan</option>
                        <option value="Pelayanan Desa">Pelayanan Desa</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <!-- Isi Pengaduan -->
                <div class="mb-3">
                    <label class="form-label">Isi Pengaduan</label>

                    <textarea name="isi_pengaduan"
                              class="form-control"
                              rows="5"
                              placeholder="Tuliskan pengaduan Anda..."
                              required></textarea>
                </div>

                <!-- Lampiran -->
                <div class="mb-3">
                    <label class="form-label">
                        Lampiran Foto (Opsional)
                    </label>

                    <input type="file"
                           name="lampiran"
                           class="form-control"
                           accept=".jpg,.jpeg,.png">

                    <small class="text-muted">
                        Format JPG atau PNG, maksimal 2 MB.
                    </small>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">

                    <button type="submit"
                            name="kirim"
                            class="btn btn-primary">
                        Kirim Pengaduan
                    </button>

                    <a href="/DESAKU/route.php?page=user"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>
</div>
