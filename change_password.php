<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $user = mysqli_fetch_assoc(db_query($koneksi, 'SELECT * FROM user WHERE username = ?', [$username]));
    $new_password = $_POST['new_password'] ?? '';

    if (!cek_password($koneksi, $user, $_POST['current_password'] ?? '')) {
        $error = "Password saat ini salah.";
    } elseif (strlen($new_password) < 8) {
        $error = "Password baru minimal 8 karakter.";
    } elseif ($new_password !== ($_POST['confirm_password'] ?? '')) {
        $error = "Password baru dan konfirmasi password tidak cocok.";
    } else {
        simpan_password($koneksi, $username, $new_password);
        session_regenerate_id(true);
        $success = "Password berhasil diubah.";
    }
}

$judul_halaman = 'Ubah Password';
$menu_aktif = '';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Ubah Password</h1>
                </div>
            </div>

            <div class="card card-form">
                <div class="card-body">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" minlength="8" autocomplete="new-password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password" required>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Ubah password</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
