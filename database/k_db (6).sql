-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 03, 2025 at 10:06 AM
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
-- Database: `k_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`) VALUES
(2);

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `spesialisasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id`, `user_id`, `spesialisasi`) VALUES
(7, 65, 'Neurologi');

-- --------------------------------------------------------

--
-- Table structure for table `hari_kosong`
--

CREATE TABLE `hari_kosong` (
  `id` int NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_dokter` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hari_kosong`
--

INSERT INTO `hari_kosong` (`id`, `hari`, `id_dokter`) VALUES
(66, 'Senin', 7),
(67, 'Selasa', 7),
(68, 'Kamis', 7),
(69, 'Jumat', 7);

-- --------------------------------------------------------

--
-- Table structure for table `hasil_lab`
--

CREATE TABLE `hasil_lab` (
  `id` int NOT NULL,
  `pasien_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `catatan` text,
  `jenis_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hasil_lab`
--

INSERT INTO `hasil_lab` (`id`, `pasien_id`, `tanggal`, `catatan`, `jenis_id`, `user_id`) VALUES
(2, 67, '2025-06-17', 'Pemeriksaan Iseng', 2, 67),
(101, 2, '2025-06-20', 'Pasien mengeluh lemas dan pusing.', 2, 67);

-- --------------------------------------------------------

--
-- Table structure for table `hasil_parameter`
--

CREATE TABLE `hasil_parameter` (
  `id` int NOT NULL,
  `hasil_lab_id` int DEFAULT NULL,
  `parameter_id` int DEFAULT NULL,
  `nilai` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hasil_parameter`
--

INSERT INTO `hasil_parameter` (`id`, `hasil_lab_id`, `parameter_id`, `nilai`) VALUES
(27, 2, 1, '11.8'),
(28, 2, 66, '35'),
(29, 2, 67, '4.2'),
(30, 2, 68, '13000'),
(31, 2, 69, '180000'),
(32, 2, 70, '85'),
(33, 2, 71, '28'),
(34, 2, 72, '33'),
(35, 2, 73, '65'),
(36, 2, 74, '25'),
(37, 2, 75, '5'),
(38, 2, 76, '3'),
(39, 2, 77, '2'),
(40, 2, 78, '1'),
(41, 101, 1, '14.2'),
(42, 101, 2, '8000'),
(43, 101, 74, '55'),
(44, 101, 75, '30'),
(45, 101, 76, '10'),
(46, 101, 77, '3'),
(47, 101, 78, '0.5');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_pemeriksaan`
--

CREATE TABLE `hasil_pemeriksaan` (
  `id` int NOT NULL,
  `konsultasi_id` int DEFAULT NULL,
  `keluhan` text,
  `diagnosa` text,
  `tindakan` text,
  `obat` varchar(255) DEFAULT NULL,
  `dosis` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hasil_pemeriksaan`
--

INSERT INTO `hasil_pemeriksaan` (`id`, `konsultasi_id`, `keluhan`, `diagnosa`, `tindakan`, `obat`, `dosis`, `created_at`) VALUES
(12, 24, 'dsa', 'dasdsa', 'ddasdas', 'aads', 'das', '2025-06-25 06:08:21'),
(15, 27, 'Bintang', 'ASD', 'ADS', 'DSA', 'DSA', '2025-06-27 08:52:49'),
(17, 29, 'dssa', 'dassa', 'dssaa', 'dssa', 'dsass', '2025-07-03 03:09:20');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_konsultasi`
--

CREATE TABLE `jadwal_konsultasi` (
  `id` int NOT NULL,
  `id_dokter` int NOT NULL,
  `id_pasien` int NOT NULL,
  `nama_pasien` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam` time DEFAULT NULL,
  `status` enum('terjadwal','selesai','batal') DEFAULT 'terjadwal',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal_konsultasi`
--

INSERT INTO `jadwal_konsultasi` (`id`, `id_dokter`, `id_pasien`, `nama_pasien`, `tanggal`, `jam`, `status`, `created_at`) VALUES
(24, 7, 1, 'zxc', '2025-06-11', '02:45:00', 'selesai', '2025-06-24 15:45:41'),
(25, 7, 1, 'zxc', '2025-06-04', '13:27:00', 'selesai', '2025-06-25 06:23:18'),
(26, 7, 2, 'wer', '2025-06-29', '13:00:00', 'selesai', '2025-06-25 06:49:42'),
(27, 7, 1, 'zxc', '2025-06-04', '12:00:00', 'selesai', '2025-06-27 08:51:53'),
(28, 7, 1, 'zxc', '2025-06-04', '12:12:00', 'selesai', '2025-06-30 03:21:57'),
(29, 7, 2, 'wer', '2025-07-16', '22:22:00', 'selesai', '2025-07-01 11:51:30'),
(30, 7, 3, 'Rizqi Andiria', '2025-07-03', '10:38:00', 'terjadwal', '2025-07-03 03:38:08'),
(31, 7, 4, 'IrsyadLolicon', '2025-07-03', '10:48:00', 'terjadwal', '2025-07-03 03:48:55');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_pemeriksaan`
--

CREATE TABLE `jenis_pemeriksaan` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jenis_pemeriksaan`
--

INSERT INTO `jenis_pemeriksaan` (`id`, `nama`) VALUES
(2, 'hematologi'),
(3, 'urinalisis'),
(4, 'kimia_darah'),
(5, 'fungsi_hati'),
(6, 'elektrolit'),
(7, 'fungsi_ginjal'),
(8, 'lipid_profile'),
(9, 'diabetes'),
(10, 'tiroid'),
(11, 'immunologi'),
(12, 'hepatitis'),
(13, 'torch');

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id` int NOT NULL,
  `pasien_id` int NOT NULL,
  `dokter_id` int NOT NULL,
  `tanggal_konsultasi` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('menunggu','selesai','terjadwal') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `konsultasi`
--

INSERT INTO `konsultasi` (`id`, `pasien_id`, `dokter_id`, `tanggal_konsultasi`, `status`) VALUES
(9, 1, 7, '2025-06-25 13:23:05', 'terjadwal'),
(10, 2, 7, '2025-06-25 13:46:12', 'terjadwal'),
(11, 1, 7, '2025-06-27 15:51:18', 'terjadwal'),
(12, 1, 7, '2025-06-30 10:20:54', 'terjadwal'),
(13, 2, 7, '2025-07-01 18:51:05', 'terjadwal');

-- --------------------------------------------------------

--
-- Table structure for table `llm_rekomendasi`
--

CREATE TABLE `llm_rekomendasi` (
  `id` int NOT NULL,
  `spk_hasil_id` int NOT NULL,
  `diet` text,
  `solusi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parameter_pemeriksaan`
--

CREATE TABLE `parameter_pemeriksaan` (
  `id` int NOT NULL,
  `jenis_id` int DEFAULT NULL,
  `nama_parameter` varchar(100) DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `nilai_min` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nilai_max` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parameter_pemeriksaan`
--

INSERT INTO `parameter_pemeriksaan` (`id`, `jenis_id`, `nama_parameter`, `satuan`, `nilai_min`, `nilai_max`) VALUES
(1, 2, 'Hemoglobin', 'g/dL', '13.5', '18'),
(2, 2, 'Leukosit', 'x10^3/µL', '4000', '11000'),
(66, 2, 'Hematokrit', '%', '40.0', '50'),
(67, 2, 'RBC', 'juta/µL', '4.5', '6'),
(68, 2, 'WBC', 'ribu/µL', '4.0', '11'),
(69, 2, 'Trombosit', 'ribu/µL', '150', '450'),
(70, 2, 'MCV', 'fL', '80', '100'),
(71, 2, 'MCH', 'pg', '27', '31'),
(72, 2, 'MCHC', 'g/dL', '32', '35'),
(73, 2, 'LED', 'mm/jam', '0', '15'),
(74, 2, 'Neutrofil', '%', '50', '70'),
(75, 2, 'Limfosit', '%', '20', '40'),
(76, 2, 'Monosit', '%', '2', '8'),
(77, 2, 'Eosinofil', '%', '1', '4'),
(78, 2, 'Basofil', '%', '0', '1');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `alamat` text,
  `tanggal_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id`, `user_id`, `nik`, `alamat`, `tanggal_lahir`) VALUES
(1, 67, '01234567891234567890', 'zxc', '2025-06-04'),
(2, 72, '01234567891234567891', 'adsaasda', '2025-06-04'),
(3, 73, '12345678901234567832', 'fd', '2001-06-12'),
(4, 74, 'xcv', 'xcv', '2025-07-02');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `kontak` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id`, `user_id`, `kontak`) VALUES
(9, 66, '085155244833');

-- --------------------------------------------------------

--
-- Table structure for table `rujukan`
--

CREATE TABLE `rujukan` (
  `id` int NOT NULL,
  `id_pasien` int NOT NULL,
  `id_dokter_pengirim` int NOT NULL,
  `tanggal_rujukan` date NOT NULL,
  `alasan` text,
  `catatan` text,
  `status` enum('dikirim','diterima','ditolak') DEFAULT 'dikirim',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `hasil_pemeriksaan_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rujukan`
--

INSERT INTO `rujukan` (`id`, `id_pasien`, `id_dokter_pengirim`, `tanggal_rujukan`, `alasan`, `catatan`, `status`, `created_at`, `hasil_pemeriksaan_id`) VALUES
(5, 1, 7, '2025-06-30', '1234321', '423432324', 'dikirim', '2025-06-30 09:31:49', NULL),
(6, 1, 7, '2025-07-01', 'qwe', 'eqw', 'dikirim', '2025-07-01 10:19:45', 12),
(7, 1, 7, '2025-07-03', 'gtau', ' gtasu', 'dikirim', '2025-07-03 03:09:45', 15);

-- --------------------------------------------------------

--
-- Table structure for table `spk_hasil`
--

CREATE TABLE `spk_hasil` (
  `id` int NOT NULL,
  `hasil_lab_id` int NOT NULL,
  `prediksi` text,
  `confidence` float DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','dokter','pasien','petugas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(2, 'asd', '$2y$10$kl9hG0Bm6uVdHVDdC.M.e.K8CjoLxQXet8jzDbt./5AFBh313bqGu', 'Rizqi Anugrahaa', 'admin'),
(65, '123', '$2y$10$saKYnNkIlWpBLyfXAnllQOa.FTmiMR70cm2N/SlrsDTLHPt9U9n1a', 'Bintang', 'dokter'),
(66, 'qwe', '$2y$10$d8Gw12MKuXptX.s.6t7p/.utj3e19emWj3FZY0GJtx56HZFafA8Ra', 'qwe', 'petugas'),
(67, 'zxc', '$2y$10$Fvg8AtdlqFkxlvnP0qFikeJBUPCyRzVBx4tkPg5m1nGTOG2RGKSBK', 'zxc', 'pasien'),
(72, 'wer', '$2y$10$zTtyPaLbjQiFHa9cqvUaieO4n0oIQXwGhKWxjP75rdrrJZpMeclha', 'wer', 'pasien'),
(73, 'sdf', '$2y$10$t8MZkSgoejtwO8oIET.LVuvSR/OHrrDGiSYL1I2/YS9bmMOL/D6Km', 'Rizqi Andiria', 'pasien'),
(74, 'xcv', '$2y$10$O2tKx/3UySh6ciO6KUer9OQtYlZI1vYtm9ms.UlWVqFsA4qZyFulW', 'IrsyadLolicon', 'pasien');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `hari_kosong`
--
ALTER TABLE `hari_kosong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indexes for table `hasil_lab`
--
ALTER TABLE `hasil_lab`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pasien_id` (`pasien_id`),
  ADD KEY `jenis_id` (`jenis_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `hasil_parameter`
--
ALTER TABLE `hasil_parameter`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_lab_id` (`hasil_lab_id`),
  ADD KEY `parameter_id` (`parameter_id`);

--
-- Indexes for table `hasil_pemeriksaan`
--
ALTER TABLE `hasil_pemeriksaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_pemeriksaan_ibfk_1` (`konsultasi_id`);

--
-- Indexes for table `jadwal_konsultasi`
--
ALTER TABLE `jadwal_konsultasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokter_id` (`id_dokter`),
  ADD KEY `pasien_id` (`id_pasien`);

--
-- Indexes for table `jenis_pemeriksaan`
--
ALTER TABLE `jenis_pemeriksaan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokter_id` (`dokter_id`),
  ADD KEY `pasien_id` (`pasien_id`);

--
-- Indexes for table `llm_rekomendasi`
--
ALTER TABLE `llm_rekomendasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `spk_hasil_id` (`spk_hasil_id`);

--
-- Indexes for table `parameter_pemeriksaan`
--
ALTER TABLE `parameter_pemeriksaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jenis_id` (`jenis_id`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `rujukan`
--
ALTER TABLE `rujukan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_dokter_pengirim` (`id_dokter_pengirim`),
  ADD KEY `fk_rujukan_hasil_pemeriksaan` (`hasil_pemeriksaan_id`);

--
-- Indexes for table `spk_hasil`
--
ALTER TABLE `spk_hasil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_lab_id` (`hasil_lab_id`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `hari_kosong`
--
ALTER TABLE `hari_kosong`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `hasil_lab`
--
ALTER TABLE `hasil_lab`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `hasil_parameter`
--
ALTER TABLE `hasil_parameter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `hasil_pemeriksaan`
--
ALTER TABLE `hasil_pemeriksaan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `jadwal_konsultasi`
--
ALTER TABLE `jadwal_konsultasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `jenis_pemeriksaan`
--
ALTER TABLE `jenis_pemeriksaan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `llm_rekomendasi`
--
ALTER TABLE `llm_rekomendasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parameter_pemeriksaan`
--
ALTER TABLE `parameter_pemeriksaan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=227;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `rujukan`
--
ALTER TABLE `rujukan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `spk_hasil`
--
ALTER TABLE `spk_hasil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `dokter`
--
ALTER TABLE `dokter`
  ADD CONSTRAINT `dokter_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hari_kosong`
--
ALTER TABLE `hari_kosong`
  ADD CONSTRAINT `hari_kosong_ibfk_1` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `hasil_lab`
--
ALTER TABLE `hasil_lab`
  ADD CONSTRAINT `hasil_lab_ibfk_1` FOREIGN KEY (`pasien_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `hasil_lab_ibfk_2` FOREIGN KEY (`jenis_id`) REFERENCES `jenis_pemeriksaan` (`id`),
  ADD CONSTRAINT `hasil_lab_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `hasil_parameter`
--
ALTER TABLE `hasil_parameter`
  ADD CONSTRAINT `hasil_parameter_ibfk_1` FOREIGN KEY (`hasil_lab_id`) REFERENCES `hasil_lab` (`id`),
  ADD CONSTRAINT `hasil_parameter_ibfk_2` FOREIGN KEY (`parameter_id`) REFERENCES `parameter_pemeriksaan` (`id`);

--
-- Constraints for table `hasil_pemeriksaan`
--
ALTER TABLE `hasil_pemeriksaan`
  ADD CONSTRAINT `hasil_pemeriksaan_ibfk_1` FOREIGN KEY (`konsultasi_id`) REFERENCES `jadwal_konsultasi` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `jadwal_konsultasi`
--
ALTER TABLE `jadwal_konsultasi`
  ADD CONSTRAINT `jadwal_konsultasi_ibfk_1` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_konsultasi_ibfk_2` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD CONSTRAINT `konsultasi_ibfk_1` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `konsultasi_ibfk_2` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `llm_rekomendasi`
--
ALTER TABLE `llm_rekomendasi`
  ADD CONSTRAINT `llm_rekomendasi_ibfk_1` FOREIGN KEY (`spk_hasil_id`) REFERENCES `spk_hasil` (`id`);

--
-- Constraints for table `parameter_pemeriksaan`
--
ALTER TABLE `parameter_pemeriksaan`
  ADD CONSTRAINT `parameter_pemeriksaan_ibfk_1` FOREIGN KEY (`jenis_id`) REFERENCES `jenis_pemeriksaan` (`id`);

--
-- Constraints for table `pasien`
--
ALTER TABLE `pasien`
  ADD CONSTRAINT `pasien_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `petugas`
--
ALTER TABLE `petugas`
  ADD CONSTRAINT `petugas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rujukan`
--
ALTER TABLE `rujukan`
  ADD CONSTRAINT `fk_rujukan_hasil_pemeriksaan` FOREIGN KEY (`hasil_pemeriksaan_id`) REFERENCES `hasil_pemeriksaan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rujukan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id`),
  ADD CONSTRAINT `rujukan_ibfk_2` FOREIGN KEY (`id_dokter_pengirim`) REFERENCES `dokter` (`id`);

--
-- Constraints for table `spk_hasil`
--
ALTER TABLE `spk_hasil`
  ADD CONSTRAINT `spk_hasil_ibfk_1` FOREIGN KEY (`hasil_lab_id`) REFERENCES `hasil_lab` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
