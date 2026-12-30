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

if ($password !== ($_POST['confirm_password'] ?? '')) {
    gagal(3);
}
if (strlen($password) < 8) {
    gagal(5);
}

// Pendaftar baru selalu level 2 (Petugas).
$galat = buat_user($koneksi, $username, $email, $username, $password, 2, $ket);
if ($galat) {
    gagal(['username' => 1, 'email' => 2, 'gagal' => 4][$galat]);
}
header("Location: register.php?success=1");
exit();
