<?php
session_start();

if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';

// Hitung statistik
$total_menu = 0;
$total_layanan = 0;
$total_galeri = 0;

$query_menu = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_menu WHERE status = 'aktif'");
if ($query_menu) {
    $total_menu = mysqli_fetch_assoc($query_menu)['total'];
}

$query_layanan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_layanan WHERE status = 'aktif'");
if ($query_layanan) {
    $total_layanan = mysqli_fetch_assoc($query_layanan)['total'];
}

$query_galeri = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_galeri WHERE status = 'aktif'");
if ($query_galeri) {
    $total_galeri = mysqli_fetch_assoc($query_galeri)['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Website</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-icon {
            font-size: 3rem;
            opacity: 0.8;
        }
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
                    <li class="nav-item"><a class="nav-link active" href="admin_website_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_beranda.php"><i class="fas fa-home me-2"></i>Kelola Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_profil.php"><i class="fas fa-building me-2"></i>Kelola Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_layanan.php"><i class="fas fa-concierge-bell me-2"></i>Kelola Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_galeri.php"><i class="fas fa-images me-2"></i>Kelola Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_kontak.php"><i class="fas fa-phone me-2"></i>Kelola Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="profilweb.php" target="_blank"><i class="fas fa-globe me-2"></i>Lihat Website</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_website_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </nav>

            <main class="col-md-9 col-lg-10 p-4">
                <h2 class="fw-bold mb-4">Dashboard Admin Website</h2>
                
                <!-- Statistik -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">Menu Aktif</h6>
                                    <h2 class="mb-0"><?php echo $total_menu; ?></h2>
                                </div>
                                <i class="fas fa-bars stat-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">Layanan Aktif</h6>
                                    <h2 class="mb-0"><?php echo $total_layanan; ?></h2>
                                </div>
                                <i class="fas fa-concierge-bell stat-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">Galeri Aktif</h6>
                                    <h2 class="mb-0"><?php echo $total_galeri; ?></h2>
                                </div>
                                <i class="fas fa-images stat-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
