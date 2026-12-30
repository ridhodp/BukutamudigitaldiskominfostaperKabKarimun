<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Fetch current user data
$username = $_SESSION['username'];
$user = mysqli_fetch_assoc(db_query($koneksi, 'SELECT * FROM user WHERE username = ?', [$username]));
if (!$user) {
    header("Location: logout.php");
    exit();
}
$_SESSION['foto_profil'] = $user['foto_profil'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ket = trim($_POST['ket'] ?? '');

    $foto_profil = $user['foto_profil'];
    if (($_FILES['foto_profil']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $foto_profil = simpan_gambar($_FILES['foto_profil'], 'uploads');
        if (!$foto_profil) {
            $error = 'Foto gagal diunggah. Gunakan gambar JPG, PNG, GIF, atau WEBP.';
        }
    }

    if (!isset($error)) {
        try {
            db_query($koneksi, 'UPDATE user SET nama = ?, email = ?, ket = ?, foto_profil = ? WHERE username = ?', [$nama, $email, $ket, $foto_profil, $username]);
            $_SESSION['email'] = $email;
            $_SESSION['nama'] = $nama;
            $_SESSION['foto_profil'] = $foto_profil;
            header("Location: dashboard.php");
            exit();
        } catch (mysqli_sql_exception $e) {
            $error = 'Data gagal disimpan. Periksa kembali isian Anda.';
        }
    }
}

$judul_halaman = 'Edit Profil';
$menu_aktif = '';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Edit Profil</h1>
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

                    <form method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="ket" class="form-label">Posisi di Bidang</label>
                            <input type="text" class="form-control" id="ket" name="ket" value="<?php echo htmlspecialchars($user['ket']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="foto_profil" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/*">
                            <?php if (isset($user['foto_profil']) && $user['foto_profil']): ?>
                                <img src="<?php echo htmlspecialchars($user['foto_profil']); ?>" alt="Foto profil saat ini" class="mt-2" style="max-width: 100px;">
                            <?php endif; ?>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
