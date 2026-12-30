<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isian = [];
    foreach (['tanggal', 'nama', 'alamat', 'instansi', 'tujuan', 'bidang'] as $kolom) {
        $isian[] = trim($_POST[$kolom] ?? '');
    }
    try {
        db_query($koneksi, 'INSERT INTO tb_tamu (tanggal, nama, alamat, instansi, tujuan, bidang) VALUES (?, ?, ?, ?, ?, ?)', $isian);
        header("Location: data_tamu.php?success=1");
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = 'Data gagal disimpan. Periksa kembali isian Anda.';
    }
}

$judul_halaman = 'Tambah Tamu & Instansi';
$menu_aktif = 'data_tamu.php';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Tambah Tamu &amp; Instansi</h1>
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
                            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">No HP/WA</label>
                            <input type="text" class="form-control" id="alamat" inputmode="tel" name="alamat" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label for="instansi" class="form-label">Instansi</label>
                            <input type="text" class="form-control" id="instansi" name="instansi" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label for="tujuan" class="form-label">Keperluan</label>
                            <input type="text" class="form-control" id="tujuan" name="tujuan" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="bidang" class="form-label">Bidang</label>
                            <select class="form-select" id="bidang" name="bidang" required>
                                <option value="">Pilih Bidang</option>
                                <option value="Bidang Sekretariat & Umum">Bidang Sekretariat & Umum</option>
                                <option value="Bidang Pengelolaan dan Layanan Informasi Publik">Bidang Pengelolaan dan Layanan Informasi Publik</option>
                                <option value="Bidang Komunikasi Publik dan Kehumasan">Bidang Komunikasi Publik dan Kehumasan</option>
                                <option value="Bidang TIK">Bidang TIK</option>
                                <option value="Bidang Statistik & Persandian">Bidang Statistik & Persandian</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="data_tamu.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
