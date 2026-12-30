<?php
// Filter periode & bidang untuk data_laporan.php dan preview_laporan.php.
// Nilai dari URL yang formatnya tidak sesuai diganti periode berjalan.
function param_laporan($nama, $pola, $bawaan)
{
    $nilai = $_GET[$nama] ?? '';
    return is_string($nilai) && preg_match($pola, $nilai) ? $nilai : $bawaan;
}

$type = param_laporan('type', '/^(minggu|bulan|tahun)$/D', 'minggu');
$bidang = is_string($_GET['bidang'] ?? null) ? $_GET['bidang'] : '';

if ($type == 'minggu') {
    $title = 'Laporan Tamu Perminggu';
    $minggu = param_laporan('minggu', '/^\d{4}-\d{1,2}$/D', date('Y-W'));
    [$tahun_minggu, $nomor_minggu] = array_map('intval', explode('-', $minggu));
    $query_filter = "WHERE YEAR(tanggal) = $tahun_minggu AND WEEK(tanggal, 1) = $nomor_minggu";
} elseif ($type == 'bulan') {
    $title = 'Laporan Tamu Perbulan';
    $bulan = param_laporan('bulan', '/^\d{4}-(0[1-9]|1[0-2])$/D', date('Y-m'));
    [$tahun_bulan, $nomor_bulan] = explode('-', $bulan);
    $query_filter = "WHERE YEAR(tanggal) = $tahun_bulan AND MONTH(tanggal) = $nomor_bulan";
} else {
    $title = 'Laporan Tamu Pertahun';
    $tahun = param_laporan('tahun', '/^\d{4}$/D', date('Y'));
    $query_filter = "WHERE YEAR(tanggal) = $tahun";
}

$param_filter = [];
if ($bidang !== '') {
    $query_filter .= ' AND bidang = ?';
    $param_filter[] = $bidang;
}
