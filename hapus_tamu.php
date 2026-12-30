<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
wajib_post('data_tamu.php');

include 'config/koneksi.php';

db_query($koneksi, 'DELETE FROM tb_tamu WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
header("Location: data_tamu.php?success=3");
exit();
