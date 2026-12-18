
<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['id_user'])) {
    header('Location: /DESAKU/login.php');
    exit;
}

// Memeriksa apakah role adalah admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: /DESAKU/user/index.php');
    exit;
}

?>
