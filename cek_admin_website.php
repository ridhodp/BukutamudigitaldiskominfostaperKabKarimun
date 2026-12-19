<?php
session_start();

// Ambil data dari form login
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Baca data ke database
include 'config/koneksi.php';

// Cek apakah ada user dengan level admin (level 1)
$password_hash = md5($password);
// Prepared statement: input login tidak lagi disisipkan langsung ke query (anti SQL injection).
$stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE username = ? AND paswd = ? AND level = 1");
mysqli_stmt_bind_param($stmt, "ss", $username, $password_hash);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_array($query);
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
