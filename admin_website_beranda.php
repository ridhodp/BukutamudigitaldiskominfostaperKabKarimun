<?php
require_once 'config/keamanan.php';

if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';
include_once 'config/functions_konten.php';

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

// Proses upload logo
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'upload_logo') {
    $target_file = simpan_gambar($_FILES['logo'] ?? null, 'img');
    if ($target_file) {
        simpan_konten($koneksi, 'general', 'logo', $target_file);
        header("Location: admin_website_beranda.php?success=logo");
        exit();
    }
    header("Location: admin_website_beranda.php?error=logo");
    exit();
}

// Proses ganti foto depan, atau kembali ke foto bawaan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && in_array($_POST['action'] ?? '', ['upload_foto', 'reset_foto'], true)) {
    $target_file = $_POST['action'] === 'reset_foto' ? '' : simpan_gambar($_FILES['foto'] ?? null, 'img');
    if ($target_file === null) {
        header("Location: admin_website_beranda.php?error=foto");
        exit();
    }
    simpan_konten($koneksi, 'beranda', 'foto', $target_file);
    header("Location: admin_website_beranda.php?success=foto");
    exit();
}

// Proses simpan konten
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['action'])) {
    $fields = ['judul_utama', 'deskripsi_utama', 'deskripsi_lengkap', 'tombol_1_text', 'tombol_1_link', 'tombol_2_text', 'tombol_2_link'];
    
    foreach ($fields as $field) {
        simpan_konten($koneksi, 'beranda', $field, $_POST[$field] ?? '');
    }
    
    header("Location: admin_website_beranda.php?success=1");
    exit();
}

// Ambil data konten
$query = mysqli_query($koneksi, "SELECT * FROM tb_konten_website WHERE section = 'beranda'");
$konten = [];
while ($row = mysqli_fetch_assoc($query)) {
    $konten[$row['field']] = $row['konten'] ?: $row['judul'];
}

$foto_depan = foto_depan($konten);

// Ambil logo
$logo_path = 'img/diskominfotbk.jpg'; // default
$query_logo = mysqli_query($koneksi, "SELECT konten FROM tb_konten_website WHERE section = 'general' AND field = 'logo'");
if ($query_logo && mysqli_num_rows($query_logo) > 0) {
    $logo_data = mysqli_fetch_assoc($query_logo);
    if (!empty($logo_data['konten']) && file_exists($logo_data['konten'])) {
        $logo_path = $logo_data['konten'];
    }
}

$judul_halaman = 'Kelola Beranda';
$menu_aktif = 'admin_website_beranda.php';
$panel = 'website';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Kelola Beranda</h1>
                </div>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo ['logo' => 'Logo berhasil diperbarui!', 'foto' => 'Foto depan berhasil diperbarui!'][(string) $_GET['success']] ?? 'Konten beranda berhasil disimpan!'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    Gagal mengunggah <?php echo $_GET['error'] === 'foto' ? 'foto' : 'logo'; ?>. Pastikan file adalah gambar (jpg, png, gif, webp).
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <!-- Card Upload Logo -->
            <div class="card">
                <div class="card-header">
                    <h2>Logo Website</h2>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="upload_logo">
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center mb-3">
                                <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Logo Saat Ini" class="logo-preview">
                                <p class="text-muted mt-2 mb-0"><small>Logo saat ini</small></p>
                            </div>
                            <div class="col-md-9">
                                <div class="mb-3">
                                    <label class="form-label">Unggah logo baru</label>
                                    <input type="file" class="form-control" name="logo" accept="image/*" required>
                                    <small class="text-muted">Format: JPG, PNG, GIF, WEBP. Rekomendasi ukuran: 200x200 pixel</small>
                                </div>
                                <button type="submit" class="btn btn-primary">Unggah logo</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Card Foto Depan -->
            <div class="card">
                <div class="card-header">
                    <h2>Foto Depan</h2>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center mb-3">
                            <img src="<?php echo htmlspecialchars($foto_depan); ?>" alt="Foto depan saat ini" class="foto-preview">
                            <p class="text-muted mt-2 mb-0"><small>Foto saat ini</small></p>
                        </div>
                        <div class="col-md-9">
                            <form method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="upload_foto">
                                <div class="mb-3">
                                    <label class="form-label" for="foto">Unggah foto baru</label>
                                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                                    <small class="text-muted">Tampil di samping judul utama. Format: JPG, PNG, GIF, WEBP, lebar minimal 1000 pixel. Tepi foto bisa terpotong mengikuti ukuran layar.</small>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">Unggah foto</button>
                                    <?php if ($foto_depan !== FOTO_DEPAN_BAWAAN): ?>
                                    <button type="submit" name="action" value="reset_foto" class="btn btn-outline-secondary" formnovalidate>Pakai foto bawaan</button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Konten Beranda -->
            <div class="card">
                <div class="card-header">
                    <h2>Edit Konten Beranda</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Judul Utama</label>
                            <input type="text" class="form-control" name="judul_utama" value="<?php echo htmlspecialchars($konten['judul_utama'] ?? 'Selamat Datang di Diskominfostaper Kabupaten Karimun'); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Utama</label>
                            <input type="text" class="form-control" name="deskripsi_utama" value="<?php echo htmlspecialchars($konten['deskripsi_utama'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun'); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Lengkap</label>
                            <textarea class="form-control" name="deskripsi_lengkap" rows="3"><?php echo htmlspecialchars($konten['deskripsi_lengkap'] ?? 'Menyediakan layanan komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah dan pelayanan masyarakat'); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tombol 1 - Teks</label>
                                <input type="text" class="form-control" name="tombol_1_text" value="<?php echo htmlspecialchars($konten['tombol_1_text'] ?? 'Lihat Layanan'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tombol 1 - Link</label>
                                <input type="text" class="form-control" name="tombol_1_link" value="<?php echo htmlspecialchars($konten['tombol_1_link'] ?? '#layanan'); ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tombol 2 - Teks</label>
                                <input type="text" class="form-control" name="tombol_2_text" value="<?php echo htmlspecialchars($konten['tombol_2_text'] ?? 'Hubungi Kami'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tombol 2 - Link</label>
                                <input type="text" class="form-control" name="tombol_2_link" value="<?php echo htmlspecialchars($konten['tombol_2_link'] ?? '#kontak'); ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
