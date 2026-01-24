<?php
session_start();

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master - Buku Tamu</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
        }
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
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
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
            border-radius: 8px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .user-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 15px;
            color: white;
            margin-bottom: 20px;
        }
        .submenu .nav-link {
            padding-left: 35px;
            font-size: 0.9rem;
        }
        .master-card {
            text-align: center;
            padding: 30px;
        }
        .master-card i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .master-card h5 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <img src="img/diskominfotbk.jpg" alt="Logo" style="height: 40px; margin-right: 10px;">
                Buku Tamu Diskominfo
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar p-3">
                <div class="user-info text-center">
                    <?php if (isset($_SESSION['foto_profil']) && !empty($_SESSION['foto_profil'])): ?>
                        <img src="<?php echo $_SESSION['foto_profil']; ?>" alt="Profile" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover; border: 3px solid rgba(255,255,255,0.3);">
                    <?php else: ?>
                        <i class="fas fa-user-circle fa-3x mb-2"></i>
                    <?php endif; ?>
                    <p class="mb-1 fw-bold"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    <small class="opacity-75"><?php echo ($_SESSION['level'] == 1) ? 'Admin' : 'User'; ?></small>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="data_master.php">
                            <i class="fas fa-database me-2"></i>Data Master
                        </a>
                    </li>
                    <li class="nav-item submenu">
                        <a class="nav-link" href="data_tamu.php">
                            <i class="fas fa-users me-2"></i>Data Tamu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="data_laporan.php">
                            <i class="fas fa-file-alt me-2"></i>Data Laporan
                        </a>
                    </li>
                    <?php if ($_SESSION['level'] == 1): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="data_user.php">
                            <i class="fas fa-user-cog me-2"></i>Data User Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_website_dashboard.php">
                            <i class="fas fa-globe me-2"></i>Kelola Website
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="profilweb.php" target="_blank">
                            <i class="fas fa-external-link-alt me-2"></i>Lihat Website
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Data Master</h2>
                        <p class="text-muted mb-0">Kelola data master sistem buku tamu</p>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <a href="data_tamu.php" class="text-decoration-none">
                            <div class="card master-card h-100">
                                <div class="card-body">
                                    <i class="fas fa-users text-primary"></i>
                                    <h5 class="fw-bold">Data Tamu & Instansi</h5>
                                    <p class="text-muted mb-0">Kelola data tamu dan instansi yang berkunjung</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <a href="data_laporan.php" class="text-decoration-none">
                            <div class="card master-card h-100">
                                <div class="card-body">
                                    <i class="fas fa-file-alt text-success"></i>
                                    <h5 class="fw-bold">Data Laporan</h5>
                                    <p class="text-muted mb-0">Lihat dan cetak laporan kunjungan tamu</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php if ($_SESSION['level'] == 1): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="data_user.php" class="text-decoration-none">
                            <div class="card master-card h-100">
                                <div class="card-body">
                                    <i class="fas fa-user-cog text-warning"></i>
                                    <h5 class="fw-bold">Data User Admin</h5>
                                    <p class="text-muted mb-0">Kelola akun pengguna sistem</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
