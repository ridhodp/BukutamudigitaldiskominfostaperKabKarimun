-- phpMyAdmin SQL Dump
-- version 4.7.9
-- https://www.phpmyadmin.net/
--
--
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
--
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
--
--
--
--
--
-- --------------------------------------------------------
--
--
--
-- Struktur dari tabel `tb_tamu`
--
--
CREATE TABLE `tb_tamu` (
  `id` int(5) NOT NULL,
  `tanggal` date NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `instansi` varchar(50) NOT NULL,
  `tujuan` varchar(100) NOT NULL,
  `bidang` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
--
--
-- Dumping data untuk tabel `tb_tamu`
--
--
INSERT INTO `tb_tamu` (`id`, `tanggal`, `nama`, `alamat`, `instansi`, `tujuan`, `bidang`) VALUES
(14, '2025-10-19', 'Pak Parul', '0812345678910', 'Diskominfo Bid Staper', 'Konsultasi TTE', 'Bidang Statistik & Persandian'),
(15, '2025-10-20', 'Pak Amri', '0812345678910', 'Kepsi persandian', 'Konsultasi TTE', 'Bidang Statistik & Persandian');
--
-- --------------------------------------------------------
--
--
-- Struktur dari tabel `user`
--
--
CREATE TABLE `user` (
  `username` varchar(25) NOT NULL,
  `paswd` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `level` int(1) NOT NULL,
  `ket` varchar(50) NOT NULL,
  `last_activity` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `foto_profil` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
--
--
-- Dumping data untuk tabel `user`
--
--
-- Akun awal: username admin, password admin12345. Ganti password ini segera setelah masuk.
INSERT INTO `user` (`username`, `paswd`, `email`, `nama`, `level`, `ket`, `foto_profil`) VALUES
('admin', '$2y$10$dHb/ifccrpJYM4U96q.Qx.iRtPWuqmgi4PzeNj0QYt2j29ONzTgmy', 'admin@contoh.id', 'Admin', 1, 'Administrator', NULL);

-- --------------------------------------------------------
--
--
-- Indexes for dumped tables
--
--
--
-- Indeks untuk tabel `tb_tamu`
--
ALTER TABLE `tb_tamu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`);
--
-- --------------------------------------------------------
--
--
-- AUTO_INCREMENT untuk tabel yang dibuang (sudah diperbaiki)
--
--
--
-- AUTO_INCREMENT untuk tabel `tb_tamu`
--
ALTER TABLE `tb_tamu`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

COMMIT;
--
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
--
--