<?php
session_start();

// Pemeriksaan session admin website
if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan - Admin Website</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f7fa; }
        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .sidebar {
            background: white;
            min-height: calc(100vh - 60px);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .nav-link {
            color: #333;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 15px 20px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .layanan-card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            background: white;
        }
        .icon-preview {
            font-size: 2rem;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="admin_website_dashboard.php">
                <img src="img/diskominfotbk.jpg" alt="Logo" style="height: 40px; margin-right: 10px;">
                Admin Panel Website
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-white"><i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($_SESSION['admin_website_nama']); ?></span>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar p-3">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="admin_website_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_beranda.php"><i class="fas fa-home me-2"></i>Kelola Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_profil.php"><i class="fas fa-building me-2"></i>Kelola Profil</a></li>
                    <li class="nav-item"><a class="nav-link active" href="admin_website_layanan.php"><i class="fas fa-concierge-bell me-2"></i>Kelola Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_galeri.php"><i class="fas fa-images me-2"></i>Kelola Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_kontak.php"><i class="fas fa-phone me-2"></i>Kelola Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="profilweb.php" target="_blank"><i class="fas fa-globe me-2"></i>Lihat Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Kelola Layanan Per Bidang</h2>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahLayananModal">
                        <i class="fas fa-plus me-2"></i>Tambah Bidang Layanan
                    </button>
                </div>

                <?php
                if (isset($_GET['success'])) {
                    $msg = $_GET['success'] == 'tambah' ? 'ditambahkan' : ($_GET['success'] == 'edit' ? 'diubah' : 'dihapus');
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>Layanan berhasil ' . $msg . '!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
                if (isset($_GET['error'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
                ?>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Bidang Layanan</h5>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($query_layanan) > 0): ?>
                            <?php while ($layanan = mysqli_fetch_assoc($query_layanan)): ?>
                                <div class="layanan-card">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="d-flex align-items-center">
                                            <i class="<?php echo htmlspecialchars($layanan['icon']); ?> icon-preview text-<?php echo htmlspecialchars($layanan['icon_color']); ?>"></i>
                                            <div>
                                                <h5 class="mb-1"><?php echo htmlspecialchars($layanan['nama_bidang']); ?></h5>
                                                <span class="badge bg-<?php echo $layanan['status'] == 'aktif' ? 'success' : 'secondary'; ?>">
                                                    <?php echo ucfirst($layanan['status']); ?>
                                                </span>
                                                <span class="badge bg-light text-dark">Urutan: <?php echo $layanan['urutan']; ?></span>
                                            </div>
                                        </div>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-warning" title="Edit" onclick="editLayanan(<?php echo $layanan['id']; ?>, '<?php echo htmlspecialchars($layanan['nama_bidang'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($layanan['icon'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($layanan['icon_color'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($layanan['daftar_layanan'], ENT_QUOTES); ?>', <?php echo $layanan['urutan']; ?>, '<?php echo $layanan['status']; ?>')">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="hapusLayanan(<?php echo $layanan['id']; ?>, '<?php echo htmlspecialchars($layanan['nama_bidang'], ENT_QUOTES); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <hr>
                                    <p class="mb-2"><strong>Daftar Layanan:</strong></p>
                                    <ul class="mb-0">
                                        <?php 
                                        $daftar = explode('|', $layanan['daftar_layanan']);
                                        foreach ($daftar as $item): 
                                        ?>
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
            </main>
        </div>
    </div>

    <!-- Modal Tambah Layanan -->
    <div class="modal fade" id="tambahLayananModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Bidang Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses_layanan.php" method="POST">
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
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
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Bidang Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses_layanan.php" method="POST">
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Update</button>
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
                    <h5 class="modal-title"><i class="fas fa-trash me-2"></i>Hapus Bidang Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses_layanan.php" method="POST">
                    <input type="hidden" name="action" value="hapus">
                    <input type="hidden" name="id" id="hapus_id">
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus bidang <strong id="hapus_nama"></strong>?</p>
                        <p class="text-danger"><small>Perhatian: Tindakan ini tidak dapat dibatalkan!</small></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-2"></i>Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
