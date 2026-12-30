<?php
require_once 'config/keamanan.php';

if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';

// Cek dan buat tabel jika belum ada
$table_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_konten_website'");
if (mysqli_num_rows($table_exists) == 0) {
    $create_table = "CREATE TABLE IF NOT EXISTS `tb_konten_website` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `section` varchar(50) NOT NULL,
        `field` varchar(100) NOT NULL,
        `judul` varchar(255) DEFAULT NULL,
        `konten` text DEFAULT NULL,
        `urutan` int(11) DEFAULT 0,
        `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    mysqli_query($koneksi, $create_table);
}

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fields = ['judul_section', 'deskripsi_section', 'tentang_kami', 'visi', 'misi', 'fungsi_utama'];
    
    foreach ($fields as $field) {
        $value = mysqli_real_escape_string($koneksi, $_POST[$field] ?? '');
        $check = mysqli_query($koneksi, "SELECT id FROM tb_konten_website WHERE section = 'profil' AND field = '$field'");
        
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($koneksi, "UPDATE tb_konten_website SET konten = '$value' WHERE section = 'profil' AND field = '$field'");
        } else {
            mysqli_query($koneksi, "INSERT INTO tb_konten_website (section, field, konten, status) VALUES ('profil', '$field', '$value', 'aktif')");
        }
    }
    
    header("Location: admin_website_profil.php?success=1");
    exit();
}

// Ambil data
$query = mysqli_query($koneksi, "SELECT * FROM tb_konten_website WHERE section = 'profil'");
$konten = [];
while ($row = mysqli_fetch_assoc($query)) {
    if (!$row['konten'] && mb_strlen($row['judul'] ?? '') >= 255) {
        continue; // terpotong batas kolom judul: pakai teks bawaan di formulir
    }
    $konten[$row['field']] = $row['konten'] ?: $row['judul'];
}

$judul_halaman = 'Kelola Profil';
$menu_aktif = 'admin_website_profil.php';
$panel = 'website';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Kelola Profil</h1>
                </div>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    Konten profil berhasil disimpan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>Edit Konten Profil</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Judul Section</label>
                            <input type="text" class="form-control" name="judul_section" value="<?php echo htmlspecialchars($konten['judul_section'] ?? 'Profil Dinas Komunikasi Informatika Statistik dan Persandian'); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Section</label>
                            <textarea class="form-control" name="deskripsi_section" rows="2"><?php echo htmlspecialchars($konten['deskripsi_section'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun adalah instansi pemerintah yang bertugas dalam bidang komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah.'); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tentang Kami</label>
                            <textarea class="form-control" name="tentang_kami" rows="4"><?php echo htmlspecialchars($konten['tentang_kami'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun merupakan unsur pelaksana otonomi daerah yang membantu Bupati dalam melaksanakan urusan pemerintahan daerah di bidang komunikasi dan informatika. Kami berkomitmen untuk memberikan pelayanan prima dalam pengelolaan informasi, komunikasi, statistik, dan keamanan data untuk masyarakat Kabupaten Karimun.'); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Visi</label>
                            <textarea class="form-control" name="visi" rows="2"><?php echo htmlspecialchars($konten['visi'] ?? 'Terwujudnya tata kelola komunikasi, informatika, statistik, dan persandian yang handal untuk mendukung pembangunan daerah yang berkualitas.'); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Misi</label>
                            <textarea class="form-control" name="misi" rows="2"><?php echo htmlspecialchars($konten['misi'] ?? 'Memberikan layanan komunikasi, informatika, statistik, dan persandian yang profesional, inovatif, dan terpercaya untuk kemajuan Kabupaten Karimun.'); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fungsi Utama</label>
                            <textarea class="form-control" name="fungsi_utama" rows="5"><?php echo htmlspecialchars($konten['fungsi_utama'] ?? 'Penyusunan kebijakan teknis komunikasi dan informatika|Pengelolaan sistem informasi pemerintah daerah|Penyediaan data dan informasi statistik|Pengamanan informasi dan persandian|Pengembangan infrastruktur TIK|Layanan komunikasi publik|Koordinasi kegiatan antar perangkat daerah|Pembinaan dan pengawasan teknis'); ?></textarea>
                            <small class="text-muted">Pisahkan setiap fungsi dengan tanda | (contoh: Fungsi 1|Fungsi 2|Fungsi 3)</small>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
