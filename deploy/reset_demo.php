<?php
// Membuat ulang database demo dari skema di folder db/, lalu mengisi data contoh.
// Dijalankan saat container start dan berkala oleh deploy/entrypoint.sh.
require __DIR__ . '/../config/koneksi.php';

$tables = ['tb_tamu', 'user', 'tb_menu', 'tb_konten_website', 'tb_layanan', 'tb_galeri'];
$files = ['bukutamu.sql', 'tb_menu.sql', 'tb_konten_website.sql', 'tb_layanan.sql', 'tb_galeri.sql'];

$sql = 'SET FOREIGN_KEY_CHECKS = 0; DROP TABLE IF EXISTS `' . implode('`, `', $tables) . '`; SET FOREIGN_KEY_CHECKS = 1;';
foreach ($files as $file) {
    $sql .= "\n" . file_get_contents(__DIR__ . '/../db/' . $file);
}
// db/bukutamu.sql mematikan autocommit, jadi aktifkan lagi sebelum dan sesudah data contoh.
$sql .= "\nCOMMIT;\nSET AUTOCOMMIT = 1;\n" . file_get_contents(__DIR__ . '/demo_seed.sql') . "\nCOMMIT;\n";

if (!mysqli_multi_query($koneksi, $sql)) {
    fwrite(STDERR, 'Reset demo gagal: ' . mysqli_error($koneksi) . "\n");
    exit(1);
}
do {
    if ($result = mysqli_store_result($koneksi)) {
        mysqli_free_result($result);
    }
    if (mysqli_errno($koneksi)) {
        fwrite(STDERR, 'Reset demo gagal: ' . mysqli_error($koneksi) . "\n");
        exit(1);
    }
} while (mysqli_more_results($koneksi) && mysqli_next_result($koneksi));
if (mysqli_errno($koneksi)) {
    fwrite(STDERR, 'Reset demo gagal: ' . mysqli_error($koneksi) . "\n");
    exit(1);
}
echo "Database demo direset " . date('c') . "\n";
