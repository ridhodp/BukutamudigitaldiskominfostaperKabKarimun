<?php
require_once 'config/keamanan.php';

// Hapus semua session admin website
unset($_SESSION['admin_website']);
unset($_SESSION['admin_website_username']);
unset($_SESSION['admin_website_nama']);
unset($_SESSION['admin_website_email']);

// Redirect ke halaman login
header("Location: admin_website_login.php");
exit();
?>
