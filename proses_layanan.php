<?php
require_once 'config/keamanan.php';
include 'config/koneksi.php';

// Pemeriksaan session admin website (setelah koneksi.php menyegarkan sesi)
if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

$action = $_POST['action'] ?? '';

if ($action == 'tambah') {
    $nama_bidang = mysqli_real_escape_string($koneksi, $_POST['nama_bidang']);
    $icon = mysqli_real_escape_string($koneksi, $_POST['icon']);
    $icon_color = mysqli_real_escape_string($koneksi, $_POST['icon_color']);
    $daftar_layanan = mysqli_real_escape_string($koneksi, $_POST['daftar_layanan']);
    $urutan = intval($_POST['urutan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "INSERT INTO tb_layanan (nama_bidang, icon, icon_color, daftar_layanan, urutan, status) 
              VALUES ('$nama_bidang', '$icon', '$icon_color', '$daftar_layanan', $urutan, '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: admin_website_layanan.php?success=tambah");
        exit();
    } else {
        header("Location: admin_website_layanan.php?error=1");
        exit();
    }
} elseif ($action == 'edit') {
    $id = intval($_POST['id']);
    $nama_bidang = mysqli_real_escape_string($koneksi, $_POST['nama_bidang']);
    $icon = mysqli_real_escape_string($koneksi, $_POST['icon']);
    $icon_color = mysqli_real_escape_string($koneksi, $_POST['icon_color']);
    $daftar_layanan = mysqli_real_escape_string($koneksi, $_POST['daftar_layanan']);
    $urutan = intval($_POST['urutan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "UPDATE tb_layanan SET nama_bidang = '$nama_bidang', icon = '$icon', icon_color = '$icon_color', 
              daftar_layanan = '$daftar_layanan', urutan = $urutan, status = '$status' WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: admin_website_layanan.php?success=edit");
        exit();
    } else {
        header("Location: admin_website_layanan.php?error=1");
        exit();
    }
} elseif ($action == 'hapus') {
    $id = intval($_POST['id']);

    $query = "DELETE FROM tb_layanan WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: admin_website_layanan.php?success=hapus");
        exit();
    } else {
        header("Location: admin_website_layanan.php?error=1");
        exit();
    }
} else {
    header("Location: admin_website_layanan.php?error=1");
    exit();
}
?>
