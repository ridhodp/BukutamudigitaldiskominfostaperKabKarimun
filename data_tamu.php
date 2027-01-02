<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

$judul_halaman = 'Data Tamu & Instansi';
$menu_aktif = 'data_tamu.php';
$pakai_tabel = true;
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Data Tamu &amp; Instansi</h1>
                </div>
                <a href="tambah_tamu.php" class="btn btn-primary">Tambah tamu</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <table id="dataTable" class="table table-stack">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Instansi</th>
                                <th>Keperluan</th>
                                <th>Bidang</th>
                                <th>No HP/WA</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "SELECT * FROM tb_tamu ORDER BY tanggal DESC");
                            $no = 1;
                            while ($data = mysqli_fetch_array($query)):
                            ?>
                            <tr>
                                <td class="stack-hide"><?php echo $no; ?></td>
                                <td class="nowrap" data-label="Tanggal"><?php echo htmlspecialchars($data['tanggal']); ?></td>
                                <td data-label="Nama"><?php echo htmlspecialchars($data['nama']); ?></td>
                                <td data-label="Instansi"><?php echo htmlspecialchars($data['instansi']); ?></td>
                                <td data-label="Keperluan"><?php echo htmlspecialchars($data['tujuan']); ?></td>
                                <td data-label="Bidang"><?php echo htmlspecialchars($data['bidang']); ?></td>
                                <td class="nowrap" data-label="No HP/WA"><?php echo htmlspecialchars($data['alamat']); ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="edit_tamu.php?id=<?php echo urlencode($data['id']); ?>" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit"><i class="fas fa-pen" aria-hidden="true"></i></a>
                                        <form method="POST" action="hapus_tamu.php" onsubmit="return confirm('Yakin hapus?')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus"><i class="fas fa-trash" aria-hidden="true"></i></button>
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
