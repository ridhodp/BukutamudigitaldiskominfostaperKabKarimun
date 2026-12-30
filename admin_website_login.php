<?php
require_once 'config/keamanan.php';

// Jika sudah login, redirect ke dashboard admin website
if (isset($_SESSION['admin_website'])) {
    header("Location: admin_website_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Website - Diskominfo Kabupaten Karimun</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/app.css" rel="stylesheet">
</head>
<body>
    <main class="auth">
        <div class="auth-box">
            <span class="logo-mark" aria-hidden="true"></span>
            <h1>Admin Website</h1>
            <p class="auth-sub">Diskominfo Kabupaten Karimun</p>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'yes'): ?>
                <div class="alert alert-danger" role="alert">Username atau password salah.</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 'batas'): ?>
                <div class="alert alert-danger" role="alert">Terlalu banyak percobaan masuk. Coba lagi dalam 15 menit.</div>
            <?php endif; ?>

            <form method="POST" action="cek_admin_website.php">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Masuk</button>
            </form>
            <p class="auth-link"><a href="profilweb.php">Kembali ke website</a></p>
        </div>
    </main>
</body>
</html>
