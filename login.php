<?php
require_once 'config/keamanan.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Buku Tamu Digital Diskominfo Kabupaten Karimun</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/app.css?v=<?= filemtime(__DIR__ . '/css/app.css') ?>" rel="stylesheet">
</head>
<body>
    <main class="auth">
        <div class="auth-box">
            <span class="logo-mark" aria-hidden="true"></span>
            <h1>Buku Tamu Digital</h1>
            <p class="auth-sub">Diskominfo Kabupaten Karimun</p>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'yes'): ?>
                <div class="alert alert-danger" role="alert">Username atau password salah.</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 'batas'): ?>
                <div class="alert alert-danger" role="alert">Terlalu banyak percobaan masuk. Coba lagi dalam 15 menit.</div>
            <?php endif; ?>

            <form method="POST" action="cek_login.php">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label" for="user">Username</label>
                    <input type="text" class="form-control" id="user" name="user" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="pwd">Password</label>
                    <input type="password" class="form-control" id="pwd" name="pwd" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Masuk</button>
            </form>
            <p class="auth-link">Belum punya akun? Hubungi admin.</p>
        </div>
    </main>
</body>
</html>
