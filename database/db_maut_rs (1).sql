-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 10, 2025 at 11:21 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.10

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
(1, 1, 1, '350.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(2, 1, 2, '100.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(3, 1, 3, '400.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(4, 1, 4, '6.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(5, 1, 5, '35.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(6, 1, 6, '12.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(7, 2, 1, '300.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(8, 2, 2, '80.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(9, 2, 3, '380.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(10, 2, 4, '4.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(11, 2, 5, '30.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(12, 2, 6, '10.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(13, 3, 1, '250.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(14, 3, 2, '50.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(15, 3, 3, '300.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(16, 3, 4, '7.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(17, 3, 5, '40.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(18, 3, 6, '15.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(19, 4, 1, '200.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(20, 4, 2, '30.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(21, 4, 3, '250.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(22, 4, 4, '5.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(23, 4, 5, '25.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(24, 4, 6, '9.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(25, 5, 1, '180.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(26, 5, 2, '70.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(27, 5, 3, '220.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(28, 5, 4, '3.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(29, 5, 5, '20.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51'),
(30, 5, 6, '8.00', 2025, '2025-09-10 22:45:51', '2025-09-10 22:45:51');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_maut`
--

CREATE TABLE `hasil_maut` (
  `id` int NOT NULL,
  `rs_id` int NOT NULL,
  `nilai_utilitas` decimal(10,6) NOT NULL,
  `ranking` int NOT NULL,
  `tahun` year NOT NULL,
  `tanggal_hitung` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `hasil_maut`
--

INSERT INTO `hasil_maut` (`id`, `rs_id`, `nilai_utilitas`, `ranking`, `tahun`, `tanggal_hitung`, `created_at`) VALUES
(1, 1, '0.664286', 1, 2025, '2025-09-11', '2025-09-10 23:02:13'),
(2, 2, '0.611613', 2, 2025, '2025-09-11', '2025-09-10 23:02:13'),
(3, 4, '0.481268', 3, 2025, '2025-09-11', '2025-09-10 23:02:13'),
(4, 3, '0.414893', 4, 2025, '2025-09-11', '2025-09-10 23:02:13'),
(5, 5, '0.342857', 5, 2025, '2025-09-11', '2025-09-10 23:02:13');

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int NOT NULL,
  `kode_kriteria` varchar(10) COLLATE utf8mb3_swedish_ci NOT NULL,
  `nama_kriteria` varchar(100) COLLATE utf8mb3_swedish_ci NOT NULL,
  `bobot` decimal(3,2) NOT NULL,
  `jenis` enum('benefit','cost') COLLATE utf8mb3_swedish_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `kode_kriteria`, `nama_kriteria`, `bobot`, `jenis`, `created_at`, `updated_at`) VALUES
(1, 'C1', 'Jumlah Pemakaian', '0.20', 'benefit', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(2, 'C2', 'Jumlah Persediaan', '0.10', 'cost', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(3, 'C3', 'Jumlah Permintaan', '0.25', 'benefit', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(4, 'C4', 'Kepadatan Jalan', '0.15', 'benefit', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(5, 'C5', 'Waktu Tempuh', '0.15', 'cost', '2025-09-10 22:33:54', '2025-09-10 22:33:54'),
(6, 'C6', 'Jarak Dari UTD', '0.15', 'cost', '2025-09-10 22:33:54', '2025-09-10 22:33:54');

-- --------------------------------------------------------

--
-- Table structure for table `rumah_sakit`
--

CREATE TABLE `rumah_sakit` (
  `id` int NOT NULL,
  `kode_rs` varchar(10) COLLATE utf8mb3_swedish_ci NOT NULL,
  `nama_rs` varchar(100) COLLATE utf8mb3_swedish_ci NOT NULL,
  `alamat` text COLLATE utf8mb3_swedish_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `rumah_sakit`
--

INSERT INTO `rumah_sakit` (`id`, `kode_rs`, `nama_rs`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'A1', 'RSUD Cut Meutia', 'Lhokseumawe, Aceh Utara', '2025-09-10 22:40:06', '2025-09-10 22:40:06'),
(2, 'A2', 'RSU Kesrem', 'Lhokseumawe, Aceh Utara', '2025-09-10 22:40:06', '2025-09-10 22:40:06'),
(3, 'A3', 'RS Muhammadiyah', 'Lhokseumawe, Aceh Utara', '2025-09-10 22:40:06', '2025-09-10 22:40:06'),
(4, 'A4', 'RS Bunda', 'Lhokseumawe, Aceh Utara', '2025-09-10 22:40:06', '2025-09-10 22:40:06'),
(5, 'A5', 'RS Bhayangkara', 'Lhokseumawe, Aceh Utara', '2025-09-10 22:40:06', '2025-09-10 22:40:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb3_swedish_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb3_swedish_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb3_swedish_ci NOT NULL,
  `jabatan` varchar(50) COLLATE utf8mb3_swedish_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb3_swedish_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `jabatan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', 'Administrator Sistem', 'Admin', 'aktif', '2025-09-10 21:39:52', '2025-09-10 21:39:52');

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
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `evaluasi`
--
ALTER TABLE `evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `hasil_maut`
--
ALTER TABLE `hasil_maut`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rumah_sakit`
--
ALTER TABLE `rumah_sakit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
