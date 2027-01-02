<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config/koneksi.php';
wajib_admin();

$pesan_sukses = ['1' => 'User berhasil ditambahkan.', '2' => 'User berhasil diubah.', '3' => 'User berhasil dihapus.'];

$judul_halaman = 'Data User Admin';
$menu_aktif = 'data_user.php';
$pakai_tabel = true;
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Data User Admin</h1>
                </div>
                <a href="tambah_user.php" class="btn btn-primary">Tambah user</a>
            </div>

            <?php if (isset($pesan_sukses[(string) ($_GET['success'] ?? '')])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $pesan_sukses[$_GET['success']]; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <table id="dataTable" class="table table-stack">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Jabatan di Dinas</th>
                                <th>Level</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY username");
                            $no = 1;
                            while ($data = mysqli_fetch_array($query)):
                            ?>
                            <tr>
                                <td class="stack-hide"><?php echo $no; ?></td>
                                <td data-label="Username"><?php echo htmlspecialchars($data['username']); ?></td>
                                <td data-label="Email"><?php echo htmlspecialchars($data['email']); ?></td>
                                <td data-label="Jabatan"><?php echo htmlspecialchars($data['ket']); ?></td>
                                <td data-label="Level"><?php echo $data['level'] == 1 ? 'Admin' : 'Petugas'; ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="edit_user.php?id=<?php echo urlencode($data['username']); ?>" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit"><i class="fas fa-pen" aria-hidden="true"></i></a>
                                        <?php if (strcasecmp($data['username'], $_SESSION['username']) !== 0): ?>
                                        <form method="POST" action="hapus_user.php" onsubmit="return confirm('Yakin hapus?')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['username']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php $no++; endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
