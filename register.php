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
    <title>Daftar - Buku Tamu Digital Diskominfo Kabupaten Karimun</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/app.css" rel="stylesheet">
</head>
<body>
    <main class="auth">
        <div class="auth-box">
            <span class="logo-mark" aria-hidden="true"></span>
            <h1>Daftar akun</h1>
            <p class="auth-sub">Buku Tamu Digital Diskominfo Kabupaten Karimun</p>

            <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
                <div class="alert alert-success">
                    Registrasi berhasil! Silakan login.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <?php
                    if ($_GET['error'] == '1') echo "Username sudah digunakan!";
                    elseif ($_GET['error'] == '2') echo "Email sudah digunakan!";
                    elseif ($_GET['error'] == '3') echo "Password tidak cocok!";
                    elseif ($_GET['error'] == '4') echo "Gagal registrasi!";
                    elseif ($_GET['error'] == '5') echo "Password minimal 8 karakter!";
                    ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="proses_register.php">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" maxlength="50" autocomplete="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" maxlength="25" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="8" autocomplete="new-password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="confirm_password">Ulangi password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="ket">Jabatan di dinas</label>
                    <input type="text" class="form-control" id="ket" name="ket" maxlength="50" required>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Daftar</button>
            </form>
            <p class="auth-link">Sudah punya akun? <a href="login.php">Masuk</a></p>
        </div>
    </main>
</body>
</html>
