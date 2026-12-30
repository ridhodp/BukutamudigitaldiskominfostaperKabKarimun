<?php
require_once 'config/keamanan.php';

// Ambil data dari form login
$user = is_string($_POST['user'] ?? null) ? $_POST['user'] : '';
$pwd = is_string($_POST['pwd'] ?? null) ? $_POST['pwd'] : '';

// Baca data ke database
include 'config/koneksi.php';
if (!boleh_login($koneksi, $user)) {
    header("Location: login.php?error=batas");
    exit();
}
$data = mysqli_fetch_array(db_query($koneksi, 'SELECT * FROM user WHERE username = ?', [$user]));

if (cek_password($koneksi, $data, $pwd)) {
    lupakan_gagal_login($koneksi, $user);
    session_regenerate_id(true);
    $_SESSION['username'] = $data['username'];
    $_SESSION['idsesi'] = session_id();
    $_SESSION['level'] = $data['level'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['ket'] = $data['ket'];
    $_SESSION['email'] = $data['email'];
    $_SESSION['foto_profil'] = $data['foto_profil'];
    // Arahkan ke dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // Arahkan kembali ke index.php dengan pesan error
    header("Location: login.php?error=yes");
    exit();
}
?>