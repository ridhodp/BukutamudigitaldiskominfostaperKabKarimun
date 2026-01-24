-- =====================================================
-- Tabel Galeri Website
-- Untuk menyimpan data gambar galeri di halaman profilweb
-- =====================================================

CREATE TABLE IF NOT EXISTS `tb_galeri` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `judul` varchar(100) DEFAULT NULL,
    `gambar` varchar(255) NOT NULL,
    `urutan` int(11) DEFAULT 0,
    `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert data default galeri
INSERT INTO `tb_galeri` (`judul`, `gambar`, `urutan`, `status`) VALUES
('Dokumentasi 1', 'img/dokumentasidiskominfo1.jpeg', 1, 'aktif'),
('Dokumentasi 2', 'img/dokumentasidiskominfo2.jpeg', 2, 'aktif'),
('Dokumentasi 3', 'img/dokumentasidiskominfo3.jpeg', 3, 'aktif'),
('Dokumentasi 4', 'img/dokumentasidiskominfo4.jpeg', 4, 'aktif'),
('Dokumentasi 5', 'img/dokumentasidiskominfo5.jpeg', 5, 'aktif'),
('Dokumentasi 6', 'img/dokumentasidiskominfo6.jpeg', 6, 'aktif');
