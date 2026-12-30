<?php
require_once 'config/keamanan.php';

// Hapus semua session
session_unset();
session_destroy();

// Arahkan kembali ke index.php
header("Location: login.php");
exit();
?>
