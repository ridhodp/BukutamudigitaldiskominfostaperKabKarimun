-- Tabel untuk menyimpan konten website
CREATE TABLE IF NOT EXISTS `tb_konten_website` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section` varchar(50) NOT NULL COMMENT 'beranda, profil, layanan, galeri, kontak',
  `field` varchar(100) NOT NULL COMMENT 'nama field konten',
  `judul` varchar(255) DEFAULT NULL,
  `konten` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `section` (`section`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert data konten default untuk Beranda
INSERT INTO `tb_konten_website` (`section`, `field`, `judul`, `konten`, `urutan`, `status`) VALUES
('beranda', 'judul_utama', 'Selamat Datang di Diskominfostaper Kabupaten Karimun', NULL, 1, 'aktif'),
('beranda', 'deskripsi_utama', 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun', NULL, 2, 'aktif'),
('beranda', 'deskripsi_lengkap', 'Menyediakan layanan komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah dan pelayanan masyarakat', NULL, 3, 'aktif'),
('beranda', 'tombol_1_text', 'Lihat Layanan', NULL, 4, 'aktif'),
('beranda', 'tombol_1_link', '#layanan', NULL, 5, 'aktif'),
('beranda', 'tombol_2_text', 'Hubungi Kami', NULL, 6, 'aktif'),
('beranda', 'tombol_2_link', '#kontak', NULL, 7, 'aktif'),

-- Insert data konten default untuk Profil
('profil', 'judul_section', 'Profil Dinas Komunikasi Informatika Statistik dan Persandian', NULL, 1, 'aktif'),
('profil', 'deskripsi_section', 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun adalah instansi pemerintah yang bertugas dalam bidang komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah.', NULL, 2, 'aktif'),
('profil', 'tentang_kami', 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun merupakan unsur pelaksana otonomi daerah yang membantu Bupati dalam melaksanakan urusan pemerintahan daerah di bidang komunikasi dan informatika. Kami berkomitmen untuk memberikan pelayanan prima dalam pengelolaan informasi, komunikasi, statistik, dan keamanan data untuk masyarakat Kabupaten Karimun.', NULL, 3, 'aktif'),
('profil', 'visi', 'Terwujudnya tata kelola komunikasi, informatika, statistik, dan persandian yang handal untuk mendukung pembangunan daerah yang berkualitas.', NULL, 4, 'aktif'),
('profil', 'misi', 'Memberikan layanan komunikasi, informatika, statistik, dan persandian yang profesional, inovatif, dan terpercaya untuk kemajuan Kabupaten Karimun.', NULL, 5, 'aktif'),
('profil', 'fungsi_utama', 'Penyusunan kebijakan teknis komunikasi dan informatika|Pengelolaan sistem informasi pemerintah daerah|Penyediaan data dan informasi statistik|Pengamanan informasi dan persandian|Pengembangan infrastruktur TIK|Layanan komunikasi publik|Koordinasi kegiatan antar perangkat daerah|Pembinaan dan pengawasan teknis', NULL, 6, 'aktif'),

-- Insert data konten default untuk Layanan
('layanan', 'judul_section', 'Layanan Yang Diberikan', NULL, 1, 'aktif'),
('layanan', 'deskripsi_section', 'Layanan yang kami berikan untuk masyarakat dan instansi berdasarkan bidang', NULL, 2, 'aktif'),

-- Insert data konten default untuk Galeri
('galeri', 'judul_section', 'Galeri', NULL, 1, 'aktif'),
('galeri', 'deskripsi_section', 'Dokumentasi Kegiatan Diskominfostaper Kabupaten Karimun', NULL, 2, 'aktif'),

-- Insert data konten default untuk Kontak
('kontak', 'judul_section', 'Informasi Kontak', NULL, 1, 'aktif'),
('kontak', 'deskripsi_section', 'Hubungi kami untuk informasi lebih lanjut', NULL, 2, 'aktif'),
('kontak', 'alamat', 'Jl. Jend. Sudirman, Poros RT 004 RW 001<br>Kelurahan Darussaalam, Kecamatan Meral Barat, Kabupaten Karimun<br>Provinsi Kepulauan Riau', NULL, 3, 'aktif'),
('kontak', 'email', 'diskominfostaper@karimunkab.go.id', NULL, 4, 'aktif'),
('kontak', 'website', 'https://diskominfostaper.karimunkab.go.id', NULL, 5, 'aktif');
