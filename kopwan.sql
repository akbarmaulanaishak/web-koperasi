-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 04:06 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kopwan`
--

-- --------------------------------------------------------

--
-- Table structure for table `angsuran`
--

CREATE TABLE `angsuran` (
  `id` int(11) NOT NULL,
  `pinjaman_id` int(11) NOT NULL,
  `bulan_ke` int(11) NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `status` enum('Belum Lunas','Menunggu Verifikasi','Lunas') NOT NULL DEFAULT 'Belum Lunas',
  `tanggal_bayar` date DEFAULT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `is_notified` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `angsuran`
--

INSERT INTO `angsuran` (`id`, `pinjaman_id`, `bulan_ke`, `jumlah_bayar`, `status`, `tanggal_bayar`, `bukti_transfer`, `is_notified`) VALUES
(25, 6, 1, 166666.67, 'Lunas', '2026-10-20', NULL, 1),
(26, 6, 2, 166666.67, 'Lunas', '2026-11-30', 'bukti_transfer/pkl8nGdg4atLYPfcHjgebqs7U8whs0EWyYPdV0Qo.png', 1),
(27, 6, 3, 166666.67, 'Lunas', '2026-11-30', 'bukti_transfer/iXUEgAr18lBxTDIUU4uh05KWwKm4PZYEzmnLgvL5.png', 1),
(28, 6, 4, 166666.67, 'Lunas', '2026-11-30', 'bukti_transfer/dPoaiKFtTg4R4wzuaaLEXXlpK5PHFY44vNkgipgj.png', 1),
(29, 6, 5, 166666.67, 'Lunas', '2026-11-30', 'bukti_transfer/NClEBx45zOTAmc009ZCu7P2YJfCsVHX9vLzC5IdJ.png', 1),
(30, 6, 6, 166666.67, 'Lunas', '2026-12-01', 'bukti_transfer/z95nWV858wbzdoA5L3J4pOVZQ4vh78T5936Hs4Ab.png', 1),
(31, 6, 7, 166666.67, 'Menunggu Verifikasi', '2026-12-01', 'bukti_transfer/z95nWV858wbzdoA5L3J4pOVZQ4vh78T5936Hs4Ab.png', 1),
(32, 6, 8, 166666.67, 'Menunggu Verifikasi', '2026-12-01', 'bukti_transfer/z95nWV858wbzdoA5L3J4pOVZQ4vh78T5936Hs4Ab.png', 1),
(33, 6, 9, 166666.67, 'Menunggu Verifikasi', '2026-12-01', 'bukti_transfer/z95nWV858wbzdoA5L3J4pOVZQ4vh78T5936Hs4Ab.png', 1),
(34, 6, 10, 166666.67, 'Menunggu Verifikasi', '2026-12-01', 'bukti_transfer/z95nWV858wbzdoA5L3J4pOVZQ4vh78T5936Hs4Ab.png', 1),
(35, 6, 11, 166666.67, 'Menunggu Verifikasi', '2026-12-01', 'bukti_transfer/z95nWV858wbzdoA5L3J4pOVZQ4vh78T5936Hs4Ab.png', 1),
(36, 6, 12, 166666.67, 'Lunas', '2026-12-01', NULL, 1),
(49, 8, 1, 83333.33, 'Lunas', '2026-11-29', NULL, 1),
(50, 8, 2, 83333.33, 'Belum Lunas', NULL, NULL, 1),
(51, 8, 3, 83333.33, 'Belum Lunas', NULL, NULL, 1),
(52, 11, 1, 1333333.33, 'Belum Lunas', NULL, NULL, 1),
(53, 11, 2, 1333333.33, 'Belum Lunas', NULL, NULL, 1),
(54, 11, 3, 1333333.33, 'Belum Lunas', NULL, NULL, 1),
(55, 9, 1, 1000000.00, 'Belum Lunas', NULL, NULL, 1),
(56, 9, 2, 1000000.00, 'Belum Lunas', NULL, NULL, 1),
(57, 9, 3, 1000000.00, 'Belum Lunas', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pinjaman`
--

CREATE TABLE `pinjaman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `jumlah_pinjaman` decimal(15,2) NOT NULL,
  `tenor` int(11) DEFAULT 12,
  `tanggal_pinjam` date NOT NULL,
  `status` enum('pending','disetujui','lunas','ditolak') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `user_id`, `jumlah_pinjaman`, `tenor`, `tanggal_pinjam`, `status`, `created_at`) VALUES
(1, 1, 5000000.00, 12, '2026-10-20', 'disetujui', '2026-10-20 13:26:05'),
(6, 4, 2000000.00, 12, '2026-11-12', 'disetujui', '2026-10-20 17:11:04'),
(8, 6, 250000.00, 3, '2026-01-08', 'disetujui', '2026-11-29 05:40:13'),
(9, 4, 3000000.00, 3, '2026-11-30', 'disetujui', '2026-11-30 08:04:42'),
(11, 6, 4000000.00, 3, '2026-01-01', 'disetujui', '2026-11-30 19:06:59'),
(12, 4, 3000000.00, 6, '2026-06-01', 'ditolak', '2026-11-30 19:08:47');

-- --------------------------------------------------------

--
-- Table structure for table `simpanan`
--

CREATE TABLE `simpanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `jenis_simpanan` enum('pokok','wajib','sukarela') NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `tanggal_simpan` date NOT NULL,
  `status` enum('pending','disetujui','ditolak') NOT NULL DEFAULT 'disetujui',
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `is_notified` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `simpanan`
--

