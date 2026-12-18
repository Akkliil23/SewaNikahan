-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260920.b442fbfd85
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 04:13 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sewa_nikahan`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--
CREATE TABLE `barang` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `harga_sewa` int NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama`, `jenis`, `stok`, `harga_sewa`, `foto`) VALUES
(2, 'Kursi', 'Kayu', 255, 25000, 'kursi.jpg'),
(4, 'Meja Muter', 'Besi', 20, 100000, 'meja.jpg'),
(5, 'Hordeng Jumbo', 'Sutra', 1000, 5000, NULL),
(6, 'Tenda', 'Polyster', 455, 245000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--
CREATE TABLE `penyewa` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id`, `nama`, `hp`, `alamat`) VALUES
(1, 'Akliil Quthb Aufaa', '51655', ''),
(2, 'irfan', '244214', ''),
(3, 'irfan', '51623155', ''),
(4, 'irfansa', '230123', ''),
(5, 'irfan22', '231312', ''),
(6, 'irfan3', '51655', ''),
(7, 'tgar', '21543', ''),
(8, 'sadw231', '123', ''),
(9, 'irfan', '51655', ''),
(10, 'irfan', '230123', ''),
(11, 'irfan', '34124', ''),
(12, 'aji', '02891', ''),
(13, 'Akliil Quthb Aufaa', '2131', ''),
(14, 'irrfa', '2221', '');

-- --------------------------------------------------------

--
-- Table structure for table `sewa`
--
CREATE TABLE `sewa` (
  `id` int NOT NULL,
  `penyewa_id` int NOT NULL,
  `barang_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `tgl_acara` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `total` int NOT NULL DEFAULT '0',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Disewa',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `kondisi` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Baik',
  `denda` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sewa`
--

INSERT INTO `sewa` (`id`, `penyewa_id`, `barang_id`, `jumlah`, `tgl_acara`, `tgl_kembali`, `total`, `status`, `dibuat_pada`, `kondisi`, `denda`) VALUES
(24, 11, 2, 2, '2026-12-17', '2026-12-18', 90000, 'Selesai', '2026-12-17 08:17:32', 'Hilang', 50000),
(26, 13, 2, 22, '2026-12-17', '2026-12-19', 1650000, 'Selesai', '2026-12-17 10:51:39', 'Baik', 40000),
(27, 14, 2, 2, '2026-12-17', '2026-12-18', 100000, 'Disewa', '2026-12-17 11:05:42', 'Baik', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$6OEVQmASgWmXZaKe2aKYeOziamjwODXp3DmgaOmkFV68mmcU8oY.C', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sewa`
--
ALTER TABLE `sewa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penyewa_id` (`penyewa_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `sewa`
--
ALTER TABLE `sewa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sewa`
--
ALTER TABLE `sewa`
  ADD CONSTRAINT `sewa_ibfk_1` FOREIGN KEY (`penyewa_id`) REFERENCES `penyewa` (`id`),
  ADD CONSTRAINT `sewa_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
