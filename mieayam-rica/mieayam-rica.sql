-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Dec 13, 2025 at 07:47 AM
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
-- Database: `mieayam-rica`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`) VALUES
(30, 'Makanan'),
(38, 'Minuman'),
(43, 'Camilan');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `catatan` text DEFAULT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `metode_pembayaran` varchar(50) DEFAULT 'cash',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `tanggal_pesan` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `user_id`, `produk_id`, `jumlah`, `catatan`, `total_harga`, `metode_pembayaran`, `bukti_pembayaran`, `status`, `tanggal_pesan`) VALUES
(29, 2, 12, 1, '', 12000.00, 'cash', NULL, 'batal', '2025-12-11 13:23:24'),
(30, 2, 12, 1, '', 12000.00, 'cash', NULL, 'pending', '2025-12-11 13:23:26'),
(46, 6, 14, 1, '', 14000.00, 'cash', NULL, 'pending', '2025-12-13 03:58:50'),
(48, 6, 11, 1, '', 11000.00, 'cash', 'uxKfxXKdBzRPwRHRx3IA.jpeg', 'pending', '2025-12-13 06:19:07'),
(49, 6, 11, 1, 'saddda', 11000.00, 'cash', '', 'pending', '2025-12-13 06:37:35'),
(50, 6, 11, 1, '', 11000.00, 'cash', '', 'pending', '2025-12-13 06:38:04'),
(51, 6, 11, 1, '', 11000.00, 'cash', '', 'pending', '2025-12-13 06:41:16');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` double NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `ketersediaan_stok` enum('habis','tersedia') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `kategori_id`, `nama`, `harga`, `foto`, `detail`, `ketersediaan_stok`) VALUES
(11, 30, 'Mie Ayam Biasa', 11000, 'jrt48LCD58QLTg5VKbiN.jpeg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Porro cum maxime excepturi dolore perspiciatis?\r\n                Recusandae quaerat cupiditate unde laudantium placeat accusamus quis, odit aut dolore eos, minima,\r\n                et impedit odio.Lorem ipsum dolor sit amet consectetur, adipisicing elit. Porro cum maxime excepturi dolore perspiciatis?\r\n                Recusandae quaerat cupiditate unde laudantium placeat accusamus quis, odit aut dolore eos, minima,\r\n                et impedit odio.', 'tersedia'),
(12, 30, 'Mie ayam pangsit', 12000, 'sGsKY5ShHxDMbqggDjv1.jpg', '                                                               lorem ipsum                 ', 'habis'),
(13, 30, 'Mie ayam bakar paha atas', 16000, 'WpCsRefwgTpZ5kDygP7x.jpg', 'lorem ipsum                                                                                       ', 'tersedia'),
(14, 30, 'Mie ayam bakar paha bawah', 14000, 'R0kEGoEFZCTnqh7bP6eF.jpg', '                                        ', 'tersedia'),
(15, 30, 'Mie ayam rica-rica', 13000, 'L73VsIOBaMF8UWmg9sTp.jpg', '                                        ', 'tersedia'),
(16, 30, 'Mie ayam balungan', 12000, 'x2DNc7M1VPvakknzKYLd.jpg', '', 'tersedia'),
(17, 30, 'Mie ayam balungan rica', 18000, 'NQjZPCNkKfEtftt5qNFr.jpg', '', 'tersedia'),
(21, 38, 'Es Teh ', 3000, 'Xz6vd2MJMwuNBfYKet6l.jpg', '', 'tersedia'),
(22, 38, 'Teh hangat', 5000, 'KZOHwWdbON3FVcy4DPBr.jpg', '', 'tersedia'),
(23, 38, 'Jeruk Hangat', 5000, 'OBbpDN4FUH4GikhPMapU.jpg', '', 'tersedia'),
(24, 38, 'Es jeruk', 5000, 'jvvvTTsBLuOesd0XwsxT.jpg', '', 'tersedia'),
(25, 38, 'Air Mineral', 3000, 'LdmHAgE3xmm5y1SQqv1K.jpg', '', 'tersedia'),
(26, 43, 'Krupuk', 3000, 'NJcrwK4FFNl1SLF3VlQd.jpg', '', 'tersedia'),
(27, 43, 'Klanting', 4000, 'rjsUSZkbMyUeFeg6jDi5.jpg', '', 'tersedia'),
(28, 43, 'Kacang', 3000, '6nmCiiolwJEZByBhc3Cz.jpg', '', 'habis');

-- --------------------------------------------------------

--
-- Table structure for table `produk_terlaris`
--

CREATE TABLE `produk_terlaris` (
  `id` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_terlaris`
--

INSERT INTO `produk_terlaris` (`id`, `id_produk`) VALUES
(33, 11),
(34, 12),
(35, 13);

-- --------------------------------------------------------

--
-- Table structure for table `saran_kritik`
--

CREATE TABLE `saran_kritik` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pesan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saran_kritik`
--

INSERT INTO `saran_kritik` (`id`, `nama`, `email`, `pesan`, `tanggal`) VALUES
(8, 'mhs1', 'sabrinasidqi2258@gmail.com', 'wewewe', '2025-12-11 02:16:27'),
(9, 'czcz', 'zxczxc@gmail.com', 'zxczxcx', '2025-12-12 15:31:18'),
(10, 'czcz', 'zxczxc@gmail.com', 'zxczxcx', '2025-12-12 15:33:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$BKuDRRk0ZQxAHk3JQrf/SORJ1GEir0kH9j7r7XZw73TbMTaSqMwRm'),
(2, 'mhs1', '$2y$10$7AbEglGY6TSwOsaUQpb.menbdss3Vv.zK4BUU3l9dGm6oGAkFkc4e'),
(3, 'afif', '$2y$10$Ady4nuntM2xYujyl7Of2Z.XjW2U3rLIivhASHSPUIeVLcGYajsI96'),
(4, 'fatih', '$2y$10$MC5kU6NNJqQd8EIxWlP3feyqdFBlYsKo2N1CMA8GixbW1yEQrIt/a'),
(5, 'user', '$2y$10$P0uXXpVXJNF6f8luHDlst.Fz42GpoOM0NFw4bWEv.ku/PR8QyPb/6'),
(6, 'azmi', '$2y$10$tZN8uhGGUVOP9QnVORfGgOBSHF.4zPUR2nLDnafCtasjEjrB.RI/C'),
(7, 'addiba', '$2y$10$g8cVqZpXuPsaFINsO08rCO./cYcWPAz5ixcSGvMHZN5xaqxFeFTOK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nama` (`nama`),
  ADD KEY `katagori_produk` (`kategori_id`);

--
-- Indexes for table `produk_terlaris`
--
ALTER TABLE `produk_terlaris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `saran_kritik`
--
ALTER TABLE `saran_kritik`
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
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `produk_terlaris`
--
ALTER TABLE `produk_terlaris`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `saran_kritik`
--
ALTER TABLE `saran_kritik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `katagori_produk` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
