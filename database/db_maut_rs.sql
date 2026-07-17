-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 17, 2026 at 06:54 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_maut_rs`
--

-- --------------------------------------------------------

--
-- Table structure for table `evaluasi`
--

CREATE TABLE `evaluasi` (
  `id` int NOT NULL,
  `rs_id` int NOT NULL,
  `kriteria_id` int NOT NULL,
  `nilai` decimal(10,2) NOT NULL,
  `tahun` year NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `evaluasi`
--

INSERT INTO `evaluasi` (`id`, `rs_id`, `kriteria_id`, `nilai`, `tahun`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1567.00, '2025', '2026-05-16 03:48:05', '2026-07-17 06:36:39'),
(2, 1, 2, 20.00, '2025', '2026-05-16 03:48:05', '2026-07-17 06:36:39'),
(3, 1, 3, 1620.00, '2025', '2026-05-16 03:48:05', '2026-07-17 06:36:39'),
(4, 1, 4, 5.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(5, 1, 5, 12.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(6, 1, 6, 7.60, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(7, 2, 1, 238.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(8, 2, 2, 8.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(9, 2, 3, 250.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(10, 2, 4, 4.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(11, 2, 5, 4.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(12, 2, 6, 2.10, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(13, 3, 1, 203.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(14, 3, 2, 10.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(15, 3, 3, 210.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(16, 3, 4, 4.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(17, 3, 5, 20.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(18, 3, 6, 13.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(19, 4, 1, 184.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(20, 4, 2, 5.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(21, 4, 3, 190.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(22, 4, 4, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(23, 4, 5, 5.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(24, 4, 6, 2.50, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(25, 5, 1, 126.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(26, 5, 2, 6.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(27, 5, 3, 130.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(28, 5, 4, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(29, 5, 5, 5.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(30, 5, 6, 2.40, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(37, 7, 1, 73.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(38, 7, 2, 4.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(39, 7, 3, 80.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(40, 7, 4, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(41, 7, 5, 5.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(42, 7, 6, 2.20, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(43, 8, 1, 52.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(44, 8, 2, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(45, 8, 3, 60.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(46, 8, 4, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(47, 8, 5, 48.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(48, 8, 6, 35.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(49, 9, 1, 52.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(50, 9, 2, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(51, 9, 3, 55.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(52, 9, 4, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(53, 9, 5, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(54, 9, 6, 1.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(55, 10, 1, 48.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(56, 10, 2, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(57, 10, 3, 50.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(58, 10, 4, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(59, 10, 5, 5.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(60, 10, 6, 2.20, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(61, 11, 1, 39.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(62, 11, 2, 4.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(63, 11, 3, 45.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(64, 11, 4, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(65, 11, 5, 50.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(66, 11, 6, 35.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(67, 12, 1, 39.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(68, 12, 2, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(69, 12, 3, 40.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(70, 12, 4, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(71, 12, 5, 40.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(72, 12, 6, 28.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(73, 13, 1, 32.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(74, 13, 2, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(75, 13, 3, 35.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(76, 13, 4, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(77, 13, 5, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(78, 13, 6, 1.30, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(79, 14, 1, 18.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(80, 14, 2, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(81, 14, 3, 20.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(82, 14, 4, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(83, 14, 5, 25.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(84, 14, 6, 16.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(85, 15, 1, 14.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(86, 15, 2, 1.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(87, 15, 3, 15.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(88, 15, 4, 2.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(89, 15, 5, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(90, 15, 6, 1.20, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(91, 16, 1, 9.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(92, 16, 2, 1.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(93, 16, 3, 10.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(94, 16, 4, 3.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(95, 16, 5, 4.00, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(96, 16, 6, 1.90, '2025', '2026-05-16 03:48:05', '2026-05-16 03:48:05');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_maut`
--

CREATE TABLE `hasil_maut` (
  `id` int NOT NULL,
  `rs_id` int NOT NULL,
  `nilai_utilitas` decimal(10,2) NOT NULL,
  `ranking` int NOT NULL,
  `tahun` year NOT NULL,
  `tanggal_hitung` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int NOT NULL,
  `kode_kriteria` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `nama_kriteria` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `bobot` decimal(3,2) NOT NULL,
  `jenis` enum('benefit','cost') CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `kode_kriteria`, `nama_kriteria`, `bobot`, `jenis`, `created_at`, `updated_at`) VALUES
