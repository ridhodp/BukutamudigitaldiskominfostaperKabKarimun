<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
wajib_admin();

$judul_halaman = 'Data User Admin';
$menu_aktif = 'data_user.php';
$pakai_tabel = true;
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Data User Admin</h1>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <table id="dataTable" class="table table-stack">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Jabatan di Dinas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'config/koneksi.php';
                            $query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY username");
                            $no = 1;
                            while ($data = mysqli_fetch_array($query)):
                            ?>
                            <tr>
                                <td class="stack-hide"><?php echo $no; ?></td>
                                <td data-label="Username"><?php echo htmlspecialchars($data['username']); ?></td>
                                <td data-label="Email"><?php echo htmlspecialchars($data['email']); ?></td>
                                <td data-label="Jabatan"><?php echo htmlspecialchars($data['ket']); ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="edit_user.php?id=<?php echo urlencode($data['username']); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form method="POST" action="hapus_user.php" onsubmit="return confirm('Yakin hapus?')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['username']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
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
