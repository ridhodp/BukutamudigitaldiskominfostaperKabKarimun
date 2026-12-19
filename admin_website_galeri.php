<?php
session_start();

if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';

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
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul_section']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_section']);
    
    $check = mysqli_query($koneksi, "SELECT id FROM tb_konten_website WHERE section = 'galeri' AND field = 'judul_section'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($koneksi, "UPDATE tb_konten_website SET konten = '$judul' WHERE section = 'galeri' AND field = 'judul_section'");
    } else {
        mysqli_query($koneksi, "INSERT INTO tb_konten_website (section, field, konten, status) VALUES ('galeri', 'judul_section', '$judul', 'aktif')");
    }
    
    $check2 = mysqli_query($koneksi, "SELECT id FROM tb_konten_website WHERE section = 'galeri' AND field = 'deskripsi_section'");
    if (mysqli_num_rows($check2) > 0) {
        mysqli_query($koneksi, "UPDATE tb_konten_website SET konten = '$deskripsi' WHERE section = 'galeri' AND field = 'deskripsi_section'");
    } else {
        mysqli_query($koneksi, "INSERT INTO tb_konten_website (section, field, konten, status) VALUES ('galeri', 'deskripsi_section', '$deskripsi', 'aktif')");
    }
    
    header("Location: admin_website_galeri.php?success=section");
    exit();
}

// Proses tambah gambar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $urutan = intval($_POST['urutan']);
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "img/";
        $file_name = time() . "_" . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $file_name;
        // Hanya terima file gambar asli (mencegah upload skrip .php).
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $is_image = in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)
            && getimagesize($_FILES["gambar"]["tmp_name"]) !== false;
        
        if ($is_image && move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            mysqli_query($koneksi, "INSERT INTO tb_galeri (judul, gambar, urutan, status) VALUES ('$judul', '$target_file', $urutan, 'aktif')");
            header("Location: admin_website_galeri.php?success=tambah");
            exit();
        }
    }
    header("Location: admin_website_galeri.php?error=1");
    exit();
}

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM tb_galeri WHERE id = $id");
    header("Location: admin_website_galeri.php?success=hapus");
    exit();
}

// Proses toggle status
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $current = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT status FROM tb_galeri WHERE id = $id"));
    $new_status = $current['status'] == 'aktif' ? 'nonaktif' : 'aktif';
    mysqli_query($koneksi, "UPDATE tb_galeri SET status = '$new_status' WHERE id = $id");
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin Website</title>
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
        .galeri-img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; }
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
                    <li class="nav-item"><a class="nav-link" href="admin_website_profil.php"><i class="fas fa-building me-2"></i>Kelola Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_layanan.php"><i class="fas fa-concierge-bell me-2"></i>Kelola Layanan</a></li>
                    <li class="nav-item"><a class="nav-link active" href="admin_website_galeri.php"><i class="fas fa-images me-2"></i>Kelola Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_kontak.php"><i class="fas fa-phone me-2"></i>Kelola Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="profilweb.php" target="_blank"><i class="fas fa-globe me-2"></i>Lihat Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </nav>

            <main class="col-md-9 col-lg-10 p-4">
                <h2 class="fw-bold mb-4">Kelola Section Galeri</h2>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>Berhasil!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Edit Judul Section -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-heading me-2"></i>Judul & Deskripsi Section</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="update_section">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Judul Section</label>
                                    <input type="text" class="form-control" name="judul_section" value="<?php echo htmlspecialchars($konten['judul_section'] ?? 'Galeri'); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Deskripsi Section</label>
                                    <input type="text" class="form-control" name="deskripsi_section" value="<?php echo htmlspecialchars($konten['deskripsi_section'] ?? 'Dokumentasi Kegiatan Diskominfostaper Kabupaten Karimun'); ?>">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-2"></i>Simpan</button>
                        </form>
                    </div>
                </div>

                <!-- Tambah Gambar -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-images me-2"></i>Daftar Gambar Galeri</h5>
                        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                            <i class="fas fa-plus me-2"></i>Tambah Gambar
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php while ($galeri = mysqli_fetch_assoc($query_galeri)): ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card h-100">
                                        <img src="<?php echo htmlspecialchars($galeri['gambar']); ?>" class="galeri-img card-img-top" alt="<?php echo htmlspecialchars($galeri['judul']); ?>">
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo htmlspecialchars($galeri['judul']); ?></h6>
                                            <span class="badge bg-<?php echo $galeri['status'] == 'aktif' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($galeri['status']); ?></span>
                                            <span class="badge bg-light text-dark">Urutan: <?php echo $galeri['urutan']; ?></span>
                                        </div>
                                        <div class="card-footer">
                                            <a href="?toggle=<?php echo $galeri['id']; ?>" class="btn btn-sm btn-<?php echo $galeri['status'] == 'aktif' ? 'warning' : 'success'; ?>">
                                                <i class="fas fa-<?php echo $galeri['status'] == 'aktif' ? 'eye-slash' : 'eye'; ?>"></i>
                                            </a>
                                            <a href="?hapus=<?php echo $galeri['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus gambar ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Gambar Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="tambah">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul/Keterangan</label>
                            <input type="text" class="form-control" name="judul" required>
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
