-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 02, 2027 at 09:43 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pweb_tugas`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `kategori_id` int NOT NULL,
  `kategori_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori_keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`kategori_id`, `kategori_name`, `kategori_keterangan`, `created_at`) VALUES
(1, 'Makanan Ringan', 'Camilan seperti keripik, biskuit, dan cokelat', '2026-12-31 02:44:29'),
(2, 'Minuman', 'Minuman kemasan seperti teh, kopi, dan jus', '2026-12-31 02:44:29'),
(3, 'Makanan Instan', 'Mi, bubur, dan makanan siap seduh', '2026-12-31 02:44:29'),
(4, 'Kue dan Roti', 'Aneka roti dan kue', '2026-12-31 02:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `produk_id` int NOT NULL,
  `kategori_id` int NOT NULL,
  `produk_kode` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `produk_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `produk_harga` int UNSIGNED NOT NULL,
  `produk_stok` int UNSIGNED NOT NULL DEFAULT '0',
  `produk_kondisi` enum('baru','bekas') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'baru',
  `produk_deskripsi` text COLLATE utf8mb4_general_ci,
  `produk_gambar` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `produk_status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`produk_id`, `kategori_id`, `produk_kode`, `produk_name`, `produk_harga`, `produk_stok`, `produk_kondisi`, `produk_deskripsi`, `produk_gambar`, `produk_status`, `created_at`) VALUES
(2, 2, '12331', 'gula', 7, 11, 'baru', '<b>sfjnsfjosnfs</b>', 'a5d968845cfe0a75ac1a5fa220b9e5c3.jpg', 0, '2027-01-02 03:38:59'),
(3, 4, 'R001', 'Roti 0', 20000, 20, 'baru', '<p>roti o varian ubi ungu</p>', 'cd7bee02e5f03886833000a55de951f2.jpg', 1, '2027-01-02 03:52:27'),
(4, 3, 'O1010', 'Opak-Opak', 5000, 10, 'baru', '<p>Opak Opak makanan instan khas desa ambung&nbsp;</p>', '490f58eee97fe7cee6066a8851a6ecab.jpg', 1, '2027-01-02 03:53:49'),
(5, 4, 'K001', 'Kue campur', 1000, 10, 'baru', '<p>Kue lezat dan bergizi</p>', '8f9940018bd48dab40e6d19e2b6900f5.jpg', 1, '2027-01-02 03:56:20'),
(6, 4, 'K002', 'Kue Ultah', 50000, 10, 'baru', '<p>Kue ultah khusus buat si kiting dari tengah atau ifan satrio</p>', '11c9d65cef1ace758adee44a814fcda8.jpg', 1, '2027-01-02 03:59:49'),
(7, 2, 'E001', 'Es cendol', 10000, 5, 'baru', '<p>Es Cendol lezat dan bergizi</p>', '7af2d7eb2771ec62b847480b2e2d1f19.jpg', 1, '2027-01-02 04:02:46'),
(8, 3, 'M001', 'Mie Instan', 3000, 10, 'baru', '<p>Makanan Instan uhuy</p>', 'bd9678d1342392fef862d0a44eb66fe2.jpg', 1, '2027-01-02 04:04:05'),
(9, 1, 'R002', 'Kripik icikiwir', 5000, 10, 'baru', '<p>Makanan khas ngawi</p>', '2c6aa853878697766a29f600967c9adc.jpg', 1, '2027-01-02 04:06:35'),
(10, 4, 'P001', 'Roti', 1000, 20, 'baru', '<p>Roti</p>', NULL, 1, '2027-01-02 04:07:16'),
(11, 2, '009', 'es dawet', 1000, 10, 'bekas', '<p>es dawet</p>', NULL, 0, '2027-01-02 04:07:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `user_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `user_email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `user_password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`, `created_at`) VALUES
(1, 'Gio Vani Nopatrio', 'admin@pweb.test', '$2y$10$i8QnnBiXeew27nn83qsvEOGJSwCxgQsqi8yg.dkRNUMtDpHWx5yVC', '2026-12-31 02:44:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_id`),
  ADD UNIQUE KEY `kategori_name` (`kategori_name`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`produk_id`),
  ADD UNIQUE KEY `produk_kode` (`produk_kode`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `kategori_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `produk_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`kategori_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
