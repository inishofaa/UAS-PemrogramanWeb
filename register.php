
<?php
require_once 'config.php';

$db = new Database();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data dari formulir
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Memeriksa apakah username sudah digunakan
    $cekUser = $db->get('users', [
        'username' => $username
    ]);

    if ($nama_lengkap == "" || $username == "" || $password == "") {

        $pesan = "Semua kolom wajib diisi!";

    } elseif ($cekUser) {

        $pesan = "Username sudah digunakan!";

    } elseif (strlen($password) < 8) {

        $pesan = "Password minimal 8 karakter!";

    } else {

        // Mengamankan password
        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Menyiapkan data akun
        $data = [
            'username' => $username,
            'password' => $passwordHash,
            'nama_lengkap' => $nama_lengkap,
            'role' => 'user'
        ];

        // Menyimpan akun ke database
        $db->insert('users', $data);

        header('Location: login.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi - PUSI DESA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4">
                        Registrasi Akun
                    </h3>

                    <?php if ($pesan != ""): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesan) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="nama_lengkap"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Username
                            </label>

                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   minlength="8"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Daftar
                        </button>

                    </form>

                    <p class="text-center mt-3">
                        Sudah punya akun?
                        <a href="login.php">Login di sini</a>
                    </p>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
