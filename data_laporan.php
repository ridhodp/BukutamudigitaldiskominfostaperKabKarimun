<?php
require_once 'config/keamanan.php';

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Get distinct bidang for filter
$query_bidang = mysqli_query($koneksi, "SELECT DISTINCT bidang FROM tb_tamu WHERE bidang IS NOT NULL AND bidang != '' ORDER BY bidang");

include 'config/filter_laporan.php';

$param_laporan = ['type' => $type];
if ($type == 'minggu') {
    $param_laporan['minggu'] = $minggu;
} elseif ($type == 'bulan') {
    $param_laporan['bulan'] = $bulan;
} elseif ($type == 'tahun') {
    $param_laporan['tahun'] = $tahun;
}
if (!empty($bidang)) {
    $param_laporan['bidang'] = $bidang;
}
$judul_halaman = $title;
$menu_aktif = 'data_laporan.php';
$pakai_tabel = true;
include 'partials/app_atas.php';
?>
            <div class="page-head">
                <div>
                    <h1>Laporan Tamu</h1>
                </div>
            </div>

            <nav class="tabs" aria-label="Jenis laporan">
                <?php foreach (['minggu' => 'Mingguan', 'bulan' => 'Bulanan', 'tahun' => 'Tahunan'] as $jenis => $label): ?>
                <a href="data_laporan.php?type=<?php echo $jenis; ?>"<?php echo $type == $jenis ? ' class="active" aria-current="page"' : ''; ?>><?php echo $label; ?></a>
                <?php endforeach; ?>
            </nav>

            <form method="GET" class="filters">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
                <?php if ($type == 'minggu'): ?>
                <div>
                    <label class="form-label" for="minggu">Minggu</label>
                    <select name="minggu" id="minggu" class="form-select" onchange="this.form.submit()">
                        <?php
                        $current_year = date('Y');
                        for ($y = 2025; $y <= $current_year + 5; $y++) {
                            for ($w = 1; $w <= 53; $w++) {
                                $week_value = $y . '-' . str_pad($w, 2, '0', STR_PAD_LEFT);
                                $selected = ($week_value == $minggu) ? 'selected' : '';
                                echo "<option value='$week_value' $selected>Minggu $w - $y</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <?php elseif ($type == 'bulan'): ?>
                <div>
                    <label class="form-label" for="bulan">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select" onchange="this.form.submit()">
                        <?php
                        $current_year = date('Y');
                        for ($y = 2025; $y <= $current_year + 5; $y++) {
                            for ($m = 1; $m <= 12; $m++) {
                                $month_value = $y . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
                                $selected = ($month_value == $bulan) ? 'selected' : '';
                                echo "<option value='$month_value' $selected>" . date('F Y', strtotime($y . '-' . $m . '-01')) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <?php elseif ($type == 'tahun'): ?>
                <div>
                    <label class="form-label" for="tahun">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select" onchange="this.form.submit()">
                        <?php
                        $current_year = date('Y');
                        for ($y = 2025; $y <= $current_year + 5; $y++) {
                            $selected = ($y == $tahun) ? 'selected' : '';
                            echo "<option value='$y' $selected>$y</option>";
                        }
                        ?>
                    </select>
                </div>
                <?php endif; ?>
                <div>
                    <label class="form-label" for="bidang">Bidang</label>
                    <select name="bidang" id="bidang" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Bidang</option>
                        <?php
                        mysqli_data_seek($query_bidang, 0); // Reset pointer
                        while ($row_bidang = mysqli_fetch_array($query_bidang)) {
                            $selected_bidang = ($row_bidang['bidang'] == $bidang) ? 'selected' : '';
                            echo "<option value='" . htmlspecialchars($row_bidang['bidang']) . "' $selected_bidang>" . htmlspecialchars($row_bidang['bidang']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <a href="preview_laporan.php?<?php echo htmlspecialchars(http_build_query($param_laporan)); ?>" class="btn btn-primary">Cetak PDF</a>
            </form>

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
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = db_query($koneksi, "SELECT * FROM tb_tamu $query_filter ORDER BY tanggal DESC", $param_filter);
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
                            </tr>
                            <?php $no++; endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php include 'partials/app_bawah.php'; ?>
</body>
</html>
