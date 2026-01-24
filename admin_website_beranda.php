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

// Proses upload logo
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'upload_logo') {
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $target_dir = "img/";
        $file_ext = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $new_filename = "logo_website." . $file_ext;
            $target_file = $target_dir . $new_filename;
            
            // Hapus logo lama jika ada
            $old_logo = glob($target_dir . "logo_website.*");
            foreach ($old_logo as $file) {
                if (file_exists($file)) unlink($file);
            }
            
            if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
                // Simpan path logo di database
                $check = mysqli_query($koneksi, "SELECT id FROM tb_konten_website WHERE section = 'general' AND field = 'logo'");
                if (mysqli_num_rows($check) > 0) {
                    mysqli_query($koneksi, "UPDATE tb_konten_website SET konten = '$target_file' WHERE section = 'general' AND field = 'logo'");
                } else {
                    mysqli_query($koneksi, "INSERT INTO tb_konten_website (section, field, konten, status) VALUES ('general', 'logo', '$target_file', 'aktif')");
                }
                header("Location: admin_website_beranda.php?success=logo");
                exit();
            }
        }
    }
    header("Location: admin_website_beranda.php?error=logo");
    exit();
}

// Proses simpan konten
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (!isset($_POST['action']) || $_POST['action'] != 'upload_logo')) {
    $fields = ['judul_utama', 'deskripsi_utama', 'deskripsi_lengkap', 'tombol_1_text', 'tombol_1_link', 'tombol_2_text', 'tombol_2_link'];
    
    foreach ($fields as $field) {
        $value = mysqli_real_escape_string($koneksi, $_POST[$field] ?? '');
        $check = mysqli_query($koneksi, "SELECT id FROM tb_konten_website WHERE section = 'beranda' AND field = '$field'");
        
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($koneksi, "UPDATE tb_konten_website SET konten = '$value' WHERE section = 'beranda' AND field = '$field'");
        } else {
            mysqli_query($koneksi, "INSERT INTO tb_konten_website (section, field, konten, status) VALUES ('beranda', '$field', '$value', 'aktif')");
        }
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

// Ambil logo
$logo_path = 'img/diskominfotbk.jpg'; // default
$query_logo = mysqli_query($koneksi, "SELECT konten FROM tb_konten_website WHERE section = 'general' AND field = 'logo'");
if ($query_logo && mysqli_num_rows($query_logo) > 0) {
    $logo_data = mysqli_fetch_assoc($query_logo);
    if (!empty($logo_data['konten']) && file_exists($logo_data['konten'])) {
        $logo_path = $logo_data['konten'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Beranda - Admin Website</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f7fa; }
        .navbar-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar { background: white; min-height: calc(100vh - 60px); box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .nav-link { color: #333; padding: 12px 20px; border-radius: 8px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .card { border: none; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0 !important; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .logo-preview { max-width: 150px; max-height: 150px; border-radius: 10px; border: 3px solid #667eea; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="admin_website_dashboard.php">
                <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Logo" style="height: 40px; margin-right: 10px;">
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
                    <li class="nav-item"><a class="nav-link active" href="admin_website_beranda.php"><i class="fas fa-home me-2"></i>Kelola Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_profil.php"><i class="fas fa-building me-2"></i>Kelola Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_layanan.php"><i class="fas fa-concierge-bell me-2"></i>Kelola Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_galeri.php"><i class="fas fa-images me-2"></i>Kelola Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_kontak.php"><i class="fas fa-phone me-2"></i>Kelola Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="profilweb.php" target="_blank"><i class="fas fa-globe me-2"></i>Lihat Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </nav>

            <main class="col-md-9 col-lg-10 p-4">
                <h2 class="fw-bold mb-4">Kelola Section Beranda</h2>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $_GET['success'] == 'logo' ? 'Logo berhasil diupdate!' : 'Konten beranda berhasil disimpan!'; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>Gagal mengupload logo. Pastikan file adalah gambar (jpg, png, gif, webp).
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Card Upload Logo -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Logo Website</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="upload_logo">
                            <div class="row align-items-center">
                                <div class="col-md-3 text-center mb-3">
                                    <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Logo Saat Ini" class="logo-preview">
                                    <p class="text-muted mt-2 mb-0"><small>Logo saat ini</small></p>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Upload Logo Baru</label>
                                        <input type="file" class="form-control" name="logo" accept="image/*" required>
                                        <small class="text-muted">Format: JPG, PNG, GIF, WEBP. Rekomendasi ukuran: 200x200 pixel</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-2"></i>Upload Logo</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Card Konten Beranda -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-home me-2"></i>Edit Konten Beranda (Hero Section)</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Utama</label>
                                <input type="text" class="form-control" name="judul_utama" value="<?php echo htmlspecialchars($konten['judul_utama'] ?? 'Selamat Datang di Diskominfostaper Kabupaten Karimun'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi Utama</label>
                                <input type="text" class="form-control" name="deskripsi_utama" value="<?php echo htmlspecialchars($konten['deskripsi_utama'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi Lengkap</label>
                                <textarea class="form-control" name="deskripsi_lengkap" rows="3"><?php echo htmlspecialchars($konten['deskripsi_lengkap'] ?? 'Menyediakan layanan komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah dan pelayanan masyarakat'); ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tombol 1 - Text</label>
                                    <input type="text" class="form-control" name="tombol_1_text" value="<?php echo htmlspecialchars($konten['tombol_1_text'] ?? 'Lihat Layanan'); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tombol 1 - Link</label>
                                    <input type="text" class="form-control" name="tombol_1_link" value="<?php echo htmlspecialchars($konten['tombol_1_link'] ?? '#layanan'); ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tombol 2 - Text</label>
                                    <input type="text" class="form-control" name="tombol_2_text" value="<?php echo htmlspecialchars($konten['tombol_2_text'] ?? 'Hubungi Kami'); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tombol 2 - Link</label>
                                    <input type="text" class="form-control" name="tombol_2_link" value="<?php echo htmlspecialchars($konten['tombol_2_link'] ?? '#kontak'); ?>">
                                </div>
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
