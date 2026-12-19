-- Data contoh untuk demo online. Semua nama, nomor HP, dan email di sini fiktif.
DELETE FROM user;
INSERT INTO user (username, paswd, email, nama, level, ket, foto_profil) VALUES
('admin',   MD5('demo123'), 'admin@contoh.id',   'Admin Demo',   1, 'Staff Staper',         NULL),
('petugas', MD5('demo123'), 'petugas@contoh.id', 'Petugas Demo', 2, 'Petugas Front Office', NULL);

DELETE FROM tb_tamu;
INSERT INTO tb_tamu (id, tanggal, nama, alamat, instansi, tujuan, bidang) VALUES
(1,  '2025-10-01', 'Budi Santoso',     '0812-0000-0001', 'Dinas Pendidikan',        'Koordinasi website sekolah',    'Bidang TIK'),
(2,  '2025-10-02', 'Siti Aminah',      '0812-0000-0002', 'Kecamatan Karimun',       'Permohonan data statistik',     'Bidang Statistik & Persandian'),
(3,  '2025-10-06', 'Andi Pratama',     '0812-0000-0003', 'RSUD Karimun',            'Konsultasi jaringan internet',  'Bidang TIK'),
(4,  '2025-10-08', 'Dewi Lestari',     '0812-0000-0004', 'Media Lokal Karimun',     'Peliputan kegiatan dinas',      'Bidang Komunikasi Publik dan Kehumasan'),
(5,  '2025-10-10', 'Rudi Hartono',     '0812-0000-0005', 'Bappeda',                 'Permintaan informasi publik',   'Bidang Pengelolaan dan Layanan Informasi Publik'),
(6,  '2025-10-14', 'Nur Aisyah',       '0812-0000-0006', 'Dinas Kesehatan',         'Pengajuan sertifikat TTE',      'Bidang Statistik & Persandian'),
(7,  '2025-10-16', 'Fajar Nugroho',    '0812-0000-0007', 'Universitas Mitra',       'Penyerahan surat magang',       'Bidang Sekretariat & Umum'),
(8,  '2025-10-21', 'Rina Marlina',     '0812-0000-0008', 'Kelurahan Tanjung Balai', 'Konsultasi aplikasi layanan',   'Bidang TIK'),
(9,  '2025-10-23', 'Hendra Wijaya',    '0812-0000-0009', 'Dinas Perhubungan',       'Koordinasi siaran pers',        'Bidang Komunikasi Publik dan Kehumasan'),
(10, '2025-10-28', 'Maya Sari',        '0812-0000-0010', 'BPS Kabupaten',           'Sinkronisasi data sektoral',    'Bidang Statistik & Persandian'),
(11, '2025-11-03', 'Yusuf Ramadhan',   '0812-0000-0011', 'Dinas Sosial',            'Permintaan dokumen PPID',       'Bidang Pengelolaan dan Layanan Informasi Publik'),
(12, '2025-11-05', 'Lina Kurniawati',  '0812-0000-0012', 'Sekretariat Daerah',      'Rapat koordinasi anggaran',     'Bidang Sekretariat & Umum'),
(13, '2025-11-10', 'Agus Salim',       '0812-0000-0013', 'Dinas Pariwisata',        'Pembuatan email dinas',         'Bidang TIK'),
(14, '2025-11-12', 'Putri Handayani',  '0812-0000-0014', 'Kecamatan Meral',         'Konsultasi persandian dokumen', 'Bidang Statistik & Persandian');
