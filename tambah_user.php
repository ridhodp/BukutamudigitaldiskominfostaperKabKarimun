<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';
wajib_admin();

$isian = ['username' => '', 'email' => '', 'nama' => '', 'ket' => '', 'level' => '2'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($isian as $kolom => $bawaan) {
        $isian[$kolom] = trim($_POST[$kolom] ?? $bawaan);
    }
    $isian['level'] = $isian['level'] === '1' ? '1' : '2';
    $password = $_POST['password'] ?? '';

    if (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== ($_POST['confirm_password'] ?? '')) {
        $error = 'Password tidak cocok.';
    } else {
        $galat = buat_user($koneksi, $isian['username'], $isian['email'], $isian['nama'], $password, $isian['level'], $isian['ket']);
        if (!$galat) {
            header("Location: data_user.php?success=1");
            exit();
        }
        $error = [
            'username' => 'Username sudah digunakan.',
            'email' => 'Email sudah digunakan.',
            'gagal' => 'Data gagal disimpan. Periksa kembali isian Anda.',
        ][$galat];
    }
}

$judul_halaman = 'Tambah User Admin';
$menu_aktif = 'data_user.php';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Tambah User Admin</h1>
                </div>
            </div>

            <div class="card card-form">
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($isian['username']); ?>" maxlength="25" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($isian['email']); ?>" maxlength="50" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($isian['nama']); ?>" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label for="ket" class="form-label">Jabatan di Dinas</label>
                            <input type="text" class="form-control" id="ket" name="ket" value="<?php echo htmlspecialchars($isian['ket']); ?>" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-select" id="level" name="level">
                                <option value="2">Petugas</option>
                                <option value="1"<?php echo $isian['level'] === '1' ? ' selected' : ''; ?>>Admin</option>
                            </select>
                            <small class="text-muted">Petugas mengelola data tamu dan laporan. Admin juga mengelola user dan isi website.</small>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8" autocomplete="new-password" required>
                            <small class="text-muted">Minimal 8 karakter. User bisa menggantinya sendiri setelah masuk.</small>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Ulangi password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password" required>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="data_user.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
