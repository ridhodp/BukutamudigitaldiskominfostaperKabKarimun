<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$judul_halaman = 'Data Master';
$menu_aktif = '';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Data Master</h1>
                </div>
            </div>

            <ul class="link-list">
                <li><a href="data_tamu.php"><strong>Tamu &amp; Instansi</strong><span>Kelola data tamu dan instansi yang berkunjung</span></a></li>
                <li><a href="data_laporan.php"><strong>Laporan</strong><span>Lihat dan cetak laporan kunjungan tamu</span></a></li>
                <?php if ($_SESSION['level'] == 1): ?>
                <li><a href="data_user.php"><strong>User Admin</strong><span>Kelola akun pengguna sistem</span></a></li>
                <?php endif; ?>
            </ul>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
