<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Fetch counts from database
include 'config/koneksi.php';
$query_tamu = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah_tamu FROM tb_tamu");
$data_tamu = mysqli_fetch_assoc($query_tamu);
$jumlah_tamu = $data_tamu['jumlah_tamu'];

$query_instansi = mysqli_query($koneksi, "SELECT COUNT(DISTINCT TRIM(instansi)) as jumlah_instansi FROM tb_tamu WHERE TRIM(instansi) != ''");
$data_instansi = mysqli_fetch_assoc($query_instansi);
$jumlah_instansi = $data_instansi['jumlah_instansi'];

// Fetch current user data
$username = $_SESSION['username'];
$user = mysqli_fetch_assoc(db_query($koneksi, 'SELECT * FROM user WHERE username = ?', [$username]));
if ($user) {
    $_SESSION['foto_profil'] = $user['foto_profil'];
} else {
    // Akun sudah dihapus: akhiri sesinya
    header("Location: logout.php");
    exit();
}

$judul_halaman = 'Dashboard';
$menu_aktif = 'dashboard.php';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Dashboard</h1>
                </div>
            </div>

            <div class="stats">
                <a href="data_tamu.php"><span>Data tamu</span><strong><?php echo $jumlah_tamu; ?></strong></a>
                <a href="data_tamu.php"><span>Data instansi</span><strong><?php echo $jumlah_instansi; ?></strong></a>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
