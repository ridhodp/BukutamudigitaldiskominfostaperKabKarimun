<?php
// Fungsi helper untuk mengambil konten website dari database

function getKonten($koneksi, $section, $field, $default = '') {
    $query = "SELECT konten, judul FROM tb_konten_website WHERE section = '$section' AND field = '$field' AND status = 'aktif' LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        return !empty($data['konten']) ? $data['konten'] : ($data['judul'] ?? $default);
    }
    
    return $default;
}

function getKontenArray($koneksi, $section) {
    // Cek apakah tabel ada
    $table_check = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_konten_website'");
    if (mysqli_num_rows($table_check) == 0) {
        return [];
    }
    
    $query = "SELECT field, konten, judul FROM tb_konten_website WHERE section = '$section' AND status = 'aktif' ORDER BY urutan ASC";
    $result = mysqli_query($koneksi, $query);
    
    $konten = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Prioritas: konten > judul > kosong
            $value = '';
            if (!empty($row['konten'])) {
                $value = $row['konten'];
            } elseif (mb_strlen($row['judul'] ?? '') >= 255) {
                // Kolom judul maksimal 255 huruf, jadi teks ini terpotong: pakai teks bawaan halaman.
                continue;
            } elseif (!empty($row['judul'])) {
                $value = $row['judul'];
            }
            $konten[$row['field']] = $value;
        }
    }
    
    return $konten;
}
?>
