<?php
// Bagian atas semua halaman yang butuh login: <head>, bar atas, dan menu samping.
// Set sebelum include:
//   $judul_halaman  judul tab browser
//   $menu_aktif     nama file menu yang ditandai aktif, mis. 'data_tamu.php'
//   $panel          'bukutamu' (default) atau 'website'
//   $pakai_tabel    true bila halaman memakai DataTables (#dataTable)
if (!isset($judul_halaman)) {
    exit;
}
$panel = $panel ?? 'bukutamu';
$menu_aktif = $menu_aktif ?? '';
$pakai_tabel = $pakai_tabel ?? false;

if ($panel === 'website') {
    $app_nama = 'Admin Website';
    $app_beranda = 'admin_website_dashboard.php';
    $app_logout = 'admin_website_logout.php';
    $app_user = $_SESSION['admin_website_nama'] ?? '';
    $app_email = $_SESSION['admin_website_email'] ?? '';
    $app_foto = '';
    $app_menu = [
        ['admin_website_dashboard.php', 'fa-gauge', 'Dashboard'],
        ['admin_website_menu.php', 'fa-bars', 'Menu'],
        ['admin_website_beranda.php', 'fa-house', 'Beranda'],
        ['admin_website_profil.php', 'fa-building', 'Profil'],
        ['admin_website_layanan.php', 'fa-list-check', 'Layanan'],
        ['admin_website_galeri.php', 'fa-images', 'Galeri'],
        ['admin_website_kontak.php', 'fa-phone', 'Kontak'],
    ];
} else {
    $app_nama = 'Buku Tamu';
    $app_beranda = 'dashboard.php';
    $app_logout = 'logout.php';
    $app_user = $_SESSION['username'] ?? '';
    $app_email = $_SESSION['email'] ?? '';
    $app_foto = $_SESSION['foto_profil'] ?? '';
    $app_menu = [
        ['dashboard.php', 'fa-gauge', 'Dashboard'],
        ['data_tamu.php', 'fa-users', 'Tamu & Instansi'],
        ['data_laporan.php', 'fa-file-lines', 'Laporan'],
    ];
    if (($_SESSION['level'] ?? 0) == 1) {
        $app_menu[] = ['data_user.php', 'fa-user-gear', 'User Admin'];
        $app_menu[] = ['admin_website_dashboard.php', 'fa-globe', 'Kelola Website'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($judul_halaman); ?> - <?php echo $app_nama; ?> Diskominfo Karimun</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <?php if ($pakai_tabel): ?>
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <?php endif; ?>
    <link href="css/app.css" rel="stylesheet">
</head>
<body>
    <header class="topbar">
        <button class="topbar-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
            <i class="fas fa-bars"></i>
        </button>
        <a class="topbar-brand" href="<?php echo $app_beranda; ?>">
            <span class="logo-mark" aria-hidden="true"></span>
            <span><strong><?php echo $app_nama; ?></strong><small>Diskominfo Kabupaten Karimun</small></span>
        </a>
        <div class="dropdown ms-auto">
            <button class="topbar-btn topbar-user" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun">
                <?php if ($app_foto): ?>
                    <img src="<?php echo htmlspecialchars($app_foto); ?>" alt="">
                <?php else: ?>
                    <i class="fas fa-circle-user"></i>
                <?php endif; ?>
                <span class="d-none d-sm-inline"><?php echo htmlspecialchars($app_user); ?></span>
                <i class="fas fa-chevron-down small"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-info"><strong><?php echo htmlspecialchars($app_user); ?></strong><span><?php echo htmlspecialchars($app_email); ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <?php if ($panel === 'bukutamu'): ?>
                <li><a class="dropdown-item" href="edit_profile.php">Edit profil</a></li>
                <li><a class="dropdown-item" href="change_password.php">Ubah password</a></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="<?php echo $app_logout; ?>">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="app-body">
        <nav class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="sidebar" aria-label="Menu utama">
            <div class="sidebar-head d-lg-none">
                <span>Menu</span>
                <button type="button" class="topbar-btn" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup menu"><i class="fas fa-xmark"></i></button>
            </div>
            <ul class="sidebar-menu">
                <?php foreach ($app_menu as [$app_file, $app_ikon, $app_label]): ?>
                <li>
                    <a href="<?php echo $app_file; ?>"<?php echo $app_file === $menu_aktif ? ' class="active" aria-current="page"' : ''; ?>>
                        <i class="fas <?php echo $app_ikon; ?>"></i><?php echo htmlspecialchars($app_label); ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
            <ul class="sidebar-menu sidebar-foot">
                <li><a href="profilweb.php"<?php echo $panel === 'website' ? ' target="_blank"' : ''; ?>><i class="fas fa-arrow-up-right-from-square"></i>Lihat website</a></li>
            </ul>
        </nav>

        <main class="content">
