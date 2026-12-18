
<?php
require_once 'config.php';

$db = new Database();

// Memastikan tabel users masih kosong
$dataUser = $db->show('users');

if (count($dataUser) > 0) {
    die("Akun sudah tersedia. Pembuatan admin pertama ditutup.");
}

// Data akun admin
$username = 'admin';
$password = 'Admindesa123';
$nama = 'Administrator PUSI DESA';

// Hash password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Simpan akun admin
$data = [
    'username' => $username,
    'password' => $passwordHash,
    'nama_lengkap' => $nama,
    'role' => 'admin'
];

$db->insert('users', $data);

echo "Akun admin berhasil dibuat!";
?>
