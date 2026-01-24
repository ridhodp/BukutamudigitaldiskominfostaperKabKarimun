<?php
session_start();

// Pemeriksaan session - bisa dari admin buku tamu atau admin website
if (!isset($_SESSION['username']) && !isset($_SESSION['admin_website'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Cek apakah tabel tb_menu ada, jika belum buat tabel
$table_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_menu'");
if (mysqli_num_rows($table_exists) == 0) {
    // Buat tabel jika belum ada
    $create_table = "CREATE TABLE IF NOT EXISTS `tb_menu` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nama_menu` varchar(100) NOT NULL,
        `link` varchar(255) NOT NULL,
        `urutan` int(11) NOT NULL DEFAULT 0,
        `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    mysqli_query($koneksi, $create_table);
}

$action = $_POST['action'] ?? '';

// Tentukan redirect berdasarkan session
$redirect_page = 'kelola_menu.php'; // Default untuk admin buku tamu
if (isset($_SESSION['admin_website'])) {
    $redirect_page = 'admin_website_menu.php'; // Untuk admin website
}

if ($action == 'tambah') {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $link = mysqli_real_escape_string($koneksi, $_POST['link']);
    $urutan = intval($_POST['urutan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "INSERT INTO tb_menu (nama_menu, link, urutan, status) VALUES ('$nama_menu', '$link', $urutan, '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: $redirect_page?success=tambah");
        exit();
    } else {
        header("Location: $redirect_page?error=" . urlencode("Gagal menambahkan menu: " . mysqli_error($koneksi)));
        exit();
    }
} elseif ($action == 'edit') {
    $id = intval($_POST['id']);
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $link = mysqli_real_escape_string($koneksi, $_POST['link']);
    $urutan = intval($_POST['urutan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "UPDATE tb_menu SET nama_menu = '$nama_menu', link = '$link', urutan = $urutan, status = '$status' WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: $redirect_page?success=edit");
        exit();
    } else {
        header("Location: $redirect_page?error=" . urlencode("Gagal mengubah menu: " . mysqli_error($koneksi)));
        exit();
    }
} elseif ($action == 'hapus') {
    $id = intval($_POST['id']);

    $query = "DELETE FROM tb_menu WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: $redirect_page?success=hapus");
        exit();
    } else {
        header("Location: $redirect_page?error=" . urlencode("Gagal menghapus menu: " . mysqli_error($koneksi)));
        exit();
    }
} else {
    header("Location: $redirect_page?error=" . urlencode("Aksi tidak valid"));
    exit();
}
?>