INSERT INTO `simpanan` (`id`, `user_id`, `jenis_simpanan`, `jumlah`, `tanggal_simpan`, `status`, `bukti_transfer`, `is_notified`, `created_at`) VALUES
(2, 1, 'wajib', 200000.00, '2026-10-20', 'disetujui', NULL, 1, '2026-10-20 13:26:05'),
(5, 4, 'pokok', 100000.00, '2026-10-20', 'disetujui', NULL, 1, '2026-10-20 17:11:50'),
(6, 4, 'wajib', 200000.00, '2026-10-20', 'disetujui', NULL, 1, '2026-10-20 17:11:50'),
(7, 4, 'pokok', 100000.00, '2026-11-20', 'disetujui', NULL, 1, '2026-10-20 17:12:24'),
(8, 4, 'wajib', 200000.00, '2026-11-20', 'disetujui', NULL, 1, '2026-10-20 17:12:24'),
(9, 4, 'sukarela', 500000.00, '2026-11-20', 'disetujui', NULL, 1, '2026-10-20 17:12:24'),
(10, 6, 'pokok', 50000.00, '2026-01-07', 'disetujui', NULL, 1, '2026-11-29 05:44:50'),
(11, 4, 'pokok', 100000.00, '2026-11-30', 'ditolak', 'bukti_simpanan/kzNgMtUODD2TQg9hYwL3Azrf3AhncXFXhymvLzRe.png', 1, '2026-11-30 12:54:44'),
(12, 4, 'sukarela', 30000.00, '2026-11-30', 'disetujui', 'bukti_simpanan/kzNgMtUODD2TQg9hYwL3Azrf3AhncXFXhymvLzRe.png', 1, '2026-11-30 12:54:44'),
(13, 4, 'sukarela', 50000.00, '2026-06-01', 'disetujui', 'bukti_simpanan/kGK2Jl5jZvz66cxCwFGfpzLXIo7vYT7O1hODC7Rn.png', 1, '2026-11-30 19:10:13'),
(14, 1, 'wajib', 4000000.00, '2026-12-01', 'disetujui', NULL, 1, '2026-11-30 19:13:22'),
(15, 8, 'wajib', 3500000.00, '2026-12-01', 'disetujui', NULL, 1, '2026-11-30 19:15:20'),
(16, 4, 'pokok', 900000.00, '2026-12-05', 'disetujui', 'bukti_simpanan/NIcKdqUXbhglfN9U7P1q0kBWeZ9gYprzAlE5e5PG.png', 0, '2026-12-05 05:12:39'),
(17, 4, 'sukarela', 700000.00, '2026-12-05', 'disetujui', 'bukti_simpanan/NIcKdqUXbhglfN9U7P1q0kBWeZ9gYprzAlE5e5PG.png', 0, '2026-12-05 05:12:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_ktp` varchar(16) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pengurus','anggota') DEFAULT 'anggota',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `no_ktp`, `jenis_kelamin`, `alamat`, `no_hp`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Siti Aminah', NULL, 'P', 'Jl. Mawar No. 12, Surabaya', NULL, 'admin@kopwan.com', '$2y$12$3jetU4PRVP7cP/99AzOYUuszeaBU90sQYe8FPUVwy1iZU8jQE6O/W', 'admin', '2026-10-20 12:45:40'),
(4, 'anita', NULL, 'P', 'jl amanda no.88', '085974278543', 'anita@gmail.com', '$2y$12$dAOWRsXKQPipJ7Zg3OWx4OQ1h6r81HvyqN9e/hJfiZ28u5dy2tOPS', 'anggota', '2026-10-20 17:10:32'),
(5, 'melisa', NULL, 'P', 'jl anggrek no 44', '086543275643', 'melis85@gmail.com', '$2y$12$6PxlRu1IxmRkD1koDKnUL./5ur7s.BnbhieEzoO4AQBK2F24vTXGK', 'anggota', '2026-10-22 02:49:22'),
(6, 'si  yolo ganteng', NULL, 'L', 'jl bambang barat', '0987654231', 'paijo@gmail.com', '$2y$12$Yppf2pn2car1iQoPWc8JPO1d2D526DqTYzssl8HrAPO0.5A3pfvGG', 'anggota', '2026-11-29 05:38:24'),
(8, 'kasih', NULL, 'P', 'jl siapa', '0766543', 'kasih@gmail.com', '$2y$12$ss9YltmaXWnES7ZJ9dSqDebC9MwX2ne8LuyuIhIR2iliTmRCELJnC', 'anggota', '2026-11-30 19:14:47'),
(9, 'Kiko cantik', '4545454545454554', 'P', 'jl.bambamh hasil', '098213451', 'cantik@gmail.com', '$2y$12$iBK.vEsmDZCx/llWVLPFXOC0BV.9OdAa7RS3fKGFBpa1fb3HVWf8.', 'anggota', '2026-12-06 19:45:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pinjaman_id` (`pinjaman_id`);

--
-- Indexes for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `simpanan`
--
ALTER TABLE `simpanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `angsuran`
--
ALTER TABLE `angsuran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `simpanan`
--
ALTER TABLE `simpanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD CONSTRAINT `angsuran_ibfk_1` FOREIGN KEY (`pinjaman_id`) REFERENCES `pinjaman` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD CONSTRAINT `pinjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `simpanan`
--
ALTER TABLE `simpanan`
  ADD CONSTRAINT `simpanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
