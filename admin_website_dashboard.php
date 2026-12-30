<?php
require_once 'config/keamanan.php';

if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';
include 'config/functions_konten.php';

/** Semua baris sebuah tabel, atau [] bila tabelnya belum dibuat. */
function isi_tabel($koneksi, $tabel)
{
    if (mysqli_num_rows(mysqli_query($koneksi, "SHOW TABLES LIKE '$tabel'")) == 0) {
        return [];
    }
    return mysqli_fetch_all(mysqli_query($koneksi, "SELECT * FROM $tabel ORDER BY urutan ASC"), MYSQLI_ASSOC);
}
$aktif = fn($baris) => $baris['status'] === 'aktif';

$menu = isi_tabel($koneksi, 'tb_menu');
$layanan = isi_tabel($koneksi, 'tb_layanan');
$galeri = isi_tabel($koneksi, 'tb_galeri');
$beranda = getKontenArray($koneksi, 'beranda');
$kontak = getKontenArray($koneksi, 'kontak');

// Jumlah yang tampil di website, dan yang sedang disembunyikan
$ringkasan = [];
foreach (['Menu' => $menu, 'Bidang layanan' => $layanan, 'Foto galeri' => $galeri] as $nama => $daftar) {
    $tampil = count(array_filter($daftar, $aktif));
    $ringkasan[] = [$nama, $tampil, count($daftar) - $tampil];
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
                <a href="profilweb.php" target="_blank" class="btn btn-primary">Lihat website</a>
            </div>

            <div class="stats">
                <?php foreach ($ringkasan as [$nama, $tampil, $sembunyi]): ?>
                <div>
                    <span><?php echo $nama; ?></span>
                    <strong><?php echo $tampil; ?></strong>
                    <span class="stats-ket"><?php echo $sembunyi ? "$sembunyi disembunyikan" : ($tampil ? 'Semua ditampilkan' : 'Belum ada data'); ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="dash-grid">
                <section class="card">
                    <div class="card-header card-header-link">
                        <h2>Layanan</h2>
                        <a href="admin_website_layanan.php">Kelola layanan</a>
                    </div>
                    <div class="card-body">
                        <?php if (!$layanan): ?>
                            <p class="mb-0">Belum ada bidang layanan.</p>
                        <?php endif; ?>
                        <ul class="daftar">
                            <?php foreach ($layanan as $baris): ?>
                            <li>
                                <span><?php echo htmlspecialchars($baris['nama_bidang']); ?></span>
                                <span class="meta"><?php echo $aktif($baris) ? count(explode('|', $baris['daftar_layanan'])) . ' layanan' : 'Disembunyikan'; ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>

                <section class="card">
                    <div class="card-header card-header-link">
                        <h2>Kontak</h2>
                        <a href="admin_website_kontak.php">Ubah kontak</a>
                    </div>
                    <div class="card-body">
                        <dl class="rincian">
                            <?php foreach (['alamat' => 'Alamat', 'email' => 'Email', 'website' => 'Website', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $kolom => $label): ?>
                            <dt><?php echo $label; ?></dt>
                            <dd><?php echo nl2br(htmlspecialchars(str_replace(['<br>', 'https://', 'http://'], ["\n", '', ''], $kontak[$kolom] ?? '') ?: 'Memakai isi bawaan')); ?></dd>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                </section>
            </div>

            <section class="card">
                <div class="card-header card-header-link">
                    <h2>Galeri</h2>
                    <a href="admin_website_galeri.php">Kelola galeri</a>
                </div>
                <div class="card-body">
                    <?php if (!$galeri): ?>
                        <p class="mb-0">Belum ada foto.</p>
                    <?php endif; ?>
                    <div class="foto-baris">
                        <?php foreach (array_slice(array_filter($galeri, $aktif), 0, 6) as $baris): ?>
                        <img src="<?php echo htmlspecialchars($baris['gambar']); ?>" alt="<?php echo htmlspecialchars($baris['judul']); ?>">
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header card-header-link">
                    <h2>Menu</h2>
                    <a href="admin_website_menu.php">Kelola menu</a>
                </div>
                <div class="card-body">
                    <p class="mb-0"><?php echo htmlspecialchars(implode(', ', array_column(array_filter($menu, $aktif), 'nama_menu')) ?: 'Belum ada menu yang ditampilkan.'); ?></p>
                </div>
            </section>

            <section class="card">
                <div class="card-header card-header-link">
                    <h2>Teks beranda</h2>
                    <a href="admin_website_beranda.php">Ubah beranda</a>
                </div>
                <div class="card-body">
                    <dl class="rincian">
                        <?php foreach (['judul_utama' => 'Judul', 'deskripsi_utama' => 'Subjudul', 'deskripsi_lengkap' => 'Deskripsi'] as $kolom => $label): ?>
                        <dt><?php echo $label; ?></dt>
                        <dd><?php echo htmlspecialchars(($beranda[$kolom] ?? '') ?: 'Memakai isi bawaan'); ?></dd>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </section>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
