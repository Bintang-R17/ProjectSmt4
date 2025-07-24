-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 14, 2025 at 04:23 AM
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
(7, 65, 'Neurologi'),
(9, 78, 'Kardiologi');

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
(70, 'Senin', 9),
(71, 'Kamis', 9),
(72, 'Jumat', 9),
(73, 'Selasa', 7),
(74, 'Rabu', 7),
(75, 'Kamis', 7);

-- --------------------------------------------------------

--
-- Table structure for table `hasil_lab`
--

CREATE TABLE `hasil_lab` (
  `id` int NOT NULL,
  `pasien_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `catatan` text,
  `jenis_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hasil_lab`
--

INSERT INTO `hasil_lab` (`id`, `pasien_id`, `tanggal`, `catatan`, `jenis_id`) VALUES
(124, 1, '2025-07-11', 'Data disinkronkan otomatis dari smartwatch.', 14),
(125, 1, '2025-07-11', 'Data disinkronkan otomatis dari smartwatch.', 14),
(126, 8, '2025-07-14', 'Data disinkronkan otomatis dari smartwatch.', 14),
(127, 8, '2025-07-14', 'Data disinkronkan otomatis dari smartwatch.', 14),
(128, 8, '2025-07-14', 'Data disinkronkan otomatis dari smartwatch.', 14);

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
(120, 124, 312, '66'),
(121, 124, 313, '103'),
(122, 124, 314, '75'),
(123, 124, 315, '96'),
(124, 124, 316, '8730'),
(125, 124, 317, '251'),
(126, 124, 318, '36'),
(127, 125, 312, '61'),
(128, 125, 313, '118'),
(129, 125, 314, '63'),
(130, 125, 315, '99'),
(131, 125, 316, '2020'),
(132, 125, 317, '110'),
(133, 125, 318, '36'),
(134, 126, 312, '77'),
(135, 126, 313, '115'),
(136, 126, 314, '72'),
(137, 126, 315, '100'),
(138, 126, 316, '184'),
(139, 126, 317, '276'),
(140, 126, 318, '38'),
(141, 127, 312, '79'),
(142, 127, 313, '97'),
(143, 127, 314, '76'),
(144, 127, 315, '99'),
(145, 127, 316, '4333'),
(146, 127, 317, '162'),
(147, 127, 318, '37'),
(148, 128, 312, '80'),
(149, 128, 313, '106'),
(150, 128, 314, '79'),
(151, 128, 315, '97'),
(152, 128, 316, '3671'),
(153, 128, 317, '304'),
(154, 128, 318, '37');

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
(17, 29, 'dssa', 'dassa', 'dssaa', 'dssa', 'dsass', '2025-07-03 03:09:20'),
(18, 31, 'qwe', 'we', 'qwe', 'qwe', 'qew', '2025-07-03 11:29:37'),
(19, 35, 'ererer', 'ererer', 'ererer', 'ererer', 'ererer', '2025-07-03 11:48:32'),
(20, 36, 'ewq', 'qwe', 'eqw', 'ewq', 'ewq', '2025-07-07 09:31:12'),
(21, 37, 'dsa', 'dasdsa', 'dasdas', 'dasadsa', 'dasdsaddasdas', '2025-07-08 12:30:49'),
(22, 38, 'ewewew', 'ewwewe', 'wewewe', 'ewewew', 'ewewwe', '2025-07-08 12:46:20'),
(23, 41, 'eee', 'eee', 'eee', 'eee', 'eee', '2025-07-08 12:58:57'),
(24, 42, 'ffff', 'ffff', 'fff', 'ffff', 'fff', '2025-07-08 13:04:10'),
(25, 43, 'ask', 'asd', 'asd', 'asd', 'asd', '2025-07-11 03:05:56');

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
(27, 7, 1, 'zxc', '2025-06-04', '12:00:00', 'selesai', '2025-06-27 08:51:53'),
(29, 7, 2, 'wer', '2025-07-16', '22:22:00', 'selesai', '2025-07-01 11:51:30'),
(31, 7, 4, 'IrsyadLolicon', '2025-07-03', '10:48:00', 'selesai', '2025-07-03 03:48:55'),
(35, 7, 6, 'Zenerui', '2222-02-11', '18:49:00', 'selesai', '2025-07-03 11:46:22'),
(36, 9, 1, 'zxc', '2025-07-01', '16:33:00', 'selesai', '2025-07-07 09:30:55'),
(37, 9, 7, 'bintang', '2025-07-17', '19:29:00', 'selesai', '2025-07-08 12:29:41'),
(38, 7, 7, 'Bintang\'', '2025-07-08', '21:46:00', 'selesai', '2025-07-08 12:46:05'),
(39, 9, 2, 'wer', '2025-07-10', '19:29:00', 'terjadwal', '2025-07-08 12:54:02'),
(40, 9, 1, 'zxc', '2025-07-14', '19:29:00', 'terjadwal', '2025-07-08 12:54:08'),
(41, 7, 2, 'wer', '2025-07-15', '19:29:00', 'selesai', '2025-07-08 12:57:26'),
(42, 7, 2, 'wer', '2025-07-15', '19:29:00', 'selesai', '2025-07-08 12:58:40'),
(43, 7, 8, 'Bintang Rizqi Anugrah', '2025-07-11', '10:06:00', 'selesai', '2025-07-11 03:05:23');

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
(13, 'torch'),
(14, 'Smartwatch');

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
(13, 2, 7, '2025-07-01 18:51:05', 'terjadwal'),
(14, 1, 7, '2025-07-03 18:11:44', 'terjadwal'),
(15, 1, 9, '2025-07-07 16:30:09', 'terjadwal'),
(16, 7, 9, '2025-07-08 19:22:27', 'terjadwal'),
(17, 2, 9, '2025-07-08 19:51:25', 'terjadwal'),
(18, 1, 9, '2025-07-08 19:53:41', 'terjadwal'),
(19, 2, 7, '2025-07-08 19:57:15', 'terjadwal');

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
(312, 14, 'Detak Jantung', 'bpm', '60', '100'),
(313, 14, 'Tekanan Darah Sistolik', 'mmHg', '90', '120'),
(314, 14, 'Tekanan Darah Diastolik', 'mmHg', '60', '80'),
(315, 14, 'Saturasi Oksigen', '%', '95', '100'),
(316, 14, 'Jumlah Langkah', 'langkah', '0', '10000'),
(317, 14, 'Kalori Terbakar', 'kcal', '0', '500'),
(318, 14, 'Suhu Tubuh', '°C', '36', '38');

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
(4, 74, 'xcv', 'xcv', '2025-07-02'),
(6, 77, '12345678201234567890', 'qqqq', '2222-02-22'),
(7, 79, '12345628901234567890', 'Kopen, Teras, Boyolali', '2025-07-15'),
(8, 80, '1345678901234567899', 'AAA', '2025-07-11');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int NOT NULL,
  `hasil_pemeriksaan_id` int NOT NULL,
  `petugas_id` int NOT NULL,
  `order_id` varchar(50) NOT NULL,
  `nominal` int NOT NULL,
  `metode_pembayaran` enum('QRIS','GoPay','VA','Kartu Kredit','Transfer Bank') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `status` enum('pending','paid','failed','expired') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `hasil_pemeriksaan_id`, `petugas_id`, `order_id`, `nominal`, `metode_pembayaran`, `status`, `created_at`, `updated_at`) VALUES
(36, 19, 9, 'ORDER-1751596923', 100000, 'Transfer Bank', 'paid', '2025-07-04 02:42:03', '2025-07-04 02:42:03'),
(37, 19, 9, 'ORDER-1751596929', 100000, 'Transfer Bank', 'paid', '2025-07-04 02:42:09', '2025-07-04 02:42:09'),
(38, 19, 9, 'ORDER-1751596935', 100000, 'Transfer Bank', 'paid', '2025-07-04 02:42:15', '2025-07-04 02:42:15'),
(39, 17, 9, 'ORDER-1751858000', 100000, 'Transfer Bank', 'paid', '2025-07-07 03:13:20', '2025-07-07 03:13:20'),
(40, 18, 9, 'ORDER-1751878742', 100000, 'Transfer Bank', 'paid', '2025-07-07 08:59:02', '2025-07-07 08:59:02'),
(41, 20, 9, 'ORDER-1751976204', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:03:24', '2025-07-08 12:03:24'),
(42, 12, 9, 'ORDER-1751976206', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:03:27', '2025-07-08 12:03:27'),
(43, 15, 9, 'ORDER-1751976209', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:03:29', '2025-07-08 12:03:29'),
(44, 21, 9, 'ORDER-1751977867', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:31:08', '2025-07-08 12:31:08'),
(45, 21, 9, 'ORDER-1751977872', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:31:12', '2025-07-08 12:31:12'),
(46, 19, 9, 'ORDER-1751978403', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:40:03', '2025-07-08 12:40:03'),
(47, 19, 9, 'ORDER-1751978405', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:40:05', '2025-07-08 12:40:05'),
(48, 22, 9, 'ORDER-1751978789', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:46:29', '2025-07-08 12:46:29'),
(49, 22, 9, 'ORDER-1751978806', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:46:46', '2025-07-08 12:46:46'),
(50, 22, 9, 'ORDER-1751978819', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:46:59', '2025-07-08 12:46:59'),
(51, 23, 9, 'ORDER-1751979574', 100000, 'Transfer Bank', 'paid', '2025-07-08 12:59:34', '2025-07-08 12:59:34'),
(52, 19, 9, 'ORDER-1751979824', 100000, 'Transfer Bank', 'paid', '2025-07-08 13:03:44', '2025-07-08 13:03:44'),
(53, 24, 9, 'ORDER-1751979865', 100000, 'Transfer Bank', 'paid', '2025-07-08 13:04:26', '2025-07-08 13:04:26'),
(54, 24, 9, 'ORDER-1751979888', 100000, 'Transfer Bank', 'paid', '2025-07-08 13:04:48', '2025-07-08 13:04:48'),
(55, 15, 9, 'ORDER-1751980034', 100000, 'Transfer Bank', 'paid', '2025-07-08 13:07:15', '2025-07-08 13:07:15'),
(56, 25, 9, 'ORDER-1752203174', 100000, 'Transfer Bank', 'paid', '2025-07-11 03:06:14', '2025-07-11 03:06:14'),
(57, 25, 9, 'ORDER-1752203185', 100000, 'Transfer Bank', 'paid', '2025-07-11 03:06:25', '2025-07-11 03:06:25'),
(58, 25, 9, 'ORDER-1752203280', 100000, 'Transfer Bank', 'paid', '2025-07-11 03:08:00', '2025-07-11 03:08:00');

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
(7, 1, 7, '2025-07-03', 'gtau', ' gtasu', 'dikirim', '2025-07-03 03:09:45', 15),
(8, 2, 7, '2025-07-08', 'eee', 'eee', 'dikirim', '2025-07-08 12:59:13', 23);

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
(74, 'xcv', '$2y$10$O2tKx/3UySh6ciO6KUer9OQtYlZI1vYtm9ms.UlWVqFsA4qZyFulW', 'IrsyadLolicon', 'pasien'),
(77, 'qqq', '$2y$10$KuDt0Xes.T1IalKLOs6POOF0Oc0m9ajwI5ZgHOj7xgRBGTfI03TDW', 'Zenerui', 'pasien'),
(78, 'ewq', '$2y$10$aWcLAKbNznWRGtfcSvkyiO7Ta6mY6HhCI7XnD/4NJOVcZmqBvxklC', 'ewq', 'dokter'),
(79, 'bintang', '$2y$10$tcPnBKhnBfK1P1QLDmV6wORKdyODOBstIAE2XcfdzG62EK25AX9v2', 'Bintang\'', 'pasien'),
(80, 'riski', '$2y$10$y5N7Gev0BiN/eqxWXJHVjeUTw2AppgIqFVYgt1qa29lO6xFRDG1VW', 'Bintang Rizqi Anugrah', 'pasien');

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
  ADD KEY `jenis_id` (`jenis_id`),
  ADD KEY `hasil_lab_ibfk_1` (`pasien_id`);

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
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pembayaran_hasil_pemeriksaan` (`hasil_pemeriksaan_id`),
  ADD KEY `fk_pembayaran_petugas` (`petugas_id`);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `hari_kosong`
--
ALTER TABLE `hari_kosong`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `hasil_lab`
--
ALTER TABLE `hasil_lab`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `hasil_parameter`
--
ALTER TABLE `hasil_parameter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `hasil_pemeriksaan`
--
ALTER TABLE `hasil_pemeriksaan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `jadwal_konsultasi`
--
ALTER TABLE `jadwal_konsultasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `jenis_pemeriksaan`
--
ALTER TABLE `jenis_pemeriksaan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `llm_rekomendasi`
--
ALTER TABLE `llm_rekomendasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parameter_pemeriksaan`
--
ALTER TABLE `parameter_pemeriksaan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=319;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `rujukan`
--
ALTER TABLE `rujukan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `spk_hasil`
--
ALTER TABLE `spk_hasil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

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
  ADD CONSTRAINT `hasil_lab_ibfk_1` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `hasil_lab_ibfk_2` FOREIGN KEY (`jenis_id`) REFERENCES `jenis_pemeriksaan` (`id`);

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
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_hasil_pemeriksaan` FOREIGN KEY (`hasil_pemeriksaan_id`) REFERENCES `hasil_pemeriksaan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `petugas` (`id`) ON DELETE CASCADE;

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
