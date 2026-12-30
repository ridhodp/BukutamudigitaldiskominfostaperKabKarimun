<?php
require_once 'config/keamanan.php';

// Pemeriksaan session admin website
if (!isset($_SESSION['admin_website'])) {
    header("Location: admin_website_login.php");
    exit();
}

include 'config/koneksi.php';
include_once 'config/functions_konten.php';
siapkan_tabel_menu($koneksi);

$daftar_menu = mysqli_fetch_all(mysqli_query($koneksi, 'SELECT * FROM tb_menu ORDER BY urutan ASC, id ASC'), MYSQLI_ASSOC);
$urutan_berikut = max([0, ...array_column($daftar_menu, 'urutan')]) + 1;

$pesan_sukses = ['tambah' => 'Menu berhasil ditambahkan.', 'edit' => 'Menu berhasil diubah.', 'hapus' => 'Menu berhasil dihapus.'];
$pesan_error = [
    'nama' => 'Nama menu wajib diisi, maksimal 100 huruf.',
    'link' => 'Tautan tidak valid. Pilih bagian halaman seperti #layanan, atau tulis alamat lengkap yang diawali https://.',
];

$judul_halaman = 'Kelola Menu';
$menu_aktif = 'admin_website_menu.php';
$panel = 'website';
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Kelola Menu</h1>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#menuModal">Tambah menu</button>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $pesan_sukses[(string) $_GET['success']] ?? 'Berhasil disimpan.'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?php echo $pesan_error[(string) $_GET['error']] ?? 'Menu gagal disimpan. Periksa kembali isian Anda.'; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <?php if (!$daftar_menu): ?>
                        <p class="mb-0">Belum ada menu.</p>
                    <?php else: ?>
                    <table class="table table-stack mb-0">
                        <thead>
                            <tr>
                                <th>Urutan</th>
                                <th>Nama</th>
                                <th>Tautan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar_menu as $menu): ?>
                            <tr>
                                <td data-label="Urutan"><?php echo $menu['urutan']; ?></td>
                                <td data-label="Nama"><?php echo htmlspecialchars($menu['nama_menu']); ?></td>
                                <td data-label="Tautan" class="text-break"><?php echo htmlspecialchars($menu['link']); ?></td>
                                <td data-label="Status"><?php echo $menu['status'] === 'aktif' ? 'Ditampilkan' : 'Disembunyikan'; ?></td>
                                <td>
                                    <div class="row-actions">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#menuModal" data-menu="<?php echo htmlspecialchars(json_encode($menu)); ?>">Edit</button>
                                        <form method="POST" action="proses_menu.php" onsubmit="return confirm('Hapus menu ini?')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="action" value="hapus">
                                            <input type="hidden" name="id" value="<?php echo $menu['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>

    <!-- Modal tambah dan edit -->
    <div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalJudul">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="menuModalJudul">Tambah menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST" action="proses_menu.php">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="tambah">
                    <input type="hidden" name="id" value="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="nama_menu">Nama</label>
                            <input type="text" class="form-control" id="nama_menu" name="nama_menu" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="link">Tautan</label>
                            <input type="text" class="form-control" id="link" name="link" maxlength="255" list="bagian" autocomplete="off" required>
                            <datalist id="bagian">
                                <option value="#beranda">Beranda</option>
                                <option value="#profil">Profil</option>
                                <option value="#layanan">Layanan</option>
                                <option value="#galery">Galeri</option>
                                <option value="#kontak">Kontak</option>
                            </datalist>
                            <small class="text-muted">Bagian halaman (#beranda, #profil, #layanan, #galery, #kontak) atau alamat lengkap, misalnya https://karimunkab.go.id</small>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label" for="urutan">Urutan</label>
                                <input type="number" class="form-control" id="urutan" name="urutan" min="0" value="<?php echo $urutan_berikut; ?>" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="aktif">Ditampilkan</option>
                                    <option value="nonaktif">Disembunyikan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Satu modal untuk tambah dan edit: tombol Edit membawa data menunya.
        document.getElementById('menuModal').addEventListener('show.bs.modal', function (e) {
            var form = this.querySelector('form');
            var menu = JSON.parse(e.relatedTarget.dataset.menu || 'null');
            form.reset();
            form.elements.action.value = menu ? 'edit' : 'tambah';
            form.elements.id.value = menu ? menu.id : '';
            if (menu) {
                ['nama_menu', 'link', 'urutan', 'status'].forEach(function (n) { form.elements[n].value = menu[n]; });
            }
            document.getElementById('menuModalJudul').textContent = menu ? 'Edit menu' : 'Tambah menu';
        });
    </script>
</body>
</html>
