<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config/koneksi.php';
wajib_admin();

// Ambil data user berdasarkan ID
$id = $_GET['id'] ?? '';
$data = mysqli_fetch_array(db_query($koneksi, 'SELECT * FROM user WHERE username = ?', [$id]));
if (!$data) {
    header("Location: data_user.php");
    exit();
}

// Level akun sendiri tidak bisa diubah, supaya selalu ada admin yang tersisa.
$akun_sendiri = strcasecmp($data['username'], $_SESSION['username']) === 0;

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ket = trim($_POST['ket'] ?? '');

    $level = $akun_sendiri ? $data['level'] : (($_POST['level'] ?? $data['level']) == 1 ? 1 : 2);

    try {
        if ($username === '' || $email === '') {
            throw new mysqli_sql_exception('Isian kosong');
        }
        db_query($koneksi, 'UPDATE user SET username = ?, email = ?, ket = ?, level = ? WHERE username = ?', [$username, $email, $ket, $level, $data['username']]);
        // Admin yang mengganti username sendiri tetap login.
        if (strcasecmp($data['username'], $_SESSION['admin_website_username'] ?? '') === 0) {
            $_SESSION['admin_website_username'] = $username;
        }
        if ($akun_sendiri) {
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
        }
        header("Location: data_user.php?success=2");
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = $e->getCode() == 1062 ? 'Username sudah digunakan.' : 'Data gagal disimpan. Periksa kembali isian Anda.';
    }
}

$judul_halaman = 'Edit User Admin';
$menu_aktif = 'data_user.php';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Edit User Admin</h1>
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
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="ket" class="form-label">Jabatan di Dinas</label>
                            <input type="text" class="form-control" id="ket" name="ket" value="<?php echo htmlspecialchars($data['ket']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-select" id="level" name="level"<?php echo $akun_sendiri ? ' disabled' : ''; ?>>
                                <option value="2">Petugas</option>
                                <option value="1"<?php echo $data['level'] == 1 ? ' selected' : ''; ?>>Admin</option>
                            </select>
                            <small class="text-muted"><?php echo $akun_sendiri ? 'Level akun sendiri tidak bisa diubah.' : 'Petugas mengelola data tamu dan laporan. Admin juga mengelola user dan isi website.'; ?></small>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                            <a href="data_user.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
