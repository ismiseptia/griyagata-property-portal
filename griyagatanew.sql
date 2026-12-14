-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Bulan Mei 2026 pada 06.33
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `griyagatanew`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `status`, `amount`, `created_at`) VALUES
(1, 4, 'success', 350000.00, '2026-05-23 00:35:47'),
(2, 8, 'success', 600000.00, '2026-05-23 00:53:42'),
(3, 4, 'success', 350000.00, '2026-05-23 08:53:53'),
(4, 4, 'success', 350000.00, '2026-05-24 05:09:47'),
(5, 4, 'success', 600000.00, '2026-05-24 05:11:46'),
(6, 4, 'success', 350000.00, '2026-05-24 05:15:09'),
(7, 4, 'success', 350000.00, '2026-05-24 05:20:24'),
(8, 4, 'success', 350000.00, '2026-05-24 05:22:41'),
(9, 4, 'success', 350000.00, '2026-05-24 06:55:49'),
(10, 14, 'success', 350000.00, '2026-05-24 07:25:24'),
(11, 4, 'success', 350000.00, '2026-05-24 07:56:08'),
(12, 15, 'success', 350000.00, '2026-05-24 19:22:45'),
(13, 15, 'success', 350000.00, '2026-05-24 19:32:58'),
(14, 4, 'success', 350000.00, '2026-05-24 20:53:09'),
(15, 4, 'success', 350000.00, '2026-05-24 21:07:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `properti`
--

CREATE TABLE `properti` (
  `id` int(11) NOT NULL,
  `id_penjual` int(11) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` bigint(20) NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `luas_tanah` int(11) DEFAULT NULL,
  `luas_bangunan` int(11) DEFAULT NULL,
  `kamar_tidur` int(5) DEFAULT NULL,
  `kamar_mandi` int(5) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT 'default.jpg',
  `nama_agen` varchar(100) DEFAULT NULL,
  `tipe` enum('Dijual','Disewa') DEFAULT 'Dijual',
  `status_publish` enum('pending','aktif','sold','rejected') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `properti`
--

INSERT INTO `properti` (`id`, `id_penjual`, `judul`, `deskripsi`, `harga`, `lokasi`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `gambar`, `nama_agen`, `tipe`, `status_publish`, `created_at`) VALUES
(2, 3, 'Jual Woodland Minimalis Mewah', NULL, 4500000000, 'Citraland, Surabaya', 153, 249, 4, 1, 'rumah_dummy_1.jpg', 'CHELSIE (XMJX)', 'Dijual', 'aktif', '2026-04-27 19:24:52'),
(3, 3, 'Graha Natura Cluster Edenia', NULL, 3000000000, 'Lontar, Surabaya', 144, 149, 4, 3, 'rumah_dummy_2.jpg', 'FANNY FANG (FNN)', 'Dijual', 'aktif', '2026-04-27 19:24:52'),
(20, 3, 'Rumah Murah Siap Huni Di Cendana Residence Pamulang', NULL, 650000000, 'Surabaya', 72, 50, 2, 1, 'rumah_dummy_3.jpg', 'Agen Scraping', 'Dijual', 'aktif', '2026-05-12 12:36:31'),
(24, 3, 'IZZI BSD City, Rumah Under 2 M dengan Konsep Work-Life Balan...', NULL, 2400000000, 'Surabaya', 138, 65, 2, 1, 'rumah_dummy_4.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(25, 3, 'Metland Cyber Puri, Kawasan Modern CBD Baru dengan Akses Han...', NULL, 1600000000, 'Surabaya', 81, 78, 3, 2, 'rumah_dummy_5.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(26, 3, 'Rumah Murah Lingkungan Nyaman Rungkut Menanggal', NULL, 2400000000, 'Surabaya', 93, 48, 3, 2, 'rumah_dummy_6.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(27, 3, 'Rumah Minimalis Cluster Dharmahusada', NULL, 2400000000, 'Surabaya', 120, 66, 2, 2, 'rumah_dummy_7.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(28, 3, 'Rumah Desain Skandinavia Sukolilo Dian Regency', NULL, 1600000000, 'Surabaya', 141, 122, 4, 2, 'rumah_dummy_8.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(29, 3, 'Ruko Komersil 3 Lantai Jalan Raya Gubeng', NULL, 1100000000, 'Surabaya', 102, 72, 2, 2, 'rumah_dummy_9.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(30, 3, 'Hunian Keluarga Bahagia Medokan Ayu', NULL, 850000000, 'Surabaya', 91, 91, 2, 2, 'rumah_dummy_10.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(31, 3, 'Hunian Modern Dekat Kampus UNAIR Mulyorejo', NULL, 1100000000, 'Surabaya', 90, 67, 4, 2, 'rumah_dummy_11.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(32, 3, 'Hunian Cantik Mewah Kenjeran Park', NULL, 1100000000, 'Surabaya', 124, 77, 3, 1, 'rumah_dummy_12.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(33, 3, 'Rumah Minimalis Strategis Keputih Permai', NULL, 2400000000, 'Surabaya', 92, 56, 3, 1, 'rumah_dummy_13.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(34, 3, 'Rumah Siap Huni Kawasan Manyar Tompotika', NULL, 1100000000, 'Surabaya', 117, 73, 2, 1, 'rumah_dummy_14.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(35, 3, 'Rumah Minimalis Murah Gunung Anyar Emas', NULL, 850000000, 'Surabaya', 86, 85, 2, 2, 'rumah_dummy_15.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(36, 3, 'Rumah Pojok Minimalis Kalijudan Asri', NULL, 1600000000, 'Surabaya', 102, 63, 4, 1, 'rumah_dummy_16.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(37, 3, 'Cluster Eksklusif Semolowaru Indah', NULL, 1100000000, 'Surabaya', 89, 45, 4, 1, 'rumah_dummy_17.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(38, 3, 'Rumah Modern Kontemporer Wiyung Pratama', NULL, 850000000, 'Surabaya', 118, 81, 3, 2, 'rumah_dummy_18.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(39, 3, 'Ruko Strategis Siap Usaha Mulyosari', NULL, 850000000, 'Surabaya', 128, 89, 4, 1, 'rumah_dummy_19.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(40, 3, 'Hunian Siap Pakai Klampis Ngasem', NULL, 1100000000, 'Surabaya', 115, 86, 2, 1, 'rumah_dummy_20.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(41, 3, 'Rumah Minimalis Modern Kertajaya Indah', NULL, 850000000, 'Surabaya', 86, 45, 4, 1, 'rumah_dummy_21.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(42, 3, 'Cluster Baru Citraland Utara Surabaya', NULL, 1100000000, 'Surabaya', 126, 50, 4, 2, 'rumah_dummy_22.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(43, 3, 'Rumah Mewah Gress San Diego Pakuwon City', NULL, 850000000, 'Surabaya', 107, 65, 3, 1, 'rumah_dummy_23.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(44, 3, 'Hunian Strategis Tengah Kota Gubeng', NULL, 850000000, 'Surabaya', 75, 64, 3, 2, 'rumah_dummy_24.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(45, 3, 'Rumah Mewah Klasik Graha Family', NULL, 1100000000, 'Surabaya', 100, 69, 2, 1, 'rumah_dummy_25.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(46, 3, 'Ruko Ramai Pengunjung Dekat Jalan Raya Rungkut', NULL, 1600000000, 'Surabaya', 141, 59, 3, 1, 'rumah_dummy_26.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(47, 3, 'Rumah Minimalis Siap Huni Sutorejo Prima', NULL, 850000000, 'Surabaya', 110, 85, 3, 1, 'rumah_dummy_27.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(48, 3, 'Rumah 2 Lantai Gress Baruk Rungkut', NULL, 850000000, 'Surabaya', 137, 105, 4, 2, 'rumah_dummy_28.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(49, 3, 'Hunian Asri Siap Huni Jambangan Indah', NULL, 2400000000, 'Surabaya', 122, 53, 4, 2, 'rumah_dummy_29.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(50, 3, 'Rumah Komersil Strategis Ngagel Jaya', NULL, 2400000000, 'Surabaya', 104, 68, 4, 1, 'rumah_dummy_30.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(51, 3, 'Rumah Mewah Minimalis Galaxy Bumi Permai', NULL, 850000000, 'Surabaya', 85, 80, 2, 1, 'rumah_dummy_31.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(52, 3, 'Rumah Minimalis 2 Lantai Gayungsari', NULL, 1100000000, 'Surabaya', 129, 99, 4, 2, 'rumah_dummy_32.jpg', 'Bot Scraper', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(53, 3, 'Rumah Klasik di Gubeng, Surabaya', NULL, 1500000000, 'Surabaya', 197, 63, 2, 2, 'rumah_dummy_33.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(54, 3, 'Rumah Modern di Tegalsari, Surabaya', NULL, 850000000, 'Surabaya', 162, 69, 5, 3, 'rumah_dummy_34.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(55, 3, 'Rumah Strategis di Sukolilo, Surabaya', NULL, 1200000000, 'Surabaya', 140, 57, 2, 1, 'rumah_dummy_35.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(56, 3, 'Rumah Minimalis di Tegalsari, Surabaya', NULL, 1200000000, 'Surabaya', 138, 88, 3, 2, 'rumah_dummy_36.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(57, 3, 'Rumah Modern di Sukolilo, Surabaya', NULL, 1200000000, 'Surabaya', 121, 109, 4, 3, 'rumah_dummy_37.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(58, 3, 'Rumah Nyaman di Mulyorejo, Surabaya', NULL, 1500000000, 'Surabaya', 164, 88, 4, 1, 'rumah_dummy_38.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(59, 3, 'Rumah Mewah 2 Lantai di Kenjeran, Surabaya', NULL, 2200000000, 'Surabaya', 149, 67, 2, 1, 'rumah_dummy_39.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(60, 3, 'Rumah Nyaman di Dukuh Pakis, Surabaya', NULL, 4500000000, 'Surabaya', 170, 66, 3, 3, 'rumah_dummy_40.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(61, 3, 'Rumah Strategis di Rungkut, Surabaya', NULL, 1500000000, 'Surabaya', 112, 84, 2, 1, 'rumah_dummy_41.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(62, 3, 'Rumah Nyaman di Sukolilo, Surabaya', NULL, 1500000000, 'Surabaya', 143, 132, 4, 1, 'rumah_dummy_42.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(63, 3, 'Rumah Mewah 2 Lantai di Sukolilo, Surabaya', NULL, 850000000, 'Surabaya', 175, 52, 2, 1, 'rumah_dummy_43.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(64, 3, 'Rumah Eksklusif di Wiyung, Surabaya', NULL, 1200000000, 'Surabaya', 177, 171, 2, 2, 'rumah_dummy_44.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(65, 3, 'Rumah Eksklusif di Tegalsari, Surabaya', NULL, 1500000000, 'Surabaya', 100, 90, 2, 2, 'rumah_dummy_45.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(66, 3, 'Rumah Nyaman di Gubeng, Surabaya', NULL, 3100000000, 'Surabaya', 181, 141, 5, 3, 'rumah_dummy_46.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(67, 3, 'Rumah Minimalis di Gunung Anyar, Surabaya', NULL, 1500000000, 'Surabaya', 117, 108, 4, 2, 'rumah_dummy_47.jpg', 'Bot Generator', 'Dijual', 'aktif', '2026-05-17 08:18:33'),
(68, 3, 'Disewakan Rumah Siap Huni di Sukolilo', NULL, 110000000, 'Surabaya', 88, 91, 4, 1, 'rumah_dummy_48.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 08:18:33'),
(69, 3, 'Disewakan Rumah Minimalis di Tegalsari', NULL, 35000000, 'Surabaya', 85, 67, 2, 2, 'rumah_dummy_49.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 08:18:33'),
(70, 3, 'Disewakan Rumah Minimalis di Mulyorejo', NULL, 50000000, 'Surabaya', 118, 68, 3, 1, 'rumah_dummy_50.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 08:18:33'),
(71, 3, 'Disewakan Rumah Minimalis di Wiyung', NULL, 25000000, 'Surabaya', 73, 67, 4, 1, 'rumah_dummy_51.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 08:18:33'),
(72, 3, 'Disewakan Rumah Siap Huni di Gubeng', NULL, 75000000, 'Surabaya', 92, 58, 3, 2, 'rumah_dummy_52.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 08:18:33'),
(73, 3, 'Disewakan Rumah Asri di Sukolilo', NULL, 35000000, 'Surabaya', 94, 88, 2, 1, 'rumah_dummy_53.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 08:18:33'),
(74, 3, 'Disewakan Rumah Cluster Executive di Wiyung', NULL, 30000000, 'Surabaya', 89, 45, 2, 1, 'rumah_dummy_54.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(75, 3, 'Disewakan Rumah Cluster Premium di Gubeng', NULL, 45000000, 'Surabaya', 72, 67, 2, 2, 'rumah_dummy_55.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(76, 3, 'Disewakan Rumah Cluster Asri di Rungkut', NULL, 45000000, 'Surabaya', 135, 51, 3, 2, 'rumah_dummy_56.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(77, 3, 'Disewakan Rumah Cluster Premium di Rungkut', NULL, 80000000, 'Surabaya', 75, 62, 3, 2, 'rumah_dummy_57.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(78, 3, 'Disewakan Rumah Cluster Executive di Tegalsari', NULL, 30000000, 'Surabaya', 100, 96, 2, 1, 'rumah_dummy_58.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(79, 3, 'Disewakan Rumah Cluster Executive di Sambikerep', NULL, 65000000, 'Surabaya', 93, 118, 4, 1, 'rumah_dummy_59.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(80, 3, 'Disewakan Rumah Cluster Premium di Wiyung', NULL, 120000000, 'Surabaya', 112, 112, 2, 2, 'rumah_dummy_60.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(81, 3, 'Disewakan Rumah Cluster Asri di Lakarsantri', NULL, 30000000, 'Surabaya', 111, 88, 2, 2, 'rumah_dummy_61.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(82, 3, 'Disewakan Rumah Cluster Executive di Sukolilo', NULL, 120000000, 'Surabaya', 150, 65, 3, 1, 'rumah_dummy_62.jpg', 'GriyaGata Bot', 'Disewa', 'aktif', '2026-05-17 21:27:39'),
(83, 3, 'Residensi Modern Minimalis di Wiyung Surabaya', NULL, 850000000, 'Surabaya', 131, 74, 4, 1, 'rumah_dummy_63.jpg', 'GriyaGata Bot', 'Dijual', 'aktif', '2026-05-17 21:27:39'),
(84, 3, 'Residensi Modern Minimalis di Lakarsantri Surabaya', NULL, 1850000000, 'Surabaya', 136, 67, 3, 2, 'rumah_dummy_64.jpg', 'GriyaGata Bot', 'Dijual', 'aktif', '2026-05-17 21:27:39'),
(85, 3, 'Rumah Minimalis 2 Lantai Kawasan Pakuwon City', NULL, 950000000, 'Surabaya', 125, 120, 5, 1, 'rumah_dummy_65.jpg', 'GriyaGata Ekspansi', 'Dijual', 'aktif', '2026-05-17 21:40:41'),
(86, 3, 'Disewakan Cepat Rumah Aman di Sidoarjo Perbatasan', NULL, 75000000, 'Surabaya', 241, 79, 5, 2, 'rumah_dummy_66.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(87, 3, 'Disewakan Cepat Rumah Nyaman di Sidoarjo Perbatasan', NULL, 50000000, 'Surabaya', 121, 180, 5, 1, 'rumah_dummy_67.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(88, 3, 'Disewakan Cepat Rumah Nyaman di Darmo', NULL, 35000000, 'Surabaya', 109, 81, 3, 2, 'rumah_dummy_68.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(89, 3, 'Disewakan Cepat Rumah Aman di Kenjeran', NULL, 50000000, 'Surabaya', 151, 183, 5, 1, 'rumah_dummy_69.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(90, 3, 'Rumah Klasik Kawasan Wonokromo', NULL, 2200000000, 'Surabaya', 163, 171, 3, 2, 'rumah_dummy_70.jpg', 'GriyaGata Ekspansi', 'Dijual', 'aktif', '2026-05-17 21:40:41'),
(91, 3, 'Disewakan Cepat Rumah Aman di Pakuwon City', NULL, 50000000, 'Surabaya', 159, 193, 5, 2, 'rumah_dummy_71.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(92, 3, 'Rumah Minimalis 2 Lantai Kawasan Citraland', NULL, 3500000000, 'Surabaya', 142, 147, 4, 1, 'rumah_dummy_72.jpg', 'GriyaGata Ekspansi', 'Dijual', 'aktif', '2026-05-17 21:40:41'),
(93, 3, 'Disewakan Cepat Rumah Nyaman di Wonokromo', NULL, 75000000, 'Surabaya', 161, 194, 4, 2, 'rumah_dummy_73.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(94, 3, 'Disewakan Cepat Rumah Keluarga di Citraland', NULL, 75000000, 'Surabaya', 97, 144, 4, 1, 'rumah_dummy_74.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(95, 3, 'Rumah Klasik Kawasan Pakuwon City', NULL, 3500000000, 'Surabaya', 112, 104, 5, 3, 'rumah_dummy_75.jpg', 'GriyaGata Ekspansi', 'Dijual', 'aktif', '2026-05-17 21:40:41'),
(96, 3, 'Disewakan Cepat Rumah Nyaman di Rungkut Madya', NULL, 150000000, 'Surabaya', 108, 107, 3, 1, 'rumah_dummy_76.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41'),
(97, 3, 'Rumah Mewah Kawasan Kenjeran', NULL, 3500000000, 'Surabaya', 119, 119, 2, 2, 'rumah_dummy_77.jpg', 'GriyaGata Ekspansi', 'Dijual', 'aktif', '2026-05-17 21:40:41'),
(98, 3, 'Rumah Minimalis 2 Lantai Kawasan Kenjeran', NULL, 1500000000, 'Surabaya', 182, 121, 3, 3, 'rumah_dummy_78.jpg', 'GriyaGata Ekspansi', 'Dijual', 'aktif', '2026-05-17 21:40:41'),
(99, 3, 'Disewakan Cepat Rumah Keluarga di Ketintang', NULL, 90000000, 'Surabaya', 105, 159, 4, 2, 'rumah_dummy_79.jpg', 'GriyaGata Ekspansi', 'Disewa', 'aktif', '2026-05-17 21:40:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` enum('income','expense') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `type`, `amount`, `description`, `transaction_date`, `created_at`) VALUES
(1, NULL, 'income', 12000000.00, 'charge', '2026-05-11', '2026-05-11 06:20:34'),
(7, 1, 'expense', 1000000.00, 'beli es', '2026-05-25', '2026-05-25 02:51:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','manager','pembeli','penjual') DEFAULT 'pembeli',
  `created_at` datetime DEFAULT current_timestamp(),
  `is_premium` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `role`, `created_at`, `is_premium`) VALUES
