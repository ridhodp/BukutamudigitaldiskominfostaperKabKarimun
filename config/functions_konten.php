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

const FOTO_DEPAN_BAWAAN = 'img/dokumentasidiskominfo1.jpeg';

/** Path foto besar di halaman depan: pilihan admin, atau foto bawaan bila belum diganti. */
function foto_depan($konten_beranda) {
    $foto = $konten_beranda['foto'] ?? '';
    return $foto && is_file($foto) ? $foto : FOTO_DEPAN_BAWAAN;
}

/** Simpan satu isian konten website (buat bila belum ada). */
function simpan_konten($koneksi, $section, $field, $value) {
    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `tb_konten_website` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `section` varchar(50) NOT NULL,
        `field` varchar(100) NOT NULL,
        `judul` varchar(255) DEFAULT NULL,
        `konten` text DEFAULT NULL,
        `urutan` int(11) DEFAULT 0,
        `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $ada = db_query($koneksi, 'SELECT id FROM tb_konten_website WHERE section = ? AND field = ?', [$section, $field]);
    if (mysqli_num_rows($ada) > 0) {
        db_query($koneksi, 'UPDATE tb_konten_website SET konten = ? WHERE section = ? AND field = ?', [$value, $section, $field]);
    } else {
        db_query($koneksi, "INSERT INTO tb_konten_website (section, field, konten, status) VALUES (?, ?, ?, 'aktif')", [$section, $field, $value]);
    }
}

/** Buat tb_menu beserta menu bawaan bila tabelnya belum ada. */
function siapkan_tabel_menu($koneksi) {
    if (mysqli_num_rows(mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_menu'")) > 0) {
        return;
    }
    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `tb_menu` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nama_menu` varchar(100) NOT NULL,
        `link` varchar(255) NOT NULL,
        `urutan` int(11) NOT NULL DEFAULT 0,
        `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    mysqli_query($koneksi, "INSERT INTO tb_menu (nama_menu, link, urutan) VALUES
        ('Beranda', '#beranda', 1), ('Profil', '#profil', 2), ('Layanan', '#layanan', 3), ('Galeri', '#galery', 4), ('Kontak', '#kontak', 5)");
}
?>
