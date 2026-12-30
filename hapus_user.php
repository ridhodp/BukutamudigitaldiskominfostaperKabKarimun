<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
wajib_post('data_user.php');

include 'config/koneksi.php';
wajib_admin();

// Akun yang sedang dipakai tidak bisa menghapus dirinya sendiri.
$id = $_POST['id'] ?? '';
if (strcasecmp($id, $_SESSION['username']) === 0) {
    header("Location: data_user.php");
    exit();
}
db_query($koneksi, 'DELETE FROM user WHERE username = ?', [$id]);
header("Location: data_user.php?success=3");
exit();
