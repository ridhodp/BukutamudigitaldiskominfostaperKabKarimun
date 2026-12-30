<?php
include_once 'config/koneksi.php';

// Paksa HTTPS (bisa dimatikan dengan FORCE_HTTPS=0 di .env, mis. sebelum SSL hosting aktif).
// Header X-Forwarded-Proto ikut dicek supaya tidak redirect tanpa henti di balik proxy.
$is_https = (($_SERVER['HTTPS'] ?? '') === 'on')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['SERVER_PORT'] ?? '') == 443);
if (env_value(['FORCE_HTTPS'], '1') !== '0' && !$is_https) {
    header("Location: https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit();
}

// Halaman depan sama dengan profilweb.php (isinya dikelola dari Admin Website).
include 'profilweb.php';
