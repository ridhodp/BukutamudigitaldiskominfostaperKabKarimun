<?php
require_once 'config/keamanan.php';

if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';
include_once 'config/functions_konten.php';

// Cek dan buat tabel tb_galeri jika belum ada
$table_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_galeri'");
if (mysqli_num_rows($table_exists) == 0) {
    $create_table = "CREATE TABLE IF NOT EXISTS `tb_galeri` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `judul` varchar(100) DEFAULT NULL,
        `gambar` varchar(255) NOT NULL,
        `urutan` int(11) DEFAULT 0,
        `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    mysqli_query($koneksi, $create_table);
    
    // Insert data default
    $default_galeri = [
        ['Dokumentasi 1', 'img/dokumentasidiskominfo1.jpeg', 1],
        ['Dokumentasi 2', 'img/dokumentasidiskominfo2.jpeg', 2],
        ['Dokumentasi 3', 'img/dokumentasidiskominfo3.jpeg', 3],
        ['Dokumentasi 4', 'img/dokumentasidiskominfo4.jpeg', 4],
        ['Dokumentasi 5', 'img/dokumentasidiskominfo5.jpeg', 5],
        ['Dokumentasi 6', 'img/dokumentasidiskominfo6.jpeg', 6]
    ];
    foreach ($default_galeri as $g) {
        $judul = mysqli_real_escape_string($koneksi, $g[0]);
        $gambar = mysqli_real_escape_string($koneksi, $g[1]);
        mysqli_query($koneksi, "INSERT INTO tb_galeri (judul, gambar, urutan, status) VALUES ('$judul', '$gambar', {$g[2]}, 'aktif')");
    }
}

// Cek tabel konten untuk judul section
$table_konten = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_konten_website'");
if (mysqli_num_rows($table_konten) == 0) {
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

// Proses simpan judul section
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_section') {
    simpan_konten($koneksi, 'galeri', 'judul_section', $_POST['judul_section'] ?? '');
    simpan_konten($koneksi, 'galeri', 'deskripsi_section', $_POST['deskripsi_section'] ?? '');

    header("Location: admin_website_galeri.php?success=section");
    exit();
}

// Proses tambah gambar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $target_file = simpan_gambar($_FILES['gambar'] ?? null, 'img');
    if ($target_file) {
        db_query($koneksi, "INSERT INTO tb_galeri (judul, gambar, urutan, status) VALUES (?, ?, ?, 'aktif')", [$_POST['judul'] ?? '', $target_file, (int) ($_POST['urutan'] ?? 0)]);
        header("Location: admin_website_galeri.php?success=tambah");
        exit();
    }
    header("Location: admin_website_galeri.php?error=1");
    exit();
}

// Proses edit: judul, urutan, dan gambar bila ada file baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['action'] ?? '') === 'edit') {
    $id = (int) ($_POST['id'] ?? 0);
    if (($_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $target_file = simpan_gambar($_FILES['gambar'], 'img');
        if (!$target_file) {
            header("Location: admin_website_galeri.php?error=1");
            exit();
        }
        db_query($koneksi, 'UPDATE tb_galeri SET gambar = ? WHERE id = ?', [$target_file, $id]);
    }
    db_query($koneksi, 'UPDATE tb_galeri SET judul = ?, urutan = ? WHERE id = ?', [$_POST['judul'] ?? '', (int) ($_POST['urutan'] ?? 0), $id]);
    header("Location: admin_website_galeri.php?success=edit");
    exit();
}

// Proses hapus
if (isset($_POST['hapus'])) {
    $id = intval($_POST['hapus']);
    mysqli_query($koneksi, "DELETE FROM tb_galeri WHERE id = $id");
    header("Location: admin_website_galeri.php?success=hapus");
    exit();
}

// Proses toggle status
if (isset($_POST['toggle'])) {
    $id = intval($_POST['toggle']);
    mysqli_query($koneksi, "UPDATE tb_galeri SET status = IF(status = 'aktif', 'nonaktif', 'aktif') WHERE id = $id");
    header("Location: admin_website_galeri.php?success=update");
    exit();
}

// Ambil data konten section
$query_konten = mysqli_query($koneksi, "SELECT * FROM tb_konten_website WHERE section = 'galeri'");
$konten = [];
while ($row = mysqli_fetch_assoc($query_konten)) {
    $konten[$row['field']] = $row['konten'] ?: $row['judul'];
}

// Ambil data galeri
$query_galeri = mysqli_query($koneksi, "SELECT * FROM tb_galeri ORDER BY urutan ASC");

$judul_halaman = 'Kelola Galeri';
$menu_aktif = 'admin_website_galeri.php';
$panel = 'website';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Kelola Galeri</h1>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah gambar</button>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    Berhasil!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">Gambar gagal diunggah. Gunakan file JPG, PNG, GIF, atau WEBP.</div>
            <?php endif; ?>

            <!-- Edit Judul Section -->
            <div class="card">
                <div class="card-header">
                    <h2>Judul & Deskripsi</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="update_section">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" class="form-control" name="judul_section" value="<?php echo htmlspecialchars($konten['judul_section'] ?? 'Galeri'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Deskripsi</label>
                                <input type="text" class="form-control" name="deskripsi_section" value="<?php echo htmlspecialchars($konten['deskripsi_section'] ?? 'Dokumentasi Kegiatan Diskominfostaper Kabupaten Karimun'); ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>

            <!-- Daftar Gambar -->
            <div class="card">
                <div class="card-header">
                    <h2>Daftar Gambar Galeri</h2>
                </div>
                <div class="card-body">
                    <div class="galeri-grid">
                        <?php while ($galeri = mysqli_fetch_assoc($query_galeri)): ?>
                            <div class="galeri-item">
                                <img src="<?php echo htmlspecialchars($galeri['gambar']); ?>" alt="<?php echo htmlspecialchars($galeri['judul']); ?>" loading="lazy">
                                <h3><?php echo htmlspecialchars($galeri['judul']); ?></h3>
                                <span class="meta"><span class="<?php echo $galeri['status']; ?>"><?php echo ucfirst($galeri['status']); ?></span>, urutan <?php echo $galeri['urutan']; ?></span>
                                <form method="POST" class="row-actions">
                                    <?php echo csrf_field(); ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal" data-foto="<?php echo htmlspecialchars(json_encode($galeri)); ?>">Edit</button>
                                    <button type="submit" name="toggle" value="<?php echo $galeri['id']; ?>" class="btn btn-sm btn-outline-secondary"><?php echo $galeri['status'] == 'aktif' ? 'Sembunyikan' : 'Tampilkan'; ?></button>
                                    <button type="submit" name="hapus" value="<?php echo $galeri['id']; ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Hapus gambar ini?')">Hapus</button>
                                </form>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Gambar Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="tambah">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul/Keterangan</label>
                            <input type="text" class="form-control" name="judul" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" name="gambar" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="1" min="1">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalJudul">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalJudul">Edit Gambar Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="edit_judul">Judul/Keterangan</label>
                            <input type="text" class="form-control" id="edit_judul" name="judul" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="edit_urutan">Urutan</label>
                            <input type="number" class="form-control" id="edit_urutan" name="urutan" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="edit_gambar">Ganti gambar</label>
                            <input type="file" class="form-control" id="edit_gambar" name="gambar" accept="image/*">
                            <small class="text-muted">Kosongkan bila gambarnya tetap.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('editModal').addEventListener('show.bs.modal', function (e) {
            var form = this.querySelector('form');
            var foto = JSON.parse(e.relatedTarget.dataset.foto);
            form.reset();
            ['id', 'judul', 'urutan'].forEach(function (n) { form.elements[n].value = foto[n]; });
        });
    </script>
</body>
</html>
