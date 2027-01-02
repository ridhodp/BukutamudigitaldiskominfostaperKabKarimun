<?php
require_once 'config/keamanan.php';

// Pemeriksaan session admin website
if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';
include_once 'config/functions_konten.php';

// Simpan judul & deskripsi bagian layanan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['action'] ?? '') === 'update_section') {
    simpan_konten($koneksi, 'layanan', 'judul_section', trim($_POST['judul_section'] ?? ''));
    simpan_konten($koneksi, 'layanan', 'deskripsi_section', trim($_POST['deskripsi_section'] ?? ''));
    header("Location: admin_website_layanan.php?success=section");
    exit();
}
$konten = getKontenArray($koneksi, 'layanan');

// Cek apakah tabel tb_layanan ada, jika belum buat tabel
$table_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_layanan'");
if (mysqli_num_rows($table_exists) == 0) {
    // Buat tabel jika belum ada
    $create_table = "CREATE TABLE IF NOT EXISTS `tb_layanan` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nama_bidang` varchar(100) NOT NULL,
        `icon` varchar(50) NOT NULL DEFAULT 'fas fa-building',
        `icon_color` varchar(20) NOT NULL DEFAULT 'primary',
        `daftar_layanan` text NOT NULL,
        `urutan` int(11) NOT NULL DEFAULT 0,
        `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    mysqli_query($koneksi, $create_table);
    
    // Insert data default
    $default_layanan = [
        ['Bidang Sekretariat & Umum', 'fas fa-building', 'primary', 'Administrasi dan Tata Usaha|Manajemen Kepegawaian|Pengelolaan Keuangan|Pengelolaan Aset dan Barang|Layanan Umum dan Protokol', 1],
        ['Bidang Pengelolaan & Layanan Informasi Publik', 'fas fa-info-circle', 'info', 'Pengelolaan Informasi Publik|Layanan Informasi dan Dokumentasi|Pengarsipan dan Klasifikasi Dokumen|Layanan Permintaan Informasi Publik|Pengembangan Sistem Informasi', 2],
        ['Bidang Komunikasi Publik dan Kehumasan', 'fas fa-bullhorn', 'warning', 'Komunikasi Publik dan Media Relations|Pengembangan Konten dan Publikasi|Manajemen Media Sosial|Event dan Konferensi Pers|Hubungan Masyarakat', 3],
        ['Bidang TIK', 'fas fa-laptop', 'danger', 'Pengembangan Sistem Informasi|Manajemen Data dan Basis Data|Pengembangan Aplikasi|Infrastruktur Teknologi Informasi|Pelatihan dan Edukasi Digital|Dukungan Teknologi untuk Pemerintah', 4],
        ['Bidang Statistik & Persandian', 'fas fa-chart-line', 'secondary', 'Penyusunan Data Statistik Daerah|Analisis Data untuk Perencanaan|Publikasi Statistik|Konsultasi Statistik|Keamanan Informasi dan Data|Enkripsi dan Dekripsi Data|Perlindungan Rahasia Negara|Audit Keamanan Sistem|Konsultasi TTE|Manajemen Risiko Informasi', 5]
    ];
    
    foreach ($default_layanan as $data) {
        $nama = mysqli_real_escape_string($koneksi, $data[0]);
        $icon = mysqli_real_escape_string($koneksi, $data[1]);
        $color = mysqli_real_escape_string($koneksi, $data[2]);
        $daftar = mysqli_real_escape_string($koneksi, $data[3]);
        $urutan = intval($data[4]);
        
        $insert = "INSERT INTO tb_layanan (nama_bidang, icon, icon_color, daftar_layanan, urutan, status) 
                   VALUES ('$nama', '$icon', '$color', '$daftar', $urutan, 'aktif')";
        mysqli_query($koneksi, $insert);
    }
}

// Ambil data layanan
$query_layanan = mysqli_query($koneksi, "SELECT * FROM tb_layanan ORDER BY urutan ASC");

$judul_halaman = 'Kelola Layanan';
$menu_aktif = 'admin_website_layanan.php';
$panel = 'website';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Kelola Layanan</h1>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahLayananModal">Tambah bidang</button>
            </div>

            <?php
            if (isset($_GET['success'])) {
                $msg = ['tambah' => 'Layanan berhasil ditambahkan!', 'edit' => 'Layanan berhasil diubah!', 'hapus' => 'Layanan berhasil dihapus!', 'section' => 'Judul dan deskripsi berhasil disimpan!'][(string) $_GET['success']] ?? 'Berhasil disimpan!';
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        ' . $msg . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            if (isset($_GET['error'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Terjadi kesalahan!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            ?>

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
                                <label class="form-label" for="judul_section">Judul</label>
                                <input type="text" class="form-control" id="judul_section" name="judul_section" value="<?php echo htmlspecialchars($konten['judul_section'] ?? 'Layanan Yang Diberikan'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="deskripsi_section">Deskripsi</label>
                                <input type="text" class="form-control" id="deskripsi_section" name="deskripsi_section" value="<?php echo htmlspecialchars($konten['deskripsi_section'] ?? 'Layanan yang kami berikan untuk masyarakat dan instansi berdasarkan bidang'); ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Daftar Bidang Layanan</h2>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($query_layanan) > 0): ?>
                        <?php while ($layanan = mysqli_fetch_assoc($query_layanan)): ?>
                            <div class="layanan-item">
                                <div class="item-head">
                                    <div>
                                        <h3><?php echo htmlspecialchars($layanan['nama_bidang']); ?></h3>
                                        <span class="meta"><span class="<?php echo $layanan['status']; ?>"><?php echo ucfirst($layanan['status']); ?></span>, urutan <?php echo $layanan['urutan']; ?></span>
                                    </div>
                                    <div class="row-actions">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit" onclick="editLayanan(<?php echo $layanan['id']; ?>, <?php echo htmlspecialchars(json_encode($layanan['nama_bidang']), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($layanan['icon']), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($layanan['icon_color']), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($layanan['daftar_layanan']), ENT_QUOTES); ?>, <?php echo $layanan['urutan']; ?>, '<?php echo $layanan['status']; ?>')"><i class="fas fa-pen" aria-hidden="true"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus" onclick="hapusLayanan(<?php echo $layanan['id']; ?>, <?php echo htmlspecialchars(json_encode($layanan['nama_bidang']), ENT_QUOTES); ?>)"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                    </div>
                                </div>
                                <ul>
                                    <?php foreach (explode('|', $layanan['daftar_layanan']) as $item): ?>
                                        <li><?php echo htmlspecialchars(trim($item)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center text-muted">Belum ada data layanan.</p>
                    <?php endif; ?>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>

    <!-- Modal Tambah Layanan -->
    <div class="modal fade" id="tambahLayananModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bidang Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="proses_layanan.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="tambah">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Bidang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_bidang" required placeholder="Contoh: Bidang TIK">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Icon (Font Awesome) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="icon" required value="fas fa-building" placeholder="fas fa-building">
                                <small class="text-muted">Contoh: fas fa-building, fas fa-laptop, fas fa-chart-line</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Warna Icon <span class="text-danger">*</span></label>
                                <select class="form-select" name="icon_color" required>
                                    <option value="primary">Biru (Primary)</option>
                                    <option value="info">Cyan (Info)</option>
                                    <option value="success">Hijau (Success)</option>
                                    <option value="warning">Kuning (Warning)</option>
                                    <option value="danger">Merah (Danger)</option>
                                    <option value="secondary">Abu-abu (Secondary)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Daftar Layanan <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="daftar_layanan" rows="5" required placeholder="Pisahkan setiap layanan dengan tanda |"></textarea>
                            <small class="text-muted">Contoh: Layanan 1|Layanan 2|Layanan 3</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Urutan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="urutan" required min="1" value="1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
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

    <!-- Modal Edit Layanan -->
    <div class="modal fade" id="editLayananModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bidang Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="proses_layanan.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Bidang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_bidang" id="edit_nama_bidang" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Icon (Font Awesome) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="icon" id="edit_icon" required>
                                <small class="text-muted">Contoh: fas fa-building, fas fa-laptop</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Warna Icon <span class="text-danger">*</span></label>
                                <select class="form-select" name="icon_color" id="edit_icon_color" required>
                                    <option value="primary">Biru (Primary)</option>
                                    <option value="info">Cyan (Info)</option>
                                    <option value="success">Hijau (Success)</option>
                                    <option value="warning">Kuning (Warning)</option>
                                    <option value="danger">Merah (Danger)</option>
                                    <option value="secondary">Abu-abu (Secondary)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Daftar Layanan <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="daftar_layanan" id="edit_daftar_layanan" rows="5" required></textarea>
                            <small class="text-muted">Pisahkan setiap layanan dengan tanda |</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Urutan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="urutan" id="edit_urutan" required min="1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" id="edit_status" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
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

    <!-- Modal Hapus Layanan -->
    <div class="modal fade" id="hapusLayananModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Bidang Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="proses_layanan.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="hapus">
                    <input type="hidden" name="id" id="hapus_id">
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus bidang <strong id="hapus_nama"></strong>?</p>
                        <p class="text-danger"><small>Perhatian: Tindakan ini tidak dapat dibatalkan!</small></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editLayanan(id, nama, icon, color, daftar, urutan, status) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama_bidang').value = nama;
            document.getElementById('edit_icon').value = icon;
            document.getElementById('edit_icon_color').value = color;
            document.getElementById('edit_daftar_layanan').value = daftar;
            document.getElementById('edit_urutan').value = urutan;
            document.getElementById('edit_status').value = status;
            var modal = new bootstrap.Modal(document.getElementById('editLayananModal'));
            modal.show();
        }

        function hapusLayanan(id, nama) {
            document.getElementById('hapus_id').value = id;
            document.getElementById('hapus_nama').textContent = nama;
            var modal = new bootstrap.Modal(document.getElementById('hapusLayananModal'));
            modal.show();
        }
    </script>
</body>
</html>
