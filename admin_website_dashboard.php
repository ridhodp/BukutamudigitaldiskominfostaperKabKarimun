<?php
require_once 'config/keamanan.php';

if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';

// Hitung statistik
$total_menu = 0;
$total_layanan = 0;
$total_galeri = 0;

$query_menu = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_menu WHERE status = 'aktif'");
if ($query_menu) {
    $total_menu = mysqli_fetch_assoc($query_menu)['total'];
}

$query_layanan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_layanan WHERE status = 'aktif'");
if ($query_layanan) {
    $total_layanan = mysqli_fetch_assoc($query_layanan)['total'];
}

$query_galeri = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_galeri WHERE status = 'aktif'");
if ($query_galeri) {
    $total_galeri = mysqli_fetch_assoc($query_galeri)['total'];
}

$judul_halaman = 'Dashboard';
$menu_aktif = 'admin_website_dashboard.php';
$panel = 'website';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Dashboard</h1>
                </div>
            </div>

            <div class="stats">
                <div><span>Menu aktif</span><strong><?php echo $total_menu; ?></strong></div>
                <a href="admin_website_layanan.php"><span>Layanan aktif</span><strong><?php echo $total_layanan; ?></strong></a>
                <a href="admin_website_galeri.php"><span>Galeri aktif</span><strong><?php echo $total_galeri; ?></strong></a>
            </div>

            <ul class="link-list">
                <li><a href="admin_website_beranda.php"><strong>Beranda</strong><span>Logo, judul, dan tombol di bagian paling atas</span></a></li>
                <li><a href="admin_website_profil.php"><strong>Profil</strong><span>Tentang dinas, visi, misi, dan fungsi utama</span></a></li>
                <li><a href="admin_website_layanan.php"><strong>Layanan</strong><span>Bidang dan daftar layanannya</span></a></li>
                <li><a href="admin_website_galeri.php"><strong>Galeri</strong><span>Foto dokumentasi kegiatan</span></a></li>
                <li><a href="admin_website_kontak.php"><strong>Kontak</strong><span>Alamat, email, dan media sosial</span></a></li>
            </ul>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
