/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_galeri` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `urutan` int(11) DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `tb_galeri` VALUES (1,'Dokumentasi 1','img/dokumentasidiskominfo1.jpeg',1,'aktif','2026-12-19 11:23:10'),(2,'Dokumentasi 2','img/dokumentasidiskominfo2.jpeg',2,'aktif','2026-12-19 11:23:10'),(3,'Dokumentasi 3','img/dokumentasidiskominfo3.jpeg',3,'aktif','2026-12-19 11:23:10'),(4,'Dokumentasi 4','img/dokumentasidiskominfo4.jpeg',4,'aktif','2026-12-19 11:23:10'),(5,'Dokumentasi 5','img/dokumentasidiskominfo5.jpeg',5,'aktif','2026-12-19 11:23:10'),(6,'Dokumentasi 6','img/dokumentasidiskominfo6.jpeg',6,'aktif','2026-12-19 11:23:10');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_konten_website` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section` varchar(50) NOT NULL COMMENT 'beranda, profil, layanan, galeri, kontak',
  `field` varchar(100) NOT NULL COMMENT 'nama field konten',
  `judul` varchar(255) DEFAULT NULL,
  `konten` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `section` (`section`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `tb_konten_website` VALUES (1,'beranda','judul_utama','Selamat Datang di Diskominfostaper Kabupaten Karimun',NULL,1,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(2,'beranda','deskripsi_utama','Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun',NULL,2,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(3,'beranda','deskripsi_lengkap','Menyediakan layanan komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah dan pelayanan masyarakat',NULL,3,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(4,'beranda','tombol_1_text','Lihat Layanan',NULL,4,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(5,'beranda','tombol_1_link','#layanan',NULL,5,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(6,'beranda','tombol_2_text','Hubungi Kami',NULL,6,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(7,'beranda','tombol_2_link','#kontak',NULL,7,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(8,'profil','judul_section','Profil Dinas Komunikasi Informatika Statistik dan Persandian',NULL,1,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(9,'profil','deskripsi_section','Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun adalah instansi pemerintah yang bertugas dalam bidang komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah.',NULL,2,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(10,'profil','tentang_kami','Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun merupakan unsur pelaksana otonomi daerah yang membantu Bupati dalam melaksanakan urusan pemerintahan daerah di bidang komunikasi dan informatika. Kami berkomitmen untuk memberikan pel',NULL,3,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(11,'profil','visi','Terwujudnya tata kelola komunikasi, informatika, statistik, dan persandian yang handal untuk mendukung pembangunan daerah yang berkualitas.',NULL,4,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(12,'profil','misi','Memberikan layanan komunikasi, informatika, statistik, dan persandian yang profesional, inovatif, dan terpercaya untuk kemajuan Kabupaten Karimun.',NULL,5,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(13,'profil','fungsi_utama','Penyusunan kebijakan teknis komunikasi dan informatika|Pengelolaan sistem informasi pemerintah daerah|Penyediaan data dan informasi statistik|Pengamanan informasi dan persandian|Pengembangan infrastruktur TIK|Layanan komunikasi publik|Koordinasi kegiatan ',NULL,6,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(14,'layanan','judul_section','Layanan Yang Diberikan',NULL,1,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(15,'layanan','deskripsi_section','Layanan yang kami berikan untuk masyarakat dan instansi berdasarkan bidang',NULL,2,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(16,'galeri','judul_section','Galeri',NULL,1,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(17,'galeri','deskripsi_section','Dokumentasi Kegiatan Diskominfostaper Kabupaten Karimun',NULL,2,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(18,'kontak','judul_section','Informasi Kontak',NULL,1,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(19,'kontak','deskripsi_section','Hubungi kami untuk informasi lebih lanjut',NULL,2,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(20,'kontak','alamat','Jl. Jend. Sudirman, Poros RT 004 RW 001<br>Kelurahan Darussaalam, Kecamatan Meral Barat, Kabupaten Karimun<br>Provinsi Kepulauan Riau',NULL,3,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(21,'kontak','email','diskominfostaper@karimunkab.go.id',NULL,4,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(22,'kontak','website','https://diskominfostaper.karimunkab.go.id',NULL,5,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_layanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_bidang` varchar(100) NOT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fas fa-building',
  `icon_color` varchar(20) NOT NULL DEFAULT 'primary',
  `daftar_layanan` text NOT NULL COMMENT 'Pisahkan dengan |',
  `urutan` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `tb_layanan` VALUES (1,'Bidang Sekretariat & Umum','fas fa-building','primary','Administrasi dan Tata Usaha|Manajemen Kepegawaian|Pengelolaan Keuangan|Pengelolaan Aset dan Barang|Layanan Umum dan Protokol',1,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(2,'Bidang Pengelolaan & Layanan Informasi Publik','fas fa-info-circle','info','Pengelolaan Informasi Publik|Layanan Informasi dan Dokumentasi|Pengarsipan dan Klasifikasi Dokumen|Layanan Permintaan Informasi Publik|Pengembangan Sistem Informasi',2,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(3,'Bidang Komunikasi Publik dan Kehumasan','fas fa-bullhorn','warning','Komunikasi Publik dan Media Relations|Pengembangan Konten dan Publikasi|Manajemen Media Sosial|Event dan Konferensi Pers|Hubungan Masyarakat',3,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(4,'Bidang TIK','fas fa-laptop','danger','Pengembangan Sistem Informasi|Manajemen Data dan Basis Data|Pengembangan Aplikasi|Infrastruktur Teknologi Informasi|Pelatihan dan Edukasi Digital|Dukungan Teknologi untuk Pemerintah',4,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(5,'Bidang Statistik & Persandian','fas fa-chart-line','secondary','Penyusunan Data Statistik Daerah|Analisis Data untuk Perencanaan|Publikasi Statistik|Konsultasi Statistik|Keamanan Informasi dan Data|Enkripsi dan Dekripsi Data|Perlindungan Rahasia Negara|Audit Keamanan Sistem|Konsultasi TTE|Manajemen Risiko Informasi',5,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(100) NOT NULL,
  `link` varchar(255) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `tb_menu` VALUES (1,'Beranda','#beranda',1,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(2,'Profil','#profil',2,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(3,'Layanan','#layanan',3,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(4,'Galeri','#galery',4,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10'),(5,'Kontak','#kontak',5,'aktif','2026-12-19 11:23:10','2026-12-19 11:23:10');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_tamu` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `instansi` varchar(50) NOT NULL,
  `tujuan` varchar(100) NOT NULL,
  `bidang` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `tb_tamu` VALUES (1,'2025-10-01','Budi Santoso','0812-0000-0001','Dinas Pendidikan','Koordinasi website sekolah','Bidang TIK'),(2,'2025-10-02','Siti Aminah','0812-0000-0002','Kecamatan Karimun','Permohonan data statistik','Bidang Statistik & Persandian'),(3,'2025-10-06','Andi Pratama','0812-0000-0003','RSUD Karimun','Konsultasi jaringan internet','Bidang TIK'),(4,'2025-10-08','Dewi Lestari','0812-0000-0004','Media Lokal Karimun','Peliputan kegiatan dinas','Bidang Komunikasi Publik dan Kehumasan'),(5,'2025-10-10','Rudi Hartono','0812-0000-0005','Bappeda','Permintaan informasi publik','Bidang Pengelolaan dan Layanan Informasi Publik'),(6,'2025-10-14','Nur Aisyah','0812-0000-0006','Dinas Kesehatan','Pengajuan sertifikat TTE','Bidang Statistik & Persandian'),(7,'2025-10-16','Fajar Nugroho','0812-0000-0007','Universitas Mitra','Penyerahan surat magang','Bidang Sekretariat & Umum'),(8,'2025-10-21','Rina Marlina','0812-0000-0008','Kelurahan Tanjung Balai','Konsultasi aplikasi layanan','Bidang TIK'),(9,'2025-10-23','Hendra Wijaya','0812-0000-0009','Dinas Perhubungan','Koordinasi siaran pers','Bidang Komunikasi Publik dan Kehumasan'),(10,'2025-10-28','Maya Sari','0812-0000-0010','BPS Kabupaten','Sinkronisasi data sektoral','Bidang Statistik & Persandian'),(11,'2025-11-03','Yusuf Ramadhan','0812-0000-0011','Dinas Sosial','Permintaan dokumen PPID','Bidang Pengelolaan dan Layanan Informasi Publik'),(12,'2025-11-05','Lina Kurniawati','0812-0000-0012','Sekretariat Daerah','Rapat koordinasi anggaran','Bidang Sekretariat & Umum'),(13,'2025-11-10','Agus Salim','0812-0000-0013','Dinas Pariwisata','Pembuatan email dinas','Bidang TIK'),(14,'2025-11-12','Putri Handayani','0812-0000-0014','Kecamatan Meral','Konsultasi persandian dokumen','Bidang Statistik & Persandian'),(15,'2025-06-10','Eko Saputra','0812-0000-0015','Dinas Pendidikan','Pelatihan admin website','Bidang TIK'),(16,'2025-06-17','Fitri Yuliana','0812-0000-0016','Bappeda','Permintaan data sektoral','Bidang Statistik & Persandian'),(17,'2025-06-25','Joko Susilo','0812-0000-0017','Kecamatan Tebing','Konsultasi jaringan kantor','Bidang TIK'),(18,'2025-07-03','Ratna Dewi','0812-0000-0018','Media Lokal Karimun','Permintaan siaran pers','Bidang Komunikasi Publik dan Kehumasan'),(19,'2025-07-08','Bambang Irawan','0812-0000-0019','Dinas Kesehatan','Pengajuan sertifikat TTE','Bidang Statistik & Persandian'),(20,'2025-07-15','Sri Wahyuni','0812-0000-0020','Universitas Mitra','Pengantar kerja praktik','Bidang Sekretariat & Umum'),(21,'2025-07-22','Hadi Gunawan','0812-0000-0021','Dinas Sosial','Pembuatan aplikasi layanan','Bidang TIK'),(22,'2025-07-29','Wulan Sari','0812-0000-0022','Kecamatan Karimun','Permohonan informasi publik','Bidang Pengelolaan dan Layanan Informasi Publik'),(23,'2025-08-05','Dian Permata','0812-0000-0023','Dinas Pariwisata','Publikasi agenda wisata','Bidang Komunikasi Publik dan Kehumasan'),(24,'2025-08-12','Arif Hidayat','0812-0000-0024','BPS Kabupaten','Rapat data statistik daerah','Bidang Statistik & Persandian'),(25,'2025-08-20','Yuni Astuti','0812-0000-0025','RSUD Karimun','Perpanjangan sertifikat TTE','Bidang Statistik & Persandian'),(26,'2025-08-27','Tono Wibowo','0812-0000-0026','Dinas Perhubungan','Pemasangan jaringan','Bidang TIK'),(27,'2025-09-02','Mega Puspita','0812-0000-0027','Sekretariat Daerah','Koordinasi arsip surat','Bidang Sekretariat & Umum'),(28,'2025-09-09','Rizki Maulana','0812-0000-0028','Dinas Pendidikan','Perbaikan website sekolah','Bidang TIK'),(29,'2025-09-11','Lestari Ningsih','0812-0000-0029','Kelurahan Tanjung Balai','Permintaan dokumen PPID','Bidang Pengelolaan dan Layanan Informasi Publik'),(30,'2025-09-16','Anton Setiawan','0812-0000-0030','Dinas Kesehatan','Integrasi sistem antrean','Bidang TIK'),(31,'2025-09-18','Nia Kurnia','0812-0000-0031','Media Lokal Karimun','Wawancara program dinas','Bidang Komunikasi Publik dan Kehumasan'),(32,'2025-09-24','Surya Darma','0812-0000-0032','Bappeda','Sinkronisasi data pembangunan','Bidang Statistik & Persandian'),(33,'2025-09-30','Indah Lestari','0812-0000-0033','Kecamatan Meral','Pembuatan email dinas','Bidang TIK'),(34,'2025-11-13','Galih Prakoso','0812-0000-0034','Dinas Pendidikan','Konsultasi aplikasi absensi','Bidang TIK'),(35,'2025-11-13','Vina Oktavia','0812-0000-0035','RSUD Karimun','Peliputan layanan baru','Bidang Komunikasi Publik dan Kehumasan');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `username` varchar(25) NOT NULL,
  `paswd` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `level` int(1) NOT NULL,
  `ket` varchar(50) NOT NULL,
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `foto_profil` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `user` VALUES ('admin','62cc2d8b4bf2d8728120d052163a77df','admin@contoh.id','Admin Demo',1,'Staff Staper','2026-12-19 11:23:10',NULL),('petugas','62cc2d8b4bf2d8728120d052163a77df','petugas@contoh.id','Petugas Demo',2,'Petugas Front Office','2026-12-19 11:23:10',NULL);