(1, 'C1', 'Jumlah Pemakaian', 0.20, 'benefit', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(2, 'C2', 'Jumlah Persediaan', 0.10, 'benefit', '2025-09-10 22:33:54', '2026-05-16 03:18:59'),
(3, 'C3', 'Jumlah Permintaan', 0.25, 'benefit', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(4, 'C4', 'Kepadatan Jalan', 0.15, 'benefit', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(5, 'C5', 'Waktu Tempuh', 0.15, 'cost', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(6, 'C6', 'Jarak Dari UTD', 0.15, 'cost', '2025-09-10 22:33:54', '2025-09-10 22:33:54');

-- --------------------------------------------------------

--
-- Table structure for table `rumah_sakit`
--

CREATE TABLE `rumah_sakit` (
  `id` int NOT NULL,
  `kode_rs` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `nama_rs` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `rumah_sakit`
--

INSERT INTO `rumah_sakit` (`id`, `kode_rs`, `nama_rs`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'RS01', 'RS. CUT MEUTIA', 'Aceh Utara', '2026-05-16 03:48:05', '2026-07-17 06:36:39'),
(2, 'RS02', 'BPJS RS. MELATI', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(3, 'RS03', 'BPJS RS. ARUN', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(4, 'RS04', 'BPJS RS. PMI', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(5, 'RS05', 'BPJS RS. TNI', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(7, 'RS07', 'Rs. Sakinah', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(8, 'RS08', 'Rs. Azzahra Lhokseukon', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(9, 'RS09', 'Klinik Ayah Bunda', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(10, 'RS10', 'BPJS RSIA Abby', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(11, 'RS11', 'RS. ZUBIR MAHMUD', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(12, 'RS12', 'RSUD SAS', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(13, 'RS13', 'BPJS RS. MMC', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(14, 'RS14', 'BPJS RS. Prima Inti Medika', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(15, 'RS15', 'Rs. Az Zuhra', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05'),
(16, 'RS16', 'BPJS RS BUNDA', 'Aceh Utara', '2026-05-16 03:48:05', '2026-05-16 03:48:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb3_swedish_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `nama_lengkap` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `jabatan` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci DEFAULT 'aktif',
  `reset_token` varchar(100) COLLATE utf8mb3_swedish_ci DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `nama_lengkap`, `jabatan`, `status`, `reset_token`, `reset_token_expiry`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'nabilabudiman452@gmail.com', '$2y$10$KD4j0sgkE/h18P2aqRjxEeOtixFFJ8DMrAv8YhghUUtOxIMBuyYEW', 'Administrator Sistem', 'Admin', 'aktif', 'fe0d53af9b3476c7bbaa18553f51baf6f8ff106c7d4d2f96100225a58e078c05', '2026-07-17 14:45:25', '2025-09-10 21:39:52', '2026-07-17 06:45:25'),
(3, 'synectra', 'synectra24@gmail.com', '$2y$10$.cCA5UMPcqj5Hxq7IJjDD.5peOY602Z4XDtDuFLgtJzAa9j48M4f6', 'Synectra', 'Operator', 'aktif', 'cc2023be9edd8f42c7cb67f667a388abad3ce9bb31a82c21928b357255401387', '2026-07-17 14:49:50', '2026-07-17 06:49:47', '2026-07-17 06:49:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `evaluasi`
--
ALTER TABLE `evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_evaluation` (`rs_id`,`kriteria_id`,`tahun`),
  ADD KEY `kriteria_id` (`kriteria_id`);

--
-- Indexes for table `hasil_maut`
--
ALTER TABLE `hasil_maut`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rs_id` (`rs_id`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kriteria` (`kode_kriteria`);

--
-- Indexes for table `rumah_sakit`
--
ALTER TABLE `rumah_sakit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_rs` (`kode_rs`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `uniq_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `evaluasi`
--
ALTER TABLE `evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `hasil_maut`
--
ALTER TABLE `hasil_maut`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rumah_sakit`
--
ALTER TABLE `rumah_sakit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `evaluasi`
--
ALTER TABLE `evaluasi`
  ADD CONSTRAINT `evaluasi_ibfk_1` FOREIGN KEY (`rs_id`) REFERENCES `rumah_sakit` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluasi_ibfk_2` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hasil_maut`
--
ALTER TABLE `hasil_maut`
  ADD CONSTRAINT `hasil_maut_ibfk_1` FOREIGN KEY (`rs_id`) REFERENCES `rumah_sakit` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
