<?php
require_once 'config/keamanan.php';
include 'config/koneksi.php';
include_once 'config/functions_konten.php';

// Pemeriksaan session admin website
if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}
wajib_post('admin_website_menu.php');
siapkan_tabel_menu($koneksi);

function kembali($hasil)
{
    header("Location: admin_website_menu.php?$hasil");
    exit();
}

$action = $_POST['action'] ?? '';
$id = (int) ($_POST['id'] ?? 0);

if ($action === 'hapus') {
    db_query($koneksi, 'DELETE FROM tb_menu WHERE id = ?', [$id]);
    kembali('success=hapus');
}

if ($action !== 'tambah' && $action !== 'edit') {
    kembali('error=gagal');
}

$nama_menu = trim($_POST['nama_menu'] ?? '');
$link = trim($_POST['link'] ?? '');
$urutan = (int) ($_POST['urutan'] ?? 0);
$status = ($_POST['status'] ?? '') === 'nonaktif' ? 'nonaktif' : 'aktif';

if ($nama_menu === '' || mb_strlen($nama_menu) > 100) {
    kembali('error=nama');
}
// Hanya #bagian, alamat http(s), atau halaman di situs ini. Skema lain seperti javascript: ditolak.
if (strlen($link) > 255 || !preg_match('~^(#[a-z][\w-]*|https?://[^\s/]\S*|(?!//)[\w./-]+(\?[^\s#]*)?(#[\w-]*)?)$~iD', $link)) {
    kembali('error=link');
}

try {
    if ($action === 'tambah') {
        db_query($koneksi, 'INSERT INTO tb_menu (nama_menu, link, urutan, status) VALUES (?, ?, ?, ?)', [$nama_menu, $link, $urutan, $status]);
    } else {
        db_query($koneksi, 'UPDATE tb_menu SET nama_menu = ?, link = ?, urutan = ?, status = ? WHERE id = ?', [$nama_menu, $link, $urutan, $status, $id]);
    }
} catch (mysqli_sql_exception $e) {
    kembali('error=gagal');
}
kembali("success=$action");
