-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 11, 2026 at 09:23 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel-portofolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `halaman`
--

CREATE TABLE `halaman` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `halaman`
--

INSERT INTO `halaman` (`id`, `judul`, `isi`, `created_at`, `updated_at`) VALUES
(5, 'agus yanto', '<p>ganteng <b>lu banget sihhhhhh</b></p><p><b><br></b></p><p><b><br></b></p>', '2026-01-08 03:25:25', '2026-01-08 05:36:02'),
(6, 'sukma', '<p>au</p><p><br></p>', '2026-01-11 04:24:35', '2026-01-11 04:24:35'),
(7, 'awards', '<ul><li>juara sepak bola</li><li>juara volly</li><li>juara renang</li></ul>', '2026-01-11 05:59:05', '2026-01-11 05:59:05');

-- --------------------------------------------------------

--
-- Table structure for table `metadata`
--

CREATE TABLE `metadata` (
  `id` bigint UNSIGNED NOT NULL,
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `metadata`
--

INSERT INTO `metadata` (`id`, `meta_key`, `meta_value`, `created_at`, `updated_at`) VALUES
(1, '_languages', 'php, html5, java, aftereffects, android, css3', '2026-01-10 10:32:22', '2026-01-11 07:14:11'),
(2, '_workflow', '<p><br></p><ul><li>java</li><li>jawaaaaaa</li></ul>', '2026-01-10 10:32:22', '2026-01-11 07:12:12'),
(3, '_foto', '20260110200953.jpg', '2026-01-10 13:09:53', '2026-01-10 13:09:53'),
(4, '_email', 'agusyanti2719@gmail.com', '2026-01-10 13:09:53', '2026-01-10 13:09:53'),
(5, '_kota', 'sleman', '2026-01-10 13:42:47', '2026-01-10 13:42:47'),
(6, '_provinsi', 'diy', '2026-01-10 13:42:47', '2026-01-10 13:42:47'),
(7, '_nohp', '2314213', '2026-01-10 13:42:47', '2026-01-10 13:42:47'),
(8, '_github', 'gua', '2026-01-10 13:42:47', '2026-01-10 13:42:47'),
(9, '_instagram', 'his', '2026-01-10 13:42:47', '2026-01-10 13:42:47'),
(10, '_facebook', 'lksa', '2026-01-10 13:42:47', '2026-01-10 13:42:47'),
(11, '_halaman_about', '5', '2026-01-11 04:31:27', '2026-01-11 04:40:27'),
(12, '_halaman_interest', '6', '2026-01-11 04:46:13', '2026-01-11 06:09:37'),
(13, '_halaman_awards', '7', '2026-01-11 04:46:13', '2026-01-11 06:09:37');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2026_01_07_100402_users_set_default_password', 2),
(3, '2026_01_07_101729_table_users_add_column_google_id', 3),
(4, '2026_01_08_085452_create_halamen_table', 4),
(5, '2026_01_09_101200_create_riwayats_table', 5),
(6, '2026_01_09_202741_riwayat_set_default_isi', 6),
(7, '2026_01_10_164445_create_metadata_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat`
--

CREATE TABLE `riwayat` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('experience','education') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_akhir` date DEFAULT NULL,
  `info1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `info2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `info3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat`
--

INSERT INTO `riwayat` (`id`, `judul`, `tipe`, `tanggal_mulai`, `tanggal_akhir`, `info1`, `info2`, `info3`, `isi`, `created_at`, `updated_at`) VALUES
(3, 'Web', 'experience', '2026-01-06', '2026-01-28', 'lauwba', NULL, NULL, '<p>uhuy</p>', '2026-01-11 06:43:20', '2026-01-11 06:43:20'),
(4, 'ugm', 'education', '2026-01-22', '2026-02-04', 'olahraga', 'olahraga', '3.5', NULL, '2026-01-11 06:46:18', '2026-01-11 06:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$2y$12$P87Vd8DOV9MBAtRU8jZW1.dO0xonT3zEQNQ78t/oJAxUZ90gRfB6O',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_id` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `google_id`) VALUES
(1, 'Agus Yanto', 'agusyanti2719@gmail.com', NULL, '$2y$12$P87Vd8DOV9MBAtRU8jZW1.dO0xonT3zEQNQ78t/oJAxUZ90gRfB6O', NULL, '2026-01-07 04:45:26', '2026-01-10 13:42:47', '108238040880574804599'),
(2, 'Agus Yanto', 'agusyanto2719@gmail.com', NULL, '$2y$12$P87Vd8DOV9MBAtRU8jZW1.dO0xonT3zEQNQ78t/oJAxUZ90gRfB6O', NULL, '2026-01-11 04:03:55', '2026-01-11 04:03:55', '108238040880574804599');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `halaman`
--
ALTER TABLE `halaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `metadata`
--
ALTER TABLE `metadata`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `metadata_meta_key_unique` (`meta_key`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat`
--
ALTER TABLE `riwayat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `halaman`
--
ALTER TABLE `halaman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `metadata`
--
ALTER TABLE `metadata`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `riwayat`
--
ALTER TABLE `riwayat`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
