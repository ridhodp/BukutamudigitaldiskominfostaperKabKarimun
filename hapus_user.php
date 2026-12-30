<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
wajib_admin();
wajib_post('data_user.php');

include 'config/koneksi.php';

// Akun yang sedang dipakai tidak bisa menghapus dirinya sendiri.
$id = $_POST['id'] ?? '';
if (strcasecmp($id, $_SESSION['username']) !== 0) {
    db_query($koneksi, 'DELETE FROM user WHERE username = ?', [$id]);
}
header("Location: data_user.php?success=3");
exit();
