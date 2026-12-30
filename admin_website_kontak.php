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
    $fields = ['judul_section', 'deskripsi_section', 'alamat', 'email', 'website', 'instagram', 'youtube'];
    
    foreach ($fields as $field) {
        $value = mysqli_real_escape_string($koneksi, $_POST[$field] ?? '');
        $check = mysqli_query($koneksi, "SELECT id FROM tb_konten_website WHERE section = 'kontak' AND field = '$field'");
        
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($koneksi, "UPDATE tb_konten_website SET konten = '$value' WHERE section = 'kontak' AND field = '$field'");
        } else {
            mysqli_query($koneksi, "INSERT INTO tb_konten_website (section, field, konten, status) VALUES ('kontak', '$field', '$value', 'aktif')");
        }
    }
    
    header("Location: admin_website_kontak.php?success=1");
    exit();
}

// Ambil data
$query = mysqli_query($koneksi, "SELECT * FROM tb_konten_website WHERE section = 'kontak'");
$konten = [];
while ($row = mysqli_fetch_assoc($query)) {
    $konten[$row['field']] = $row['konten'] ?: $row['judul'];
}

$judul_halaman = 'Kelola Kontak';
$menu_aktif = 'admin_website_kontak.php';
$panel = 'website';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Kelola Kontak</h1>
                </div>
            </div>

                            <?php if (isset($_GET['success'])): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    Konten kontak berhasil disimpan!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                                </div>
                            <?php endif; ?>

                            <div class="card">
                                <div class="card-header">
                                    <h2>Edit Konten Kontak</h2>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Judul Section</label>
                                                <input type="text" class="form-control" name="judul_section" value="<?php echo htmlspecialchars($konten['judul_section'] ?? 'Informasi Kontak'); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Deskripsi Section</label>
                                                <input type="text" class="form-control" name="deskripsi_section" value="<?php echo htmlspecialchars($konten['deskripsi_section'] ?? 'Hubungi kami untuk informasi lebih lanjut'); ?>">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Alamat Kantor</label>
                                            <textarea class="form-control" name="alamat" rows="3"><?php echo htmlspecialchars($konten['alamat'] ?? 'Jl. Jend. Sudirman, Poros RT 004 RW 001
            Kelurahan Darussaalam, Kecamatan Meral Barat, Kabupaten Karimun
            Provinsi Kepulauan Riau'); ?></textarea>
                                            <small class="text-muted">Gunakan Enter untuk baris baru</small>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($konten['email'] ?? 'diskominfostaper@karimunkab.go.id'); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Website</label>
                                                <input type="url" class="form-control" name="website" value="<?php echo htmlspecialchars($konten['website'] ?? 'https://diskominfostaper.karimunkab.go.id'); ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label"><i class="fab fa-instagram me-2"></i>Instagram URL</label>
                                                <input type="url" class="form-control" name="instagram" value="<?php echo htmlspecialchars($konten['instagram'] ?? 'https://www.instagram.com/diskominfo_karimun/'); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label"><i class="fab fa-youtube me-2"></i>YouTube URL</label>
                                                <input type="url" class="form-control" name="youtube" value="<?php echo htmlspecialchars($konten['youtube'] ?? 'https://www.youtube.com/@DiskominfoKarimun'); ?>">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                                    </form>
                                </div>
                            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
