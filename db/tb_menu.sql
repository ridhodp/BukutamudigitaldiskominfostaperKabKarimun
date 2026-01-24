-- Tabel untuk menyimpan menu profilwebsite
CREATE TABLE IF NOT EXISTS `tb_menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(100) NOT NULL,
  `link` varchar(255) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert data menu default
INSERT INTO `tb_menu` (`nama_menu`, `link`, `urutan`, `status`) VALUES
('Beranda', '#beranda', 1, 'aktif'),
('Profil', '#profil', 2, 'aktif'),
('Layanan', '#layanan', 3, 'aktif'),
('Galeri', '#galery', 4, 'aktif'),
('Kontak', '#kontak', 5, 'aktif');
