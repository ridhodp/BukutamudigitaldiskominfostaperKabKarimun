<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Ambil data user yang sedang login
$username = $_SESSION['username'];
$user = mysqli_fetch_assoc(db_query($koneksi, 'SELECT * FROM user WHERE username = ?', [$username]));
if ($user) {
    $_SESSION['foto_profil'] = $user['foto_profil'];
} else {
    // Akun sudah dihapus: akhiri sesinya
    header("Location: logout.php");
    exit();
}

// Ringkasan kunjungan. Tanggal di masa depan (salah ketik) tidak ikut dihitung di grafik.
$ringkasan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COUNT(*) AS total,
    COUNT(DISTINCT NULLIF(TRIM(instansi), '')) AS instansi,
    COALESCE(SUM(tanggal = CURDATE()), 0) AS hari_ini,
    MAX(IF(tanggal <= CURDATE(), tanggal, NULL)) AS terakhir
    FROM tb_tamu"));

// Enam bulan sampai bulan kunjungan terakhir; bulan tanpa tamu tetap tampil dengan nilai 0.
$nama_bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$bulan_akhir = new DateTime(substr($ringkasan['terakhir'] ?? date('Y-m-d'), 0, 7) . '-01');
$per_bulan = [];
for ($i = 5; $i >= 0; $i--) {
    $per_bulan[(clone $bulan_akhir)->modify("-$i month")->format('Y-m')] = 0;
}
$hasil = db_query($koneksi, "SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, COUNT(*) AS jumlah FROM tb_tamu WHERE tanggal >= ? AND tanggal <= CURDATE() GROUP BY bulan", [array_key_first($per_bulan) . '-01']);
while ($baris = mysqli_fetch_assoc($hasil)) {
    $per_bulan[$baris['bulan']] = (int) $baris['jumlah'];
}
$maks_bulan = max(1, max($per_bulan));

function label_bulan($bulan, $nama_bulan)
{
    return $nama_bulan[(int) substr($bulan, 5, 2) - 1] . ' ' . substr($bulan, 0, 4);
}
$bulan_terakhir = array_key_last($per_bulan);
$label_terakhir = $bulan_terakhir === date('Y-m') ? 'Tamu bulan ini' : 'Tamu ' . label_bulan($bulan_terakhir, $nama_bulan);

$per_bidang = mysqli_fetch_all(mysqli_query($koneksi, "SELECT bidang, COUNT(*) AS jumlah FROM tb_tamu WHERE bidang != '' GROUP BY bidang ORDER BY jumlah DESC, bidang"), MYSQLI_ASSOC);
$maks_bidang = max([1, ...array_map('intval', array_column($per_bidang, 'jumlah'))]);

$tamu_terbaru = mysqli_fetch_all(mysqli_query($koneksi, 'SELECT * FROM tb_tamu ORDER BY tanggal DESC, id DESC LIMIT 5'), MYSQLI_ASSOC);

$judul_halaman = 'Dashboard';
$menu_aktif = 'dashboard.php';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Dashboard</h1>
                </div>
                <a href="tambah_tamu.php" class="btn btn-primary">Tambah tamu</a>
            </div>

            <div class="stats">
                <div><span>Tamu hari ini</span><strong><?php echo $ringkasan['hari_ini']; ?></strong></div>
                <div><span><?php echo $label_terakhir; ?></span><strong><?php echo $per_bulan[$bulan_terakhir]; ?></strong></div>
                <div><span>Total tamu</span><strong><?php echo $ringkasan['total']; ?></strong></div>
                <div><span>Instansi</span><strong><?php echo $ringkasan['instansi']; ?></strong></div>
            </div>

            <div class="dash-grid">
                <section class="card">
                    <div class="card-header"><h2>Tamu per bulan</h2></div>
                    <div class="card-body">
                        <ol class="kolom">
                            <?php foreach ($per_bulan as $bulan => $jumlah): $label = label_bulan($bulan, $nama_bulan); ?>
                            <li>
                                <a href="data_laporan.php?type=bulan&amp;bulan=<?php echo $bulan; ?>&amp;bidang=" title="Buka laporan <?php echo $label; ?>" aria-label="<?php echo "$label: $jumlah tamu, buka laporan"; ?>">
                                    <span class="kolom-area"><b><?php echo $jumlah; ?></b><i style="height: <?php echo round($jumlah / $maks_bulan * 86, 1); ?>%"></i></span>
                                    <span class="kolom-label"><?php echo str_replace(' ', '<br>', $label); ?></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </section>

                <section class="card">
                    <div class="card-header"><h2>Bidang yang dituju</h2></div>
                    <div class="card-body">
                        <?php if (!$per_bidang): ?>
                            <p class="mb-0">Belum ada data.</p>
                        <?php endif; ?>
                        <ul class="batang">
                            <?php foreach ($per_bidang as $baris): ?>
                            <li>
                                <span><?php echo htmlspecialchars(preg_replace('/^Bidang\s+/', '', $baris['bidang'])); ?></span>
                                <b><?php echo $baris['jumlah']; ?></b>
                                <i style="width: <?php echo round($baris['jumlah'] / $maks_bidang * 100, 1); ?>%"></i>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>
            </div>

            <section class="card">
                <div class="card-header card-header-link">
                    <h2>Tamu terbaru</h2>
                    <a href="data_tamu.php">Lihat semua</a>
                </div>
                <div class="card-body">
                    <?php if (!$tamu_terbaru): ?>
                        <p class="mb-0">Belum ada tamu yang dicatat.</p>
                    <?php else: ?>
                    <table class="table table-stack table-akhir">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Instansi</th>
                                <th>Keperluan</th>
                                <th>Bidang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tamu_terbaru as $tamu): ?>
                            <tr>
                                <td class="nowrap" data-label="Tanggal"><?php echo (int) substr($tamu['tanggal'], 8, 2) . ' ' . label_bulan($tamu['tanggal'], $nama_bulan); ?></td>
                                <td data-label="Nama"><?php echo htmlspecialchars($tamu['nama']); ?></td>
                                <td data-label="Instansi"><?php echo htmlspecialchars($tamu['instansi']); ?></td>
                                <td data-label="Keperluan"><?php echo htmlspecialchars($tamu['tujuan']); ?></td>
                                <td data-label="Bidang"><?php echo htmlspecialchars($tamu['bidang']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </section>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
