<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Ambil data tamu berdasarkan ID
$id = (int) ($_GET['id'] ?? 0);
$data = mysqli_fetch_array(db_query($koneksi, 'SELECT * FROM tb_tamu WHERE id = ?', [$id]));
if (!$data) {
    header("Location: data_tamu.php");
    exit();
}

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isian = [];
    foreach (['tanggal', 'nama', 'alamat', 'instansi', 'tujuan', 'bidang'] as $kolom) {
        $isian[] = trim($_POST[$kolom] ?? '');
    }
    try {
        db_query($koneksi, 'UPDATE tb_tamu SET tanggal = ?, nama = ?, alamat = ?, instansi = ?, tujuan = ?, bidang = ? WHERE id = ?', [...$isian, $id]);
        header("Location: data_tamu.php?success=2");
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = 'Data gagal disimpan. Periksa kembali isian Anda.';
    }
}

$judul_halaman = 'Edit Tamu & Instansi';
$menu_aktif = 'data_tamu.php';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Edit Tamu &amp; Instansi</h1>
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
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($data['tanggal']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" maxlength="50" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">No HP/WA</label>
                            <input type="text" class="form-control" id="alamat" inputmode="tel" name="alamat" maxlength="50" value="<?php echo htmlspecialchars($data['alamat']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="instansi" class="form-label">Instansi</label>
                            <input type="text" class="form-control" id="instansi" name="instansi" maxlength="50" value="<?php echo htmlspecialchars($data['instansi']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="tujuan" class="form-label">Keperluan</label>
                            <input type="text" class="form-control" id="tujuan" name="tujuan" maxlength="100" value="<?php echo htmlspecialchars($data['tujuan']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="bidang" class="form-label">Bidang</label>
                            <select class="form-select" id="bidang" name="bidang" required>
                                <option value="">Pilih Bidang</option>
                                <option value="Bidang Sekretariat & Umum" <?php if($data['bidang'] == 'Bidang Sekretariat & Umum') echo 'selected'; ?>>Bidang Sekretariat & Umum</option>
                                <option value="Bidang Pengelolaan dan Layanan Informasi Publik" <?php if($data['bidang'] == 'Bidang Pengelolaan dan Layanan Informasi Publik') echo 'selected'; ?>>Bidang Pengelolaan dan Layanan Informasi Publik</option>
                                <option value="Bidang Komunikasi Publik dan Kehumasan" <?php if($data['bidang'] == 'Bidang Komunikasi Publik dan Kehumasan') echo 'selected'; ?>>Bidang Komunikasi Publik dan Kehumasan</option>
                                <option value="Bidang TIK" <?php if($data['bidang'] == 'Bidang TIK') echo 'selected'; ?>>Bidang TIK</option>
                                <option value="Bidang Statistik & Persandian" <?php if($data['bidang'] == 'Bidang Statistik & Persandian') echo 'selected'; ?>>Bidang Statistik & Persandian</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                            <a href="data_tamu.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
