-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2025 at 10:30 AM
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
-- Database: `jual_pulsa`
--

-- --------------------------------------------------------

--
-- Table structure for table `operator`
--

CREATE TABLE `operator` (
  `id_operator` int(11) NOT NULL,
  `nama_operator` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `operator`
--

INSERT INTO `operator` (`id_operator`, `nama_operator`) VALUES
(1, 'Telkomsel'),
(2, 'Indosat'),
(3, 'XL'),
(4, 'Tri'),
(7, 'smartfren'),
(9, 'Axis'),
(10, 'M-Tri');

-- --------------------------------------------------------

--
-- Table structure for table `paket`
--

CREATE TABLE `paket` (
  `id_paket` int(11) NOT NULL,
  `id_operator` int(11) NOT NULL,
  `nominal` varchar(20) NOT NULL,
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket`
--

INSERT INTO `paket` (`id_paket`, `id_operator`, `nominal`, `harga`) VALUES
(16, 2, '10000', 12000.00),
(17, 3, '20000', 22000.00),
(18, 4, '50000', 52000.00),
(19, 5, '100000', 102000.00),
(21, 0, '5000', 7000.00),
(22, 0, '15000', 17000.00),
(25, 0, '30000', 32000.00);

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `email_admin` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_toko`, `email_admin`, `no_hp`, `alamat`) VALUES
(1, 'Toko Pulsa Elsayn', 'admin@elsayn.com', '0896-7789-2345', ' Dekat SD 5, Jl. Jembatan Besi, kelurahan Balai Agung, Kec. Sekayu, Kabupaten Musi Banyuasin, Sumatera Selatan 30711');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksi`
--

CREATE TABLE `tbl_transaksi` (
  `id` int(11) NOT NULL,
  `nama_pembeli` varchar(100) NOT NULL,
  `nama_operator` varchar(50) NOT NULL,
  `tgl_transaksi` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `paket_pulsa` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_transaksi`
--

INSERT INTO `tbl_transaksi` (`id`, `nama_pembeli`, `nama_operator`, `tgl_transaksi`, `email`, `no_hp`, `paket_pulsa`) VALUES
(1, 'rey', 'Tri', '2025-07-28 07:27:01', 'rey@gmail.com', '0896473289', '10000'),
(2, 'yusi', 'Telkomsel', '2025-07-28 08:14:52', 'yusi@gmail.com', '089637293982', '10000'),
(3, 'ywur', 'Telkomsel', '2025-07-28 08:16:02', 'cilaa@gmail.om', '6326496328', '10000'),
(4, 'lula', 'Indosat', '2025-07-28 08:34:39', 'lula@gmail.com', '7859034939', '10000'),
(5, 'reyhan', 'Indosat', '2025-07-29 00:28:35', 'reyhan12!@gmail.com', '089637293982', '50000'),
(6, 'qwerty', 'XL', '2025-07-29 08:39:43', 'qwerty@gmail.com', '7859034939', '100000'),
(8, 'balala', 'telkomsel', '2025-07-30 04:45:49', 'balala@gmail.com', '624826482369', '70000'),
(11, 'oror', 'Axis', '2025-07-31 05:05:00', 'saaasa@gmail.com', '089637293982', '50000'),
(12, 'adinda', 'Axis', '2025-07-31 07:41:02', 'adinda@gmail.com', '3489348341', '100000'),
(13, 'amel', 'Tri', '2025-08-03 13:08:39', 'amel@gmail.com', '37246294638', '20000'),
(15, 'hwhe', 'XL', '2025-08-12 00:41:40', 'saaa@gmail.com', '74370375249', '52000.00'),
(16, 'nana', 'smartfren', '2025-08-12 01:36:11', 'nana@gmail.com', '0392937178', '32000.00'),
(17, 'elsaynaa', 'Tri', '2025-08-15 01:18:50', 'saaayeee18@gmail.com', '089637293982', '7000.00'),
(18, 'ayana', 'Indosat', '2025-08-15 01:23:46', 'saaayeee18@gmail.com', '089637293982', '17000.00'),
(19, 'yini', 'XL', '2025-08-15 01:29:22', 'saaayeee18@gmail.com', '089637293982', '12000.00'),
(20, 'alesa', 'smartfren', '2025-08-15 01:31:15', 'saaayeee18@gmail.com', '0392937178', '102000.00'),
(29, 'anarisla', 'Indosat', '2025-08-19 03:07:41', 'saaayeee18@gmail.com', '089637293982', '52000.00'),
(30, 'hasani', 'Axis', '2025-10-08 01:35:18', 'hasani@gmail.com', '0899765544', '7000.00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$p9J5wDNBugQxccHxpM0rtueVnuu9ShJGSlYGEsLOkAxvCsy5ET3Cq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `operator`
--
ALTER TABLE `operator`
  ADD PRIMARY KEY (`id_operator`);

--
-- Indexes for table `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `operator`
--
ALTER TABLE `operator`
  MODIFY `id_operator` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `paket`
--
ALTER TABLE `paket`
  MODIFY `id_paket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
