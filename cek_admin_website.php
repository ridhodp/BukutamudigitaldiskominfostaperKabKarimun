<?php
require_once 'config/keamanan.php';

// Ambil data dari form login
$username = is_string($_POST['username'] ?? null) ? $_POST['username'] : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

// Baca data ke database
include 'config/koneksi.php';
if (!boleh_login($koneksi, $username)) {
    header("Location: admin_website_login.php?error=batas");
    exit();
}

// Cek apakah ada user dengan level admin (level 1)
$data = mysqli_fetch_array(db_query($koneksi, 'SELECT * FROM user WHERE username = ? AND level = 1', [$username]));

if (cek_password($koneksi, $data, $password)) {
    lupakan_gagal_login($koneksi, $username);
    session_regenerate_id(true);
    // Set session khusus admin website
    $_SESSION['admin_website'] = true;
    $_SESSION['admin_website_username'] = $username;
    $_SESSION['admin_website_nama'] = $data['nama'];
    $_SESSION['admin_website_email'] = $data['email'];
    
    // Arahkan ke dashboard admin website
    header("Location: admin_website_dashboard.php");
    exit();
} else {
    // Arahkan kembali dengan pesan error
    header("Location: admin_website_login.php?error=yes");
    exit();
}
?>
