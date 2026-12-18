
<?php

require_once 'config.php';

// Membuat objek Database
$db = new Database();

// Memeriksa apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {

    // Menampung data dari form
    $data = [
        'nik' => $_POST['nik'],
        'nama' => $_POST['nama'],
        'tempat_lahir' => $_POST['tempat_lahir'],
        'tanggal_lahir' => $_POST['tanggal_lahir'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'alamat' => $_POST['alamat'],
        'no_hp' => $_POST['no_hp'],
        'id_rt' => $_POST['id_rt']
    ];

    // Memanggil method insert()
    $hasil = $db->insert('warga', $data);

    if ($hasil == 1) {
        echo "Data warga berhasil ditambahkan!";
    } else {
        echo "Data warga gagal ditambahkan!";
    }
}

?>

<h2>Form Tambah Warga</h2>

<form method="POST">

    <label>NIK</label><br>
    <input type="text" name="nik" maxlength="16" required>
    <br><br>

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>Tempat Lahir</label><br>
    <input type="text" name="tempat_lahir">
    <br><br>

    <label>Tanggal Lahir</label><br>
    <input type="date" name="tanggal_lahir">
    <br><br>

    <label>Jenis Kelamin</label><br>
    <select name="jenis_kelamin">
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat"></textarea>
    <br><br>

    <label>Nomor HP</label><br>
    <input type="text" name="no_hp">
    <br><br>

    <label>ID RT</label><br>
    <input type="number" name="id_rt" required>
    <br><br>

    <button type="submit" name="simpan">Simpan Data</button>

</form>
