-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 08:53 AM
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
-- Database: `kawan_hiking`
--

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_trip`
--

CREATE TABLE `pendaftaran_trip` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_whatsapp` varchar(15) NOT NULL,
  `jenis_kelamin` enum('laki laki','perempuan') NOT NULL,
  `gunung` varchar(30) NOT NULL,
  `tanggal_berangkat` date NOT NULL,
  `jumlah_peserta` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `harga_per_orang` int(10) UNSIGNED NOT NULL,
  `total_biaya` int(10) UNSIGNED NOT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('menunggu','dibayar','dibatalkan') NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `pendaftaran_trip`
--

INSERT INTO `pendaftaran_trip` (`id`, `nama_lengkap`, `email`, `no_whatsapp`, `jenis_kelamin`, `gunung`, `tanggal_berangkat`, `jumlah_peserta`, `harga_per_orang`, `total_biaya`, `catatan`, `status`, `dibuat_pada`) VALUES
(1, 'arin', 'arin@gmail.com', '08912345678', 'perempuan', 'sumbing', '2026-12-17', 2, 150000, 300000, NULL, 'dibayar', '2026-12-15 08:21:00'),
(2, 'arini', 'arin@gmail.com', '08912345678', 'perempuan', 'andong', '2026-12-17', 2, 150000, 300000, NULL, 'menunggu', '2026-12-15 08:33:42'),
(3, 'dapa sandika putri', 'dapa@gmail.com', '082416784520', 'perempuan', 'kembang', '2026-12-29', 3, 150000, 450000, 'sepele', 'menunggu', '2026-12-16 07:40:30');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gunung` varchar(30) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `komentar` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id`, `user_id`, `gunung`, `rating`, `komentar`, `created_at`, `updated_at`) VALUES
(3, 4, 'kembang', 5, 'ada penampakannya', '2026-12-16 07:41:13', '2026-12-16 07:41:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expired` datetime DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `password`, `reset_token`, `reset_expired`, `dibuat_pada`) VALUES
(2, 'arini tria', 'arin@gmail.com', '$2y$10$CcmO1H2kl9HqCvre89iTJ.ezJySGl2Z.uRIBeswhyXcxdNY8NZglC', NULL, NULL, '2026-12-15 08:32:42'),
(3, 'nortxy', 'gggaming123@gmail.com', '$2y$10$c52YtNuAlkUE7kW8H4OHeeLqi/orKo3MYDPJVFbOa6/x4fRcGOcG2', NULL, NULL, '2026-12-16 03:35:22'),
(4, 'dapa', 'dapa@gmail.com', '$2y$10$ARvG0pN7Qmac9zQ0BGHCp.gZzhcswsh617yd.mpjhNGoEFXIpb5Oi', NULL, NULL, '2026-12-16 07:23:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pendaftaran_trip`
--
ALTER TABLE `pendaftaran_trip`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tanggal, idx_email` (`tanggal_berangkat`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pendaftaran_trip`
--
ALTER TABLE `pendaftaran_trip`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
