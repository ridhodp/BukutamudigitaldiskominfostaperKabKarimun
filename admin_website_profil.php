<?php
session_start();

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
    $konten[$row['field']] = $row['konten'] ?: $row['judul'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil - Admin Website</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f7fa; }
        .navbar-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar { background: white; min-height: calc(100vh - 60px); box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .nav-link { color: #333; padding: 12px 20px; border-radius: 8px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .card { border: none; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0 !important; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
    </style>
</head>
<body>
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
            <nav class="col-md-3 col-lg-2 sidebar p-3">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="admin_website_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_beranda.php"><i class="fas fa-home me-2"></i>Kelola Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active" href="admin_website_profil.php"><i class="fas fa-building me-2"></i>Kelola Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_layanan.php"><i class="fas fa-concierge-bell me-2"></i>Kelola Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_galeri.php"><i class="fas fa-images me-2"></i>Kelola Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_kontak.php"><i class="fas fa-phone me-2"></i>Kelola Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="profilweb.php" target="_blank"><i class="fas fa-globe me-2"></i>Lihat Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </nav>

            <main class="col-md-9 col-lg-10 p-4">
                <h2 class="fw-bold mb-4">Kelola Section Profil</h2>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>Konten profil berhasil disimpan!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-building me-2"></i>Edit Konten Profil</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Section</label>
                                <input type="text" class="form-control" name="judul_section" value="<?php echo htmlspecialchars($konten['judul_section'] ?? 'Profil Dinas Komunikasi Informatika Statistik dan Persandian'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi Section</label>
                                <textarea class="form-control" name="deskripsi_section" rows="2"><?php echo htmlspecialchars($konten['deskripsi_section'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun adalah instansi pemerintah yang bertugas dalam bidang komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah.'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tentang Kami</label>
                                <textarea class="form-control" name="tentang_kami" rows="4"><?php echo htmlspecialchars($konten['tentang_kami'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun merupakan unsur pelaksana otonomi daerah yang membantu Bupati dalam melaksanakan urusan pemerintahan daerah di bidang komunikasi dan informatika. Kami berkomitmen untuk memberikan pelayanan prima dalam pengelolaan informasi, komunikasi, statistik, dan keamanan data untuk masyarakat Kabupaten Karimun.'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Visi</label>
                                <textarea class="form-control" name="visi" rows="2"><?php echo htmlspecialchars($konten['visi'] ?? 'Terwujudnya tata kelola komunikasi, informatika, statistik, dan persandian yang handal untuk mendukung pembangunan daerah yang berkualitas.'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Misi</label>
                                <textarea class="form-control" name="misi" rows="2"><?php echo htmlspecialchars($konten['misi'] ?? 'Memberikan layanan komunikasi, informatika, statistik, dan persandian yang profesional, inovatif, dan terpercaya untuk kemajuan Kabupaten Karimun.'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Fungsi Utama</label>
                                <textarea class="form-control" name="fungsi_utama" rows="5"><?php echo htmlspecialchars($konten['fungsi_utama'] ?? 'Penyusunan kebijakan teknis komunikasi dan informatika|Pengelolaan sistem informasi pemerintah daerah|Penyediaan data dan informasi statistik|Pengamanan informasi dan persandian|Pengembangan infrastruktur TIK|Layanan komunikasi publik|Koordinasi kegiatan antar perangkat daerah|Pembinaan dan pengawasan teknis'); ?></textarea>
                                <small class="text-muted">Pisahkan setiap fungsi dengan tanda | (contoh: Fungsi 1|Fungsi 2|Fungsi 3)</small>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