(1, 'admin_griya', 'semangat', 'Admin CS GriyaGata', NULL, 'admin', '2026-04-27 19:24:52', 0),
(2, 'owner', '$2y$10$MptROtIUjoOXYyUEU1eapuZnFru5FVbgy5L3Y7uxiBVZOCfgg2MQS', 'Manager GriyaGata', NULL, '', '2026-04-27 19:24:52', 0),
(3, 'user_pengguna', '123', 'Budi Santoso', NULL, 'penjual', '2026-04-27 19:24:52', 0),
(4, 'pembeli1', '123', 'Budi Santoso', 'pembeli1@griyagata.com', 'pembeli', '2026-05-14 14:22:04', 1),
(5, 'pembeli2', '$2y$10$xt75RCd7OoXRRwK29yq5t.nPDxm.tYDXNlUpq5R/tE4JKpIueCk0a', 'Siti Nurhaliza', 'pembeli2@griyagata.com', 'pembeli', '2026-05-14 14:22:04', 0),
(9, 'superadmin', '$2y$10$bV1PHbh1WQ5jmpdnsvmUU.yCfys1IklWBkmcVNF44C2Dzl7wXmad.', 'Super Admin', 'superadmin@griyagata.com', 'admin', '2026-05-14 14:22:05', 0),
(14, 'nisa', '123456', 'nisa', 'nisa@gmail.com', 'pembeli', '2026-05-24 14:21:14', 1),
(15, 'fara1', '123456', 'fara1', 'fara@gmail.com', 'pembeli', '2026-05-25 02:21:25', 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `properti`
--
ALTER TABLE `properti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_penjual` (`id_penjual`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `properti`
--
ALTER TABLE `properti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `properti`
--
ALTER TABLE `properti`
  ADD CONSTRAINT `fk_penjual` FOREIGN KEY (`id_penjual`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
