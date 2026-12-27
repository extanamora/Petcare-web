-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2026 at 07:02 AM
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
-- Database: `namadatabase_3615`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id_jadwal` int(11) NOT NULL,
  `id_pemeriksaan` int(11) NOT NULL,
  `id_pemeriksaan_hasil` int(11) DEFAULT NULL,
  `tanggal_kontrol` date NOT NULL,
  `jam_kontrol` time NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('Menunggu','Selesai','Terlewat','Dibatalkan') NOT NULL DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id_jadwal`, `id_pemeriksaan`, `id_pemeriksaan_hasil`, `tanggal_kontrol`, `jam_kontrol`, `keterangan`, `status`) VALUES
(10, 6, NULL, '2026-11-28', '01:00:00', 'pemeriksaan pencernaan lanjutan', 'Dibatalkan');

-- --------------------------------------------------------

--
-- Table structure for table `examinations`
--

CREATE TABLE `examinations` (
  `id_pemeriksaan` int(11) NOT NULL,
  `id_pet` int(11) NOT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `keluhan` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `examinations`
--

INSERT INTO `examinations` (`id_pemeriksaan`, `id_pet`, `tanggal_pemeriksaan`, `keluhan`, `diagnosis`, `tindakan`) VALUES
(1, 1, '2026-11-01', 'Tidak nafsu makan', 'Gangguan pencernaan', 'Pemeriksaan dan pemberian obat'),
(2, 2, '2026-11-02', 'Sering bersin', 'Pemeriksaan lanjutan diperlukan', 'Pemeriksaan fisik'),
(3, 3, '2026-11-03', 'Terlihat lemas', 'Pemeriksaan lanjutan diperlukan', 'Pemeriksaan fisik'),
(6, 4, '2026-11-19', 'nafsu makan berkurang', 'gangguan pencernaan', 'pemeriksaan fisik, edukasi pemeliharaan kepad pemilik');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id_pet` int(11) NOT NULL,
  `nama_hewan` varchar(100) NOT NULL,
  `jenis_hewan` varchar(50) NOT NULL,
  `nama_pemilik` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Jantan','Betina') NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id_pet`, `nama_hewan`, `jenis_hewan`, `nama_pemilik`, `jenis_kelamin`, `tanggal_lahir`, `foto`) VALUES
(1, 'Milo', 'Kucing', 'Andi', 'Jantan', '2023-04-12', 'milo.jpg'),
(2, 'Luna', 'Kucing', 'Sinta', 'Betina', '2022-08-20', 'luna.jpg'),
(3, 'Max', 'Anjing', 'Budi', 'Jantan', '2021-03-15', 'max.jpg'),
(4, 'Mochi', 'Kelinci', 'Rina', 'Betina', '2024-01-10', 'mochi.jpg'),
(11, 'Gimi', 'kambing', 'Yumna', 'Betina', '2026-07-08', '1795571083_Gimi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`) VALUES
(4, 'admin', 'admin'),
(5, 'Haruto', 'dokterhewan098');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_pemeriksaan` (`id_pemeriksaan`),
  ADD KEY `idx_appt_hasil` (`id_pemeriksaan_hasil`);

--
-- Indexes for table `examinations`
--
ALTER TABLE `examinations`
  ADD PRIMARY KEY (`id_pemeriksaan`),
  ADD KEY `id_pet` (`id_pet`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id_pet`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `examinations`
--
ALTER TABLE `examinations`
  MODIFY `id_pemeriksaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id_pet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `examinations` (`id_pemeriksaan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appt_hasil` FOREIGN KEY (`id_pemeriksaan_hasil`) REFERENCES `examinations` (`id_pemeriksaan`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `examinations`
--
ALTER TABLE `examinations`
  ADD CONSTRAINT `examinations_ibfk_1` FOREIGN KEY (`id_pet`) REFERENCES `pets` (`id_pet`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
