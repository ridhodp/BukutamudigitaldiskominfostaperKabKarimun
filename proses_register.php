<?php
require_once 'config/keamanan.php';
wajib_post('register.php');

include 'config/koneksi.php';

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$ket = trim($_POST['ket'] ?? '');
$password = $_POST['password'] ?? '';

function gagal($kode)
{
    header("Location: register.php?error=$kode");
    exit();
}

if ($username === '' || $email === '') {
    gagal(4);
}
if ($password !== ($_POST['confirm_password'] ?? '')) {
    gagal(3);
}
if (strlen($password) < 8) {
    gagal(5);
}
if (mysqli_num_rows(db_query($koneksi, 'SELECT username FROM user WHERE username = ?', [$username])) > 0) {
    gagal(1);
}
if (mysqli_num_rows(db_query($koneksi, 'SELECT username FROM user WHERE email = ?', [$email])) > 0) {
    gagal(2);
}

try {
    // Pendaftar baru selalu level 2 (User). Password diisi oleh simpan_password().
    mysqli_begin_transaction($koneksi);
    db_query($koneksi, "INSERT INTO user (username, email, nama, paswd, level, ket) VALUES (?, ?, ?, '', 2, ?)", [$username, $email, $username, $ket]);
    simpan_password($koneksi, $username, $password);
    mysqli_commit($koneksi);
} catch (mysqli_sql_exception $e) {
    mysqli_rollback($koneksi);
    gagal(4);
}
header("Location: register.php?success=1");
exit();
