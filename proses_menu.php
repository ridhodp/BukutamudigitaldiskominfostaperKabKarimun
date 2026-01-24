<?php
session_start();

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

$action = $_POST['action'] ?? '';

if ($action == 'tambah') {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $link = mysqli_real_escape_string($koneksi, $_POST['link']);
    $urutan = intval($_POST['urutan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "INSERT INTO tb_menu (nama_menu, link, urutan, status) VALUES ('$nama_menu', '$link', $urutan, '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: kelola_menu.php?success=tambah");
        exit();
    } else {
        header("Location: kelola_menu.php?error=" . urlencode("Gagal menambahkan menu: " . mysqli_error($koneksi)));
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
        header("Location: kelola_menu.php?success=edit");
        exit();
    } else {
        header("Location: kelola_menu.php?error=" . urlencode("Gagal mengubah menu: " . mysqli_error($koneksi)));
        exit();
    }
} elseif ($action == 'hapus') {
    $id = intval($_POST['id']);

    $query = "DELETE FROM tb_menu WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: kelola_menu.php?success=hapus");
        exit();
    } else {
        header("Location: kelola_menu.php?error=" . urlencode("Gagal menghapus menu: " . mysqli_error($koneksi)));
        exit();
    }
} else {
    header("Location: kelola_menu.php?error=" . urlencode("Aksi tidak valid"));
    exit();
}
?>
