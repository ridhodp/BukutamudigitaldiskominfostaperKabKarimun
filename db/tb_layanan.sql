-- Tabel untuk menyimpan data layanan per bidang
CREATE TABLE IF NOT EXISTS `tb_layanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_bidang` varchar(100) NOT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fas fa-building',
  `icon_color` varchar(20) NOT NULL DEFAULT 'primary',
  `daftar_layanan` text NOT NULL COMMENT 'Pisahkan dengan |',
  `urutan` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert data layanan default
INSERT INTO `tb_layanan` (`nama_bidang`, `icon`, `icon_color`, `daftar_layanan`, `urutan`, `status`) VALUES
('Bidang Sekretariat & Umum', 'fas fa-building', 'primary', 'Administrasi dan Tata Usaha|Manajemen Kepegawaian|Pengelolaan Keuangan|Pengelolaan Aset dan Barang|Layanan Umum dan Protokol', 1, 'aktif'),
('Bidang Pengelolaan & Layanan Informasi Publik', 'fas fa-info-circle', 'info', 'Pengelolaan Informasi Publik|Layanan Informasi dan Dokumentasi|Pengarsipan dan Klasifikasi Dokumen|Layanan Permintaan Informasi Publik|Pengembangan Sistem Informasi', 2, 'aktif'),
('Bidang Komunikasi Publik dan Kehumasan', 'fas fa-bullhorn', 'warning', 'Komunikasi Publik dan Media Relations|Pengembangan Konten dan Publikasi|Manajemen Media Sosial|Event dan Konferensi Pers|Hubungan Masyarakat', 3, 'aktif'),
('Bidang TIK', 'fas fa-laptop', 'danger', 'Pengembangan Sistem Informasi|Manajemen Data dan Basis Data|Pengembangan Aplikasi|Infrastruktur Teknologi Informasi|Pelatihan dan Edukasi Digital|Dukungan Teknologi untuk Pemerintah', 4, 'aktif'),
('Bidang Statistik & Persandian', 'fas fa-chart-line', 'secondary', 'Penyusunan Data Statistik Daerah|Analisis Data untuk Perencanaan|Publikasi Statistik|Konsultasi Statistik|Keamanan Informasi dan Data|Enkripsi dan Dekripsi Data|Perlindungan Rahasia Negara|Audit Keamanan Sistem|Konsultasi TTE|Manajemen Risiko Informasi', 5, 'aktif');
