-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 07, 2026 at 01:04 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manajemen_asets`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint UNSIGNED NOT NULL,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint UNSIGNED DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES
(1, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 1, 'App\\Models\\User', 1, '{\"jenis\": \"Mobil\", \"kode_aset\": \"KD-KDR-001\", \"nama_kendaraan\": \"Mobil Dinas Operasional Diskominfo\"}', NULL, '2026-07-26 02:16:46', '2026-07-26 02:16:46'),
(2, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 2, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-002\", \"nama_kendaraan\": \"Motor Dinas Lapangan Diskominfo\"}', NULL, '2026-07-26 02:29:49', '2026-07-26 02:29:49'),
(3, 'default', 'Mengedit data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 2, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 02:30:04', '2026-07-26 02:30:04'),
(4, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 3, 'App\\Models\\User', 1, '{\"jenis\": \"Mobil\", \"kode_aset\": \"KD-KDR-003\", \"nama_kendaraan\": \"Mobil Dinas Administrasi\"}', NULL, '2026-07-26 02:31:38', '2026-07-26 02:31:38'),
(5, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 4, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-004\", \"nama_kendaraan\": \"Motor Dinas Bidang Informatika\"}', NULL, '2026-07-26 02:33:01', '2026-07-26 02:33:01'),
(6, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 5, 'App\\Models\\User', 1, '{\"jenis\": \"Mobil\", \"kode_aset\": \"KD-KDR-005\", \"nama_kendaraan\": \"Mobil Dinas Server dan Jaringan\"}', NULL, '2026-07-26 02:34:37', '2026-07-26 02:34:37'),
(7, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 6, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-006\", \"nama_kendaraan\": \"Motor Dinas Operasional\"}', NULL, '2026-07-26 02:36:19', '2026-07-26 02:36:19'),
(8, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 7, 'App\\Models\\User', 1, '{\"jenis\": \"Mobil\", \"kode_aset\": \"KD-KDR-007\", \"nama_kendaraan\": \"Mobil Dinas Sekretariat\"}', NULL, '2026-07-26 02:37:51', '2026-07-26 02:37:51'),
(9, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 8, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-008\", \"nama_kendaraan\": \"Motor Dinas Teknisi Jaringan\"}', NULL, '2026-07-26 02:40:47', '2026-07-26 02:40:47'),
(10, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 9, 'App\\Models\\User', 1, '{\"jenis\": \"Mobil\", \"kode_aset\": \"KD-KDR-009\", \"nama_kendaraan\": \"Mobil  Kepala Dinas\"}', NULL, '2026-07-26 02:44:04', '2026-07-26 02:44:04'),
(11, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 10, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-010\", \"nama_kendaraan\": \"Motor Dinas Monitoring Infrastruktur\"}', NULL, '2026-07-26 02:45:45', '2026-07-26 02:45:45'),
(12, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 1, 'App\\Models\\User', 1, '{\"merek\": \"ASUS VivoBook\", \"kode_aset\": \"KD-ELK-001\", \"nomor_seri\": \"SN-AS001245\", \"nama_elektronik\": \"Laptop Administrasi\"}', NULL, '2026-07-26 02:51:51', '2026-07-26 02:51:51'),
(13, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 2, 'App\\Models\\User', 1, '{\"merek\": \"Epson L3210\", \"kode_aset\": \"KD-ELK-002\", \"nomor_seri\": \"SN-EP002356\", \"nama_elektronik\": \"Printer\"}', NULL, '2026-07-26 02:57:08', '2026-07-26 02:57:08'),
(14, 'default', 'Mengedit aset elektronik', 'App\\Models\\AsetElektronik', NULL, 1, 'App\\Models\\User', 1, '{\"merek\": \"ASUS VivoBook\", \"kode_aset\": \"KD-ELK-001\", \"nomor_seri\": \"SN-AS001245\", \"nama_elektronik\": \"Laptop\"}', NULL, '2026-07-26 02:57:22', '2026-07-26 02:57:22'),
(15, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 3, 'App\\Models\\User', 1, '{\"merek\": \"Lenovo ThinkCentre\", \"kode_aset\": \"KD-ELK-003\", \"nomor_seri\": \"SN-LN003467\", \"nama_elektronik\": \"Komputer\"}', NULL, '2026-07-26 02:58:38', '2026-07-26 02:58:38'),
(16, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 4, 'App\\Models\\User', 1, '{\"merek\": \"Epson EB-X06\", \"kode_aset\": \"KD-ELK-004\", \"nomor_seri\": \"SN-EP004578\", \"nama_elektronik\": \"Proyektor\"}', NULL, '2026-07-26 03:00:03', '2026-07-26 03:00:03'),
(17, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 5, 'App\\Models\\User', 1, '{\"merek\": \"MikroTik RB750\", \"kode_aset\": \"KD-ELK-005\", \"nomor_seri\": \"SN-MK005689\", \"nama_elektronik\": \"Router\"}', NULL, '2026-07-26 03:02:17', '2026-07-26 03:02:17'),
(18, 'default', 'Mengedit aset elektronik', 'App\\Models\\AsetElektronik', NULL, 5, 'App\\Models\\User', 1, '{\"merek\": \"MikroTik RB750\", \"kode_aset\": \"KD-ELK-005\", \"nomor_seri\": \"SN-MK005689\", \"nama_elektronik\": \"Router\"}', NULL, '2026-07-26 03:02:53', '2026-07-26 03:02:53'),
(19, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 6, 'App\\Models\\User', 1, '{\"merek\": \"Canon LiDE 300\", \"kode_aset\": \"KD-ELK-006\", \"nomor_seri\": \"SN-CN006790\", \"nama_elektronik\": \"Scanner\"}', NULL, '2026-07-26 03:03:54', '2026-07-26 03:03:54'),
(20, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 7, 'App\\Models\\User', 1, '{\"merek\": \"Hikvision DS-2CE\", \"kode_aset\": \"KD-ELK-007\", \"nomor_seri\": \"SN-HK007891\", \"nama_elektronik\": \"CCTV\"}', NULL, '2026-07-26 03:05:38', '2026-07-26 03:05:38'),
(21, 'default', 'Mengedit aset elektronik', 'App\\Models\\AsetElektronik', NULL, 7, 'App\\Models\\User', 1, '{\"merek\": \"Hikvision DS-2CE\", \"kode_aset\": \"KD-ELK-007\", \"nomor_seri\": \"SN-HK007891\", \"nama_elektronik\": \"CCTV\"}', NULL, '2026-07-26 03:16:54', '2026-07-26 03:16:54'),
(22, 'default', 'Mengedit aset elektronik', 'App\\Models\\AsetElektronik', NULL, 7, 'App\\Models\\User', 1, '{\"merek\": \"Hikvision DS-2CE\", \"kode_aset\": \"KD-ELK-007\", \"nomor_seri\": \"SN-HK007891\", \"nama_elektronik\": \"CCTV\"}', NULL, '2026-07-26 03:17:03', '2026-07-26 03:17:03'),
(23, 'default', 'Mengedit data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 10, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-010\", \"nama_kendaraan\": \"Motor Dinas Monitoring Infrastruktur\"}', NULL, '2026-07-26 03:22:31', '2026-07-26 03:22:31'),
(24, 'default', 'Mengedit data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 10, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-010\", \"nama_kendaraan\": \"Motor Dinas Monitoring Infrastruktur\"}', NULL, '2026-07-26 03:22:38', '2026-07-26 03:22:38'),
(25, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 8, 'App\\Models\\User', 1, '{\"merek\": \"TP-Link Archer C6\", \"kode_aset\": \"KD-ELK-008\", \"nomor_seri\": \"SN-TP008912\", \"nama_elektronik\": \"Access Point\"}', NULL, '2026-07-26 03:28:40', '2026-07-26 03:28:40'),
(26, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 9, 'App\\Models\\User', 1, '{\"merek\": \"Lenovo Thinkpad x260\", \"kode_aset\": \"KD-ELK-009\", \"nomor_seri\": \"SN-DL009123\", \"nama_elektronik\": \"Laptop\"}', NULL, '2026-07-26 03:29:52', '2026-07-26 03:29:52'),
(27, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 10, 'App\\Models\\User', 1, '{\"merek\": \"LG UltraWide 29”\", \"kode_aset\": \"KD-ELK-010\", \"nomor_seri\": \"SN-LG010234\", \"nama_elektronik\": \"Monitor\"}', NULL, '2026-07-26 03:30:55', '2026-07-26 03:30:55'),
(28, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-001\", \"nama_perabot\": \"Meja Kerja\", \"jenis_perabot\": \"Meja Kantor\"}', NULL, '2026-07-26 03:34:37', '2026-07-26 03:34:37'),
(29, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 2, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-002\", \"nama_perabot\": \"Kursi Staff\", \"jenis_perabot\": \"Kursi Kantor\"}', NULL, '2026-07-26 03:36:27', '2026-07-26 03:36:27'),
(30, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-003\", \"nama_perabot\": \"Lemari Arsip Dokumen\", \"jenis_perabot\": \"Lemari Arsip\"}', NULL, '2026-07-26 03:37:44', '2026-07-26 03:37:44'),
(31, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 4, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-004\", \"nama_perabot\": \"Meja\", \"jenis_perabot\": \"Meja Rapat\"}', NULL, '2026-07-26 03:39:16', '2026-07-26 03:39:16'),
(32, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-005\", \"nama_perabot\": \"Rak\", \"jenis_perabot\": \"Rak Server\"}', NULL, '2026-07-26 03:40:40', '2026-07-26 03:40:40'),
(33, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 6, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-006\", \"nama_perabot\": \"Kursi Kepala Dinas\", \"jenis_perabot\": \"Kursi\"}', NULL, '2026-07-26 03:42:50', '2026-07-26 03:42:50'),
(34, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 7, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-007\", \"nama_perabot\": \"Meja\", \"jenis_perabot\": \"Meja Komputer\"}', NULL, '2026-07-26 03:44:23', '2026-07-26 03:44:23'),
(35, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 8, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-008\", \"nama_perabot\": \"Lemari Penyimpanan ATK\", \"jenis_perabot\": \"Lemari Kantor\"}', NULL, '2026-07-26 03:46:30', '2026-07-26 03:46:30'),
(36, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 9, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-009\", \"nama_perabot\": \"Sofa Ruang Tamu\", \"jenis_perabot\": \"Sofa Kantor\"}', NULL, '2026-07-26 03:47:56', '2026-07-26 03:47:56'),
(37, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 10, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-010\", \"nama_perabot\": \"Rak Dokumen\", \"jenis_perabot\": \"Rak Arsip\"}', NULL, '2026-07-26 03:49:00', '2026-07-26 03:49:00'),
(38, 'default', 'Menambahkan data pemeliharaan aset', 'App\\Models\\PemeliharaanAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-003\", \"nama_aset\": \"Mobil Dinas Administrasi\", \"no_pemeliharaan\": \"PMH-AST-001\"}', NULL, '2026-07-26 07:07:28', '2026-07-26 07:07:28'),
(39, 'default', 'Menambahkan data pemeliharaan aset', 'App\\Models\\PemeliharaanAset', NULL, 2, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-003\", \"nama_aset\": \"Komputer\", \"no_pemeliharaan\": \"PMH-AST-002\"}', NULL, '2026-07-26 07:08:11', '2026-07-26 07:08:11'),
(40, 'default', 'Menambahkan data pemeliharaan aset', 'App\\Models\\PemeliharaanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-003\", \"nama_aset\": \"Lemari Arsip Dokumen\", \"no_pemeliharaan\": \"PMH-AST-003\"}', NULL, '2026-07-26 07:10:35', '2026-07-26 07:10:35'),
(41, 'default', 'Menambahkan data pemeliharaan aset', 'App\\Models\\PemeliharaanAset', NULL, 4, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-007\", \"nama_aset\": \"Mobil Dinas Sekretariat\", \"no_pemeliharaan\": \"PMH-AST-004\"}', NULL, '2026-07-26 07:11:54', '2026-07-26 07:11:54'),
(42, 'default', 'Menambahkan data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-005\", \"nama_aset\": \"Mobil Dinas Server dan Jaringan\", \"no_penghapusan\": \"PGH-AST-001\"}', NULL, '2026-07-26 07:13:43', '2026-07-26 07:13:43'),
(43, 'default', 'Menambahkan data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 2, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-005\", \"nama_aset\": \"Router\", \"no_penghapusan\": \"PGH-AST-002\"}', NULL, '2026-07-26 07:14:46', '2026-07-26 07:14:46'),
(44, 'default', 'Menambahkan data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-005\", \"nama_aset\": \"Rak\", \"no_penghapusan\": \"PGH-AST-003\"}', NULL, '2026-07-26 07:15:54', '2026-07-26 07:15:54'),
(45, 'default', 'Menambahkan data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 4, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-008\", \"nama_aset\": \"Access Point\", \"no_penghapusan\": \"PGH-AST-004\"}', NULL, '2026-07-26 07:16:49', '2026-07-26 07:16:49'),
(46, 'default', 'Mengedit data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-005\", \"nama_aset\": \"Rak\", \"no_penghapusan\": \"PGH-AST-003\"}', NULL, '2026-07-26 07:16:56', '2026-07-26 07:16:56'),
(47, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 1, 'App\\Models\\User', 2, '{\"kode_aset\": \"KD-KDR-001\", \"nama_aset\": \"Mobil Dinas Operasional Diskominfo\", \"no_peminjaman\": \"PMJ-AST-001\"}', NULL, '2026-07-26 07:20:09', '2026-07-26 07:20:09'),
(48, 'default', 'Mengedit data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 9, 'App\\Models\\User', 1, '{\"jenis\": \"Mobil\", \"kode_aset\": \"KD-KDR-009\", \"nama_kendaraan\": \"Mobil Dinas\"}', NULL, '2026-07-26 07:33:38', '2026-07-26 07:33:38'),
(49, 'default', 'Mengedit data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 4, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-004\", \"nama_perabot\": \"Meja Rapat Bidang IT\", \"jenis_perabot\": \"Meja Rapat\"}', NULL, '2026-07-26 07:44:09', '2026-07-26 07:44:09'),
(50, 'default', 'Mengedit data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-005\", \"nama_perabot\": \"Rak Server Jaringan\", \"jenis_perabot\": \"Rak Server\"}', NULL, '2026-07-26 07:46:19', '2026-07-26 07:46:19'),
(51, 'default', 'Mengedit data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 7, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-007\", \"nama_perabot\": \"Meja Komputer Operator\", \"jenis_perabot\": \"Meja Komputer\"}', NULL, '2026-07-26 07:47:09', '2026-07-26 07:47:09'),
(52, 'default', 'Mengedit aset elektronik', 'App\\Models\\AsetElektronik', NULL, 1, 'App\\Models\\User', 1, '{\"merek\": \"ASUS VivoBook\", \"kode_aset\": \"KD-ELK-001\", \"nomor_seri\": \"SN-AS001245\", \"nama_elektronik\": \"Laptop Administrasi\"}', NULL, '2026-07-26 07:48:16', '2026-07-26 07:48:16'),
(53, 'default', 'Mengedit aset elektronik', 'App\\Models\\AsetElektronik', NULL, 3, 'App\\Models\\User', 1, '{\"merek\": \"Lenovo ThinkCentre\", \"kode_aset\": \"KD-ELK-003\", \"nomor_seri\": \"SN-LN003467\", \"nama_elektronik\": \"Komputer  Operator\"}', NULL, '2026-07-26 07:48:42', '2026-07-26 07:48:42'),
(54, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 2, 'App\\Models\\User', 4, '{\"kode_aset\": \"KD-ELK-002\", \"nama_aset\": \"Printer\", \"no_peminjaman\": \"PMJ-AST-002\"}', NULL, '2026-07-26 07:50:49', '2026-07-26 07:50:49'),
(55, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 3, 'App\\Models\\User', 5, '{\"kode_aset\": \"KD-ELK-009\", \"nama_aset\": \"Laptop\", \"no_peminjaman\": \"PMJ-AST-003\"}', NULL, '2026-07-26 07:53:24', '2026-07-26 07:53:24'),
(56, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 4, 'App\\Models\\User', 7, '{\"kode_aset\": \"KD-KDR-002\", \"nama_aset\": \"Motor Dinas Lapangan Diskominfo\", \"no_peminjaman\": \"PMJ-AST-004\"}', NULL, '2026-07-26 07:55:23', '2026-07-26 07:55:23'),
(57, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 5, 'App\\Models\\User', 8, '{\"kode_aset\": \"KD-KDR-006\", \"nama_aset\": \"Motor Dinas Operasional\", \"no_peminjaman\": \"PMJ-AST-005\"}', NULL, '2026-07-26 07:56:57', '2026-07-26 07:56:57'),
(58, 'default', 'Menambahkan data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-006\", \"nama_aset\": \"Scanner\", \"no_penempatan\": \"PTM-AST-001\"}', NULL, '2026-07-26 08:05:03', '2026-07-26 08:05:03'),
(59, 'default', 'Menambahkan data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 2, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-004\", \"nama_aset\": \"Meja Rapat Bidang IT\", \"no_penempatan\": \"PTM-AST-002\"}', NULL, '2026-07-26 08:05:50', '2026-07-26 08:05:50'),
(60, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-006\", \"nama_aset\": \"Scanner\", \"no_penempatan\": \"PTM-AST-001\"}', NULL, '2026-07-26 08:05:58', '2026-07-26 08:05:58'),
(61, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-006\", \"nama_aset\": \"Scanner\", \"no_penempatan\": \"PTM-AST-001\"}', NULL, '2026-07-26 08:06:05', '2026-07-26 08:06:05'),
(62, 'default', 'Menambahkan data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_penempatan\": \"PTM-AST-003\"}', NULL, '2026-07-26 08:07:06', '2026-07-26 08:07:06'),
(63, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 2, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-004\", \"nama_aset\": \"Meja Rapat Bidang IT\", \"no_penempatan\": \"PTM-AST-002\"}', NULL, '2026-07-26 08:07:22', '2026-07-26 08:07:22'),
(64, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_penempatan\": \"PTM-AST-003\"}', NULL, '2026-07-26 08:07:41', '2026-07-26 08:07:41'),
(65, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 2, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-004\", \"nama_aset\": \"Meja Rapat Bidang IT\", \"no_penempatan\": \"PTM-AST-002\"}', NULL, '2026-07-26 08:07:54', '2026-07-26 08:07:54'),
(66, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-006\", \"nama_aset\": \"Scanner\", \"no_penempatan\": \"PTM-AST-001\"}', NULL, '2026-07-26 08:08:04', '2026-07-26 08:08:04'),
(67, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-006\", \"nama_aset\": \"Scanner\", \"no_penempatan\": \"PTM-AST-001\"}', NULL, '2026-07-26 08:08:11', '2026-07-26 08:08:11'),
(68, 'default', 'Menambahkan data mutasi aset', 'App\\Models\\MutasiAset', NULL, 1, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-006\", \"nama_aset\": \"Scanner\", \"no_mutasi\": \"MTS-AST-001\"}', NULL, '2026-07-26 08:09:06', '2026-07-26 08:09:06'),
(69, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 1, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:09:49', '2026-07-26 08:09:49'),
(70, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 1, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:12:09', '2026-07-26 08:12:09'),
(71, 'default', 'Menambahkan data mutasi aset', 'App\\Models\\MutasiAset', NULL, 2, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_mutasi\": \"MTS-AST-002\"}', NULL, '2026-07-26 08:13:19', '2026-07-26 08:13:19'),
(72, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 2, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:13:40', '2026-07-26 08:13:40'),
(73, 'default', 'Menambahkan data mutasi aset', 'App\\Models\\MutasiAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-004\", \"nama_aset\": \"Meja Rapat Bidang IT\", \"no_mutasi\": \"MTS-AST-003\"}', NULL, '2026-07-26 08:14:25', '2026-07-26 08:14:25'),
(74, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_penempatan\": \"PTM-AST-003\"}', NULL, '2026-07-26 08:47:31', '2026-07-26 08:47:31'),
(75, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 2, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:48:50', '2026-07-26 08:48:50'),
(76, 'default', 'Menghapus data mutasi aset', 'App\\Models\\MutasiAset', NULL, 2, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:49:01', '2026-07-26 08:49:01'),
(77, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_penempatan\": \"PTM-AST-003\"}', NULL, '2026-07-26 08:49:43', '2026-07-26 08:49:43'),
(78, 'default', 'Menambahkan data mutasi aset', 'App\\Models\\MutasiAset', NULL, 4, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_mutasi\": \"MTS-AST-004\"}', NULL, '2026-07-26 08:50:38', '2026-07-26 08:50:38'),
(79, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 1, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:50:56', '2026-07-26 08:50:56'),
(80, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 4, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:51:08', '2026-07-26 08:51:08'),
(81, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 3, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_penempatan\": \"PTM-AST-003\"}', NULL, '2026-07-26 08:52:09', '2026-07-26 08:52:09'),
(82, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 4, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:52:16', '2026-07-26 08:52:16'),
(83, 'default', 'Menghapus data mutasi aset', 'App\\Models\\MutasiAset', NULL, 4, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 08:52:56', '2026-07-26 08:52:56'),
(84, 'default', 'Menambahkan data mutasi aset', 'App\\Models\\MutasiAset', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_mutasi\": \"MTS-AST-004\"}', NULL, '2026-07-26 08:53:26', '2026-07-26 08:53:26'),
(85, 'default', 'Menambahkan data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 11, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-011\", \"nama_kendaraan\": \"Motor Dinas operasional\"}', NULL, '2026-07-26 10:18:20', '2026-07-26 10:18:20'),
(86, 'default', 'Mengedit data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 11, 'App\\Models\\User', 1, '{\"jenis\": \"Motor\", \"kode_aset\": \"KD-KDR-011\", \"nama_kendaraan\": \"Motor Dinas operasional\"}', NULL, '2026-07-26 10:26:34', '2026-07-26 10:26:34'),
(87, 'default', 'Menghapus data aset kendaraan', 'App\\Models\\AsetKendaraan', NULL, 11, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 10:26:51', '2026-07-26 10:26:51'),
(88, 'default', 'Menambahkan aset elektronik', 'App\\Models\\AsetElektronik', NULL, 11, 'App\\Models\\User', 1, '{\"merek\": \"Suzuki Nex II\", \"kode_aset\": \"KD-ELK-011\", \"nomor_seri\": \"SN-HK007891\", \"nama_elektronik\": \"Laptop\"}', NULL, '2026-07-26 10:38:19', '2026-07-26 10:38:19'),
(89, 'default', 'Mengedit aset elektronik', 'App\\Models\\AsetElektronik', NULL, 11, 'App\\Models\\User', 1, '{\"merek\": \"Suzuki Nex II\", \"kode_aset\": \"KD-ELK-011\", \"nomor_seri\": \"SN-HK007891\", \"nama_elektronik\": \"Laptop\"}', NULL, '2026-07-26 10:38:45', '2026-07-26 10:38:45'),
(90, 'default', 'Menghapus aset elektronik', 'App\\Models\\AsetElektronik', NULL, 11, 'App\\Models\\User', 1, '{\"merek\": \"Suzuki Nex II\", \"kode_aset\": \"KD-ELK-011\", \"nomor_seri\": \"SN-HK007891\", \"nama_elektronik\": \"Laptop\"}', NULL, '2026-07-26 10:39:12', '2026-07-26 10:39:12'),
(91, 'default', 'Menambahkan data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 11, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-011\", \"nama_perabot\": \"Meja\", \"jenis_perabot\": \"Meja Kantor\"}', NULL, '2026-07-26 10:48:33', '2026-07-26 10:48:33'),
(92, 'default', 'Mengedit data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 11, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-PRB-011\", \"nama_perabot\": \"Meja\", \"jenis_perabot\": \"Meja Kantor\"}', NULL, '2026-07-26 10:49:50', '2026-07-26 10:49:50'),
(93, 'default', 'Menghapus data aset perabot kantor', 'App\\Models\\AsetPerabotKantor', NULL, 11, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 10:50:13', '2026-07-26 10:50:13'),
(94, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 6, 'App\\Models\\User', 9, '{\"kode_aset\": \"KD-KDR-009\", \"nama_aset\": \"Mobil Dinas\", \"no_peminjaman\": \"PMJ-AST-006\"}', NULL, '2026-07-26 11:07:01', '2026-07-26 11:07:01'),
(95, 'default', 'Menghapus data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 6, 'App\\Models\\User', 9, '[]', NULL, '2026-07-26 11:08:12', '2026-07-26 11:08:12'),
(96, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 7, 'App\\Models\\User', 9, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_peminjaman\": \"PMJ-AST-006\"}', NULL, '2026-07-26 11:10:33', '2026-07-26 11:10:33'),
(97, 'default', 'Mengedit data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 7, 'App\\Models\\User', 9, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_peminjaman\": \"PMJ-AST-006\"}', NULL, '2026-07-26 11:11:30', '2026-07-26 11:11:30'),
(98, 'default', 'Menghapus data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 7, 'App\\Models\\User', 9, '[]', NULL, '2026-07-26 11:12:13', '2026-07-26 11:12:13'),
(99, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 8, 'App\\Models\\User', 9, '{\"kode_aset\": \"KD-KDR-009\", \"nama_aset\": \"Mobil Dinas\", \"no_peminjaman\": \"PMJ-AST-006\"}', NULL, '2026-07-26 11:12:56', '2026-07-26 11:12:56'),
(100, 'default', 'Menambahkan data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 9, 'App\\Models\\User', 14, '{\"kode_aset\": \"KD-KDR-009\", \"nama_aset\": \"Mobil Dinas\", \"no_peminjaman\": \"PMJ-AST-007\"}', NULL, '2026-07-26 11:20:28', '2026-07-26 11:20:28'),
(101, 'default', 'Menghapus data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 8, 'App\\Models\\User', 9, '[]', NULL, '2026-07-26 11:24:26', '2026-07-26 11:24:26'),
(102, 'default', 'Menghapus data peminjaman aset', 'App\\Models\\PeminjamanAset', NULL, 9, 'App\\Models\\User', 14, '[]', NULL, '2026-07-26 11:24:48', '2026-07-26 11:24:48'),
(103, 'default', 'Menambahkan data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 4, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-009\", \"nama_aset\": \"Mobil Dinas\", \"no_penempatan\": \"PTM-AST-004\"}', NULL, '2026-07-26 11:36:00', '2026-07-26 11:36:00'),
(104, 'default', 'Menghapus data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 4, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:40:47', '2026-07-26 11:40:47'),
(105, 'default', 'Menambahkan data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-009\", \"nama_aset\": \"Mobil Dinas\", \"no_penempatan\": \"PTM-AST-004\"}', NULL, '2026-07-26 11:41:01', '2026-07-26 11:41:01'),
(106, 'default', 'Mengedit data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-009\", \"nama_aset\": \"Mobil Dinas\", \"no_penempatan\": \"PTM-AST-004\"}', NULL, '2026-07-26 11:41:29', '2026-07-26 11:41:29'),
(107, 'default', 'Menghapus data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 5, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:41:54', '2026-07-26 11:41:54'),
(108, 'default', 'Menambahkan data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 6, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_penempatan\": \"PTM-AST-004\"}', NULL, '2026-07-26 11:42:22', '2026-07-26 11:42:22'),
(109, 'default', 'Menambahkan data mutasi aset', 'App\\Models\\MutasiAset', NULL, 6, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-004\", \"nama_aset\": \"Motor Dinas Bidang Informatika\", \"no_mutasi\": \"MTS-AST-005\"}', NULL, '2026-07-26 11:43:25', '2026-07-26 11:43:25'),
(110, 'default', 'Mengedit data mutasi aset', 'App\\Models\\MutasiAset', NULL, 6, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:44:02', '2026-07-26 11:44:02'),
(111, 'default', 'Menghapus data mutasi aset', 'App\\Models\\MutasiAset', NULL, 6, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:44:26', '2026-07-26 11:44:26'),
(112, 'default', 'Menghapus data penempatan aset', 'App\\Models\\PenempatanAset', NULL, 6, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:44:47', '2026-07-26 11:44:47'),
(113, 'default', 'Menambahkan data pemeliharaan aset', 'App\\Models\\PemeliharaanAset', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-ELK-007\", \"nama_aset\": \"CCTV\", \"no_pemeliharaan\": \"PMH-AST-005\"}', NULL, '2026-07-26 11:45:10', '2026-07-26 11:45:10'),
(114, 'default', 'Mengedit data pemeliharaan aset', 'App\\Models\\PemeliharaanAset', NULL, 5, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:45:33', '2026-07-26 11:45:33'),
(115, 'default', 'Menghapus data pemeliharaan aset', 'App\\Models\\PemeliharaanAset', NULL, 5, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:45:56', '2026-07-26 11:45:56'),
(116, 'default', 'Menambahkan data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-005\", \"nama_aset\": \"Mobil Dinas Server dan Jaringan\", \"no_penghapusan\": \"PGH-AST-005\"}', NULL, '2026-07-26 11:46:38', '2026-07-26 11:46:38'),
(117, 'default', 'Mengedit data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 5, 'App\\Models\\User', 1, '{\"kode_aset\": \"KD-KDR-005\", \"nama_aset\": \"Mobil Dinas Server dan Jaringan\", \"no_penghapusan\": \"PGH-AST-005\"}', NULL, '2026-07-26 11:47:01', '2026-07-26 11:47:01'),
(118, 'default', 'Menghapus data penghapusan aset', 'App\\Models\\PenghapusanAset', NULL, 5, 'App\\Models\\User', 1, '[]', NULL, '2026-07-26 11:47:22', '2026-07-26 11:47:22');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `record_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asal_perolehans`
--

CREATE TABLE `asal_perolehans` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_asal_perolehan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asal_perolehans`
--

INSERT INTO `asal_perolehans` (`id`, `nama_asal_perolehan`, `created_at`, `updated_at`) VALUES
(1, 'PEMBELIAN', '2026-07-26 02:12:50', '2026-07-26 02:12:50'),
(2, 'HIBAH', '2026-07-26 02:13:19', '2026-07-26 02:13:19');

-- --------------------------------------------------------

--
-- Table structure for table `aset_elektronik`
--

CREATE TABLE `aset_elektronik` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_elektronik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_seri` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asal_perolehan_id` bigint UNSIGNED NOT NULL,
  `tanggal_perolehan` date DEFAULT NULL,
  `kondisi` enum('Baik','Kurang baik','Rusak berat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aset_elektronik`
--

INSERT INTO `aset_elektronik` (`id`, `kode_aset`, `nama_elektronik`, `merek`, `nomor_seri`, `asal_perolehan_id`, `tanggal_perolehan`, `kondisi`, `keterangan`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'KD-ELK-001', 'Laptop Administrasi', 'ASUS VivoBook', 'SN-AS001245', 1, '2021-05-17', 'Baik', NULL, 'aset-elektronik/2TyjI4KQ5ZZ5yn7vXvKy54qjG7aQvBBoDxS4VnRQ.jpg', '2026-07-26 02:51:51', '2026-07-26 07:48:16'),
(2, 'KD-ELK-002', 'Printer', 'Epson L3210', 'SN-EP002356', 1, '2020-10-21', 'Baik', NULL, 'aset-elektronik/UTn6SbbcIAmIpRypPkHY1GmHZbrvMPtnTkBoReuZ.jpg', '2026-07-26 02:57:08', '2026-07-26 02:57:08'),
(3, 'KD-ELK-003', 'Komputer  Operator', 'Lenovo ThinkCentre', 'SN-LN003467', 2, '2022-11-24', 'Kurang baik', NULL, 'aset-elektronik/vSFfGcVvJE8DlXb4InMC0dmg4rsudL1ozaS7fdby.jpg', '2026-07-26 02:58:38', '2026-07-26 07:48:42'),
(4, 'KD-ELK-004', 'Proyektor', 'Epson EB-X06', 'SN-EP004578', 1, '2023-08-22', 'Baik', NULL, 'aset-elektronik/rbmhkhgtJ5xq6qPlLiUAxrjHyvFUigFMm9yQOI9T.jpg', '2026-07-26 03:00:03', '2026-07-26 03:00:03'),
(5, 'KD-ELK-005', 'Router', 'MikroTik RB750', 'SN-MK005689', 1, '2019-06-14', 'Rusak berat', NULL, 'aset-elektronik/tYPaX5Hyg7bV5rijXkEjcgr6FaXRY6McqhIDgXFF.jpg', '2026-07-26 03:02:17', '2026-07-26 03:02:53'),
(6, 'KD-ELK-006', 'Scanner', 'Canon LiDE 300', 'SN-CN006790', 2, '2023-09-12', 'Baik', NULL, 'aset-elektronik/hXhAA4BdGSHhHHYOfITHDPCPwj3fkCSySgWGyYor.jpg', '2026-07-26 03:03:54', '2026-07-26 03:03:54'),
(7, 'KD-ELK-007', 'CCTV', 'Hikvision DS-2CE', 'SN-HK007891', 1, '2021-05-28', 'Kurang baik', NULL, 'aset-elektronik/SBfcgRVqWlJPRjQcWEr1bWhEYzWb0z1ASsVSGIyx.jpg', '2026-07-26 03:05:38', '2026-07-26 03:17:03'),
(8, 'KD-ELK-008', 'Access Point', 'TP-Link Archer C6', 'SN-TP008912', 1, '2020-11-01', 'Rusak berat', NULL, 'aset-elektronik/1L32p2IIP3itvCRHza7x3MAliu8YkhQTTqycCIaY.jpg', '2026-07-26 03:28:40', '2026-07-26 03:28:40'),
(9, 'KD-ELK-009', 'Laptop', 'Lenovo Thinkpad x260', 'SN-DL009123', 1, '2020-02-19', 'Baik', NULL, 'aset-elektronik/stRH0Riyl5z0l751UYrpWnSg6oQWFBmoNTMb50Cy.jpg', '2026-07-26 03:29:52', '2026-07-26 03:29:52'),
(10, 'KD-ELK-010', 'Monitor', 'LG UltraWide 29”', 'SN-LG010234', 2, '2020-02-22', 'Kurang baik', NULL, 'aset-elektronik/Ox2VRKp3qax1HLJ9m8z7wBsFCI5SIDimUlMtkS0H.jpg', '2026-07-26 03:30:55', '2026-07-26 03:30:55');

-- --------------------------------------------------------

--
-- Table structure for table `aset_kendaraan`
--

CREATE TABLE `aset_kendaraan` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kendaraan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kendaraan` enum('Motor','Mobil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Motor',
  `merek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_rangka` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_mesin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_polisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_bpkb` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asal_perolehan_id` bigint UNSIGNED NOT NULL,
  `tanggal_perolehan` date DEFAULT NULL,
  `kondisi` enum('Baik','Kurang baik','Rusak berat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aset_kendaraan`
--

INSERT INTO `aset_kendaraan` (`id`, `kode_aset`, `nama_kendaraan`, `jenis_kendaraan`, `merek`, `nomor_rangka`, `nomor_mesin`, `nomor_polisi`, `nomor_bpkb`, `asal_perolehan_id`, `tanggal_perolehan`, `kondisi`, `keterangan`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'KD-KDR-001', 'Mobil Dinas Operasional Diskominfo', 'Mobil', 'Toyota Avanza', 'MH8BEADFATJ345719', 'E451-ID-457769', 'DA 4684 RW', 'E. 7651801. M', 1, '2021-01-19', 'Baik', NULL, 'aset-kendaraan/E5FOKXc0vERhd6TtOzqStFlHBcAIZNv3YlhiYGV2.jpg', '2026-07-26 02:16:45', '2026-07-26 02:16:45'),
(2, 'KD-KDR-002', 'Motor Dinas Lapangan Diskominfo', 'Motor', 'Honda Beat', 'MHAJMBCD0LK102387', 'E324-ID-231234', 'DA 2345 BC', 'E. 2345226. M', 2, '2021-02-04', 'Baik', NULL, 'aset-kendaraan/x9rfFAIJ62roHdIHkBfOnj0wNVsB67HlgSs1bVul.jpg', '2026-07-26 02:29:49', '2026-07-26 02:30:04'),
(3, 'KD-KDR-003', 'Mobil Dinas Administrasi', 'Mobil', 'Mitsubishi Xpander', 'MHKVA2345LM003621', 'E313-ID-457212', 'DA 3456 CD', 'E. 1335414. M', 1, '2020-11-12', 'Kurang baik', NULL, 'aset-kendaraan/ncHn6QIlkF2HsuSBgpMn2HdX5kPJzNlGoXfu3kNS.jpg', '2026-07-26 02:31:38', '2026-07-26 02:31:38'),
(4, 'KD-KDR-004', 'Motor Dinas Bidang Informatika', 'Motor', 'Yamaha NMAX', 'MHAKC2210MN004216', 'E122-ID-512925', 'DA 4567 DE', 'E. 2132568. M', 1, '2019-06-18', 'Baik', NULL, 'aset-kendaraan/V6JEd5Y1pe7QuXO1bZgq6nWT20CYmFaapj4MLily.jpg', '2026-07-26 02:33:01', '2026-07-26 02:33:01'),
(5, 'KD-KDR-005', 'Mobil Dinas Server dan Jaringan', 'Mobil', 'Suzuki Ertiga', 'MHFABD876OP005762', 'E348-ID-321463', 'DA 5678 EF', 'E. 1521247. M', 1, '2019-09-16', 'Rusak berat', NULL, 'aset-kendaraan/ryVh194awNUopatkIKSCXss7PDsx6x7f538hwB0Y.jpg', '2026-07-26 02:34:37', '2026-07-26 02:34:37'),
(6, 'KD-KDR-006', 'Motor Dinas Operasional', 'Motor', 'Honda Vario 125', 'MH1JBKN34PQ006387', 'E216-ID-455217', 'DA 6789 FG', 'E. 3422346. M', 2, '2024-04-16', 'Baik', NULL, 'aset-kendaraan/2qyaPcrLvLTUYfqI6N3Bypi2qLFJVUltjNBDerBt.jpg', '2026-07-26 02:36:19', '2026-07-26 02:36:19'),
(7, 'KD-KDR-007', 'Mobil Dinas Sekretariat', 'Mobil', 'Daihatsu Terios', 'MHKTRV566RS007390', 'E195-ID-535211', 'DA 7890 GH', 'E. 4352811. M', 1, '2022-03-17', 'Kurang baik', NULL, 'aset-kendaraan/yw1IR9vPhULchLdkO2ANdkTuV7o6XRy83XJXGJwE.jpg', '2026-07-26 02:37:51', '2026-07-26 02:37:51'),
(8, 'KD-KDR-008', 'Motor Dinas Teknisi Jaringan', 'Motor', 'Yamaha Aerox', 'MH3SEB899TU008592', 'E325-ID-532714', 'DA 8901 HI', 'E. 132687. M', 1, '2021-08-12', 'Rusak berat', NULL, 'aset-kendaraan/Gfkoq7qtZZfJztHO5onciazA2lvQHzqCH4F1F3xu.jpg', '2026-07-26 02:40:47', '2026-07-26 02:40:47'),
(9, 'KD-KDR-009', 'Mobil Dinas', 'Mobil', 'Toyota Innova', 'MHFZXI122VW009763', 'E625-ID-313542', 'DA 9012 IJ', 'E. 731456. M', 1, '2023-07-12', 'Baik', NULL, 'aset-kendaraan/hkpwOBXjx7b0Ohj1k0ETqoQEVBMuNVXgsbC5DTQp.jpg', '2026-07-26 02:44:04', '2026-07-26 07:33:38'),
(10, 'KD-KDR-010', 'Motor Dinas Monitoring Infrastruktur', 'Motor', 'Suzuki Nex II', 'MH1KZA677XY010592', 'E913-ID-262127', 'DA 1123 JK', 'E. 412564. M', 2, '2018-03-02', 'Kurang baik', NULL, 'aset-kendaraan/P7mbcC3AvuI9xSAORWYW6uSFE62Z4den2LgpmSfr.jpg', '2026-07-26 02:45:45', '2026-07-26 03:22:38');

-- --------------------------------------------------------

--
-- Table structure for table `aset_perabot_kantor`
--

CREATE TABLE `aset_perabot_kantor` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_perabot` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_perabot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `merek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `asal_perolehan_id` bigint UNSIGNED NOT NULL,
  `tanggal_perolehan` date DEFAULT NULL,
  `kondisi` enum('Baik','Kurang baik','Rusak berat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aset_perabot_kantor`
--

INSERT INTO `aset_perabot_kantor` (`id`, `kode_aset`, `nama_perabot`, `jenis_perabot`, `merek`, `bahan`, `jumlah`, `asal_perolehan_id`, `tanggal_perolehan`, `kondisi`, `keterangan`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'KD-PRB-001', 'Meja Kerja', 'Meja Kantor', 'Olympic', 'Kayu MDF', 5, 1, '2021-01-12', 'Baik', NULL, 'aset-perabot-kantor/SWudmQrpktbUHZa9M0YY7hiQQ9S7lnWH8ocEKx8f.jpg', '2026-07-26 03:34:37', '2026-07-26 03:34:37'),
(2, 'KD-PRB-002', 'Kursi Staff', 'Kursi Kantor', 'Chairman', 'Kulit Sintetis', 5, 1, '2020-12-13', 'Baik', NULL, 'aset-perabot-kantor/bdk6k2JFBzjfR43mlBhzvWgNJaapprrIlmSEaKsv.jpg', '2026-07-26 03:36:27', '2026-07-26 03:36:27'),
(3, 'KD-PRB-003', 'Lemari Arsip Dokumen', 'Lemari Arsip', 'Lion Star', 'Besi', 2, 2, '2020-09-18', 'Kurang baik', NULL, 'aset-perabot-kantor/ZEflR5o62OgIGfXUco1FQu25MWMor5D9Qn9Zk5wC.jpg', '2026-07-26 03:37:44', '2026-07-26 03:37:44'),
(4, 'KD-PRB-004', 'Meja Rapat Bidang IT', 'Meja Rapat', 'Informa', 'Kayu', 2, 1, '2021-10-18', 'Baik', NULL, 'aset-perabot-kantor/MIrRfq8583ISrqQFYqo2yxgOn6vQYkKx27y33FT8.jpg', '2026-07-26 03:39:16', '2026-07-26 07:44:09'),
(5, 'KD-PRB-005', 'Rak Server Jaringan', 'Rak Server', 'APC', 'Besi', 2, 1, '2019-05-15', 'Rusak berat', NULL, 'aset-perabot-kantor/3enuFb57DTqwxtsFysOk6DXRwRSJ9MI8eqgwwzGo.jpg', '2026-07-26 03:40:40', '2026-07-26 07:46:19'),
(6, 'KD-PRB-006', 'Kursi Kepala Dinas', 'Kursi', 'Ergotec', 'Kulit Sintetis', 1, 1, '2022-02-03', 'Baik', NULL, 'aset-perabot-kantor/hFTdmbaYsyFwxslfswWORK1kZc7ukx4uCNobPC3t.jpg', '2026-07-26 03:42:50', '2026-07-26 03:42:50'),
(7, 'KD-PRB-007', 'Meja Komputer Operator', 'Meja Komputer', 'Futura', 'Kayu Partikel', 5, 2, '2021-01-15', 'Kurang baik', NULL, 'aset-perabot-kantor/IdLkQXFAEv4tXErIeiESf4xvxU8fylsznUaigNfn.jpg', '2026-07-26 03:44:23', '2026-07-26 07:47:09'),
(8, 'KD-PRB-008', 'Lemari Penyimpanan ATK', 'Lemari Kantor', 'Brother Furniture', 'Aluminium', 2, 1, '2021-03-04', 'Rusak berat', NULL, 'aset-perabot-kantor/3pdIXLqQHjQUWW5b0dkmNOuAEYABxEFSQ7Sx7lx0.jpg', '2026-07-26 03:46:30', '2026-07-26 03:46:30'),
(9, 'KD-PRB-009', 'Sofa Ruang Tamu', 'Sofa Kantor', 'Ikea', 'Kulit Sntetis', 1, 1, '2023-02-12', 'Baik', NULL, 'aset-perabot-kantor/X9bDj6QLAhmn3mw5WSVSOc04oPLriZOte8YLYaYr.jpg', '2026-07-26 03:47:56', '2026-07-26 03:47:56'),
(10, 'KD-PRB-010', 'Rak Dokumen', 'Rak Arsip', 'Olympic', 'Kayu', 2, 2, '2019-06-17', 'Kurang baik', NULL, 'aset-perabot-kantor/aJM2AiFGIOUhHutQqrXPEJngC07oke9F58S1GY7B.jpg', '2026-07-26 03:49:00', '2026-07-26 03:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:81:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:20:\"lihat-aset_kendaraan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:21:\"tambah-aset_kendaraan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:21:\"detail-aset_kendaraan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:19:\"edit-aset_kendaraan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:20:\"hapus-aset_kendaraan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:21:\"lihat-aset_elektronik\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:22:\"tambah-aset_elektronik\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:22:\"detail-aset_elektronik\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:20:\"edit-aset_elektronik\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:21:\"hapus-aset_elektronik\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:25:\"lihat-aset_perabot_kantor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:26:\"tambah-aset_perabot_kantor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:26:\"detail-aset_perabot_kantor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:24:\"edit-aset_perabot_kantor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:25:\"hapus-aset_perabot_kantor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:21:\"lihat-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:22:\"tambah-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:22:\"detail-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:20:\"edit-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:21:\"hapus-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:23:\"approve-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:22:\"reject-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:23:\"selesai-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:21:\"lihat-penempatan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:22:\"tambah-penempatan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:22:\"detail-penempatan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:20:\"edit-penempatan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:21:\"hapus-penempatan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:17:\"lihat-mutasi_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:18:\"tambah-mutasi_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:18:\"detail-mutasi_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:16:\"edit-mutasi_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:17:\"hapus-mutasi_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:23:\"lihat-pemeliharaan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:24:\"tambah-pemeliharaan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:24:\"detail-pemeliharaan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:22:\"edit-pemeliharaan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:23:\"hapus-pemeliharaan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:22:\"lihat-penghapusan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:23:\"tambah-penghapusan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:23:\"detail-penghapusan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:21:\"edit-penghapusan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:22:\"hapus-penghapusan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:20:\"lihat-asal_perolehan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:21:\"tambah-asal_perolehan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:21:\"detail-asal_perolehan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:19:\"edit-asal_perolehan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:20:\"hapus-asal_perolehan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:14:\"lihat-peminjam\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:15:\"tambah-peminjam\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:15:\"detail-peminjam\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:13:\"edit-peminjam\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:14:\"hapus-peminjam\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:10:\"lihat-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:11:\"tambah-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:11:\"detail-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:9:\"edit-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:10:\"hapus-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:10:\"lihat-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:11:\"tambah-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:11:\"detail-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:9:\"edit-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:10:\"hapus-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:22:\"lihat-laporan-peminjam\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:22:\"cetak-laporan-peminjam\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:28:\"lihat-laporan-aset_kendaraan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:28:\"cetak-laporan-aset_kendaraan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:29:\"lihat-laporan-aset_elektronik\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:29:\"cetak-laporan-aset_elektronik\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:33:\"lihat-laporan-aset_perabot_kantor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:33:\"cetak-laporan-aset_perabot_kantor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:29:\"lihat-laporan-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:29:\"cetak-laporan-peminjaman_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:29:\"lihat-laporan-penempatan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:29:\"cetak-laporan-penempatan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:25:\"lihat-laporan-mutasi_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:25:\"cetak-laporan-mutasi_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:31:\"lihat-laporan-pemeliharaan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:31:\"cetak-laporan-pemeliharaan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:30:\"lihat-laporan-penghapusan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:80;a:4:{s:1:\"a\";i:81;s:1:\"b\";s:30:\"cetak-laporan-penghapusan_aset\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"Admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:8:\"Peminjam\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"Kepala Dinas\";s:1:\"c\";s:3:\"web\";}}}', 1785153853);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_20_033128_create_permission_tables', 1),
(5, '2025_10_22_023144_create_peminjams_table', 1),
(6, '2025_10_23_022825_create_asal_perolehans_table', 1),
(7, '2025_11_26_053907_create_activity_logs_table', 1),
(8, '2025_11_27_002155_create_activity_log_table', 1),
(9, '2025_11_27_002156_add_event_column_to_activity_log_table', 1),
(10, '2025_11_27_002157_add_batch_uuid_column_to_activity_log_table', 1),
(11, '2026_01_28_025102_create_aset_kendaraans_table', 1),
(12, '2026_01_30_014024_create_aset_elektroniks_table', 1),
(13, '2026_01_31_025833_create_aset_meubelairs_table', 1),
(14, '2026_02_03_230803_rename_aset_kendaraans_to_aset_kendaraan', 1),
(15, '2026_02_03_231554_rename_aset_elektroniks_to_aset_elektronik', 1),
(16, '2026_02_03_231911_rename_aset_meubelairs_to_aset_meubelair', 1),
(17, '2026_03_16_223539_rename_peminjams_to_peminjam', 1),
(18, '2026_03_17_223817_create_aset_peminjaman_table', 1),
(19, '2026_03_19_015746_drop_lokasi_from_aset_meubelair_table', 1),
(20, '2026_03_19_025031_create_aset_penempatan_table', 1),
(21, '2026_03_20_003856_create_mutasi_aset_table', 1),
(22, '2026_03_20_005528_rename_aset_peminjaman_to_peminjaman_aset', 1),
(23, '2026_03_20_014705_rename_aset_penempatan_to_penempatan_aset', 1),
(24, '2026_03_30_230506_create_pemeliharaan_aset_table', 1),
(25, '2026_03_31_002035_create_penghapusan_aset_table', 1),
(26, '2026_06_09_023649_add_foto_to_aset_kendaraan_table', 1),
(27, '2026_06_09_051305_add_foto_to_aset_elektronik_table', 1),
(28, '2026_06_11_033517_rename_aset_meubelair_to_aset_perabot_kantor', 1),
(29, '2026_06_11_043233_add_foto_to_aset_perabot_kantor_table', 1),
(30, '2026_06_14_024814_update_status_peminjaman_aset_table', 1),
(31, '2026_06_14_025834_add_user_id_to_peminjam_table', 1),
(32, '2026_06_14_033936_drop_user_id_from_peminjam_table', 1),
(33, '2026_06_14_035043_rename_meubelair_columns_in_aset_perabot_kantor_table', 1),
(34, '2026_06_14_044248_add_user_id_to_peminjaman_aset_table', 1),
(35, '2026_06_14_050826_make_peminjam_id_nullable_on_peminjaman_aset_table', 1),
(36, '2026_06_15_221642_drop_peminjam_id_from_peminjaman_aset_table', 1),
(37, '2026_06_15_222148_drop_keterangan_from_peminjaman_aset_table', 1),
(38, '2026_06_15_222620_drop_keterangan_from_penempatan_aset_table', 1),
(39, '2026_06_15_224350_drop_keterangan_from_mutasi_aset_table', 1),
(40, '2026_06_15_224440_drop_keterangan_from_pemeliharaan_aset_table', 1),
(41, '2026_06_15_224515_drop_keterangan_from_penghapusan_aset_table', 1),
(42, '2026_07_14_101858_drop_jenis_peminjam_from_peminjam_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 4),
(2, 'App\\Models\\User', 5),
(3, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8),
(2, 'App\\Models\\User', 9),
(1, 'App\\Models\\User', 15);

-- --------------------------------------------------------

--
-- Table structure for table `mutasi_aset`
--

CREATE TABLE `mutasi_aset` (
  `id` bigint UNSIGNED NOT NULL,
  `no_mutasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_lama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_baru` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mutasi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mutasi_aset`
--

INSERT INTO `mutasi_aset` (`id`, `no_mutasi`, `jenis_aset`, `kode_aset`, `nama_aset`, `lokasi_lama`, `lokasi_baru`, `tanggal_mutasi`, `created_at`, `updated_at`) VALUES
(1, 'MTS-AST-001', 'elektronik', 'KD-ELK-006', 'Scanner', 'Ruang Sekertariat', 'Ruang Sekertariat', '2024-03-10', '2026-07-26 08:09:06', '2026-07-26 08:50:56'),
(3, 'MTS-AST-003', 'perabot_kantor', 'KD-PRB-004', 'Meja Rapat Bidang IT', 'Bidang Informatika', 'Ruang Rapat', '2024-04-05', '2026-07-26 08:14:25', '2026-07-26 08:14:25'),
(5, 'MTS-AST-004', 'kendaraan', 'KD-KDR-004', 'Motor Dinas Bidang Informatika', 'Garasi Operator', 'Gudang', '2024-04-12', '2026-07-26 08:53:26', '2026-07-26 08:53:26');

-- --------------------------------------------------------

--
-- Table structure for table `pemeliharaan_aset`
--

CREATE TABLE `pemeliharaan_aset` (
  `id` bigint UNSIGNED NOT NULL,
  `no_pemeliharaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pemeliharaan` date NOT NULL,
  `jenis_pemeliharaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemeliharaan_aset`
--

INSERT INTO `pemeliharaan_aset` (`id`, `no_pemeliharaan`, `jenis_aset`, `kode_aset`, `nama_aset`, `tanggal_pemeliharaan`, `jenis_pemeliharaan`, `biaya`, `created_at`, `updated_at`) VALUES
(1, 'PMH-AST-001', 'kendaraan', 'KD-KDR-003', 'Mobil Dinas Administrasi', '2025-01-05', 'Perbaikan AC', 850000, '2026-07-26 07:07:28', '2026-07-26 07:07:28'),
(2, 'PMH-AST-002', 'elektronik', 'KD-ELK-003', 'Komputer', '2025-01-11', 'Penggantian Hardisk', 750000, '2026-07-26 07:08:11', '2026-07-26 07:08:11'),
(3, 'PMH-AST-003', 'perabot_kantor', 'KD-PRB-003', 'Lemari Arsip Dokumen', '2025-01-14', 'Penggantian engsel pintu lemari', 120000, '2026-07-26 07:10:35', '2026-07-26 07:10:35'),
(4, 'PMH-AST-004', 'kendaraan', 'KD-KDR-007', 'Mobil Dinas Sekretariat', '2025-01-24', 'Penggantian Ban', 2800000, '2026-07-26 07:11:54', '2026-07-26 07:11:54');

-- --------------------------------------------------------

--
-- Table structure for table `peminjam`
--

CREATE TABLE `peminjam` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjam`
--

INSERT INTO `peminjam` (`id`, `nama`, `kontak`, `instansi`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'Reni Citra', '082192812921', 'Dinas Komunkasi dan Informatika', 'Jl Pendidikan', '2026-07-26 05:00:44', '2026-07-26 05:00:44'),
(2, 'Juna Dana', '082192819214', 'Dinas Komunkasi dan Informatika', 'Jl. Panglima Batur', '2026-07-26 05:01:19', '2026-07-26 05:01:19'),
(3, 'Doni Martin', '081232819235', 'Dinas Komunkasi dan Informatika', 'Jl Merpati', '2026-07-26 05:02:02', '2026-07-26 05:02:02'),
(4, 'Iwan Setiawan', '085346203784', 'Dinas Komunkasi dan Informatika', 'Jl Merak', '2026-07-26 05:02:54', '2026-07-26 05:02:54'),
(5, 'Mega Putri', '081242763812', 'Dinas Komunkasi dan Informatika', 'Jl Mawar', '2026-07-26 05:03:23', '2026-07-26 05:03:23'),
(13, 'fadhel', '082192819214', 'Dinas Komunkasi dan Informatika', 'Jalanan', '2026-07-26 11:04:54', '2026-07-26 11:04:54'),
(14, 'Atta', '085346203784', 'Dinas Komunkasi dan Informatika', 'Kd Tawu', '2026-07-26 11:05:10', '2026-07-26 11:05:10');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman_aset`
--

CREATE TABLE `peminjaman_aset` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `no_peminjaman` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak','Selesai') COLLATE utf8mb4_unicode_ci DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman_aset`
--

INSERT INTO `peminjaman_aset` (`id`, `user_id`, `no_peminjaman`, `jenis_aset`, `kode_aset`, `nama_aset`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'PMJ-AST-001', 'kendaraan', 'KD-KDR-001', 'Mobil Dinas Operasional Diskominfo', '0025-09-02', '2025-09-04', 'Disetujui', '2026-07-26 07:20:09', '2026-07-26 07:37:52'),
(2, 4, 'PMJ-AST-002', 'elektronik', 'KD-ELK-002', 'Printer', '2025-09-10', '2025-09-11', 'Disetujui', '2026-07-26 07:50:49', '2026-07-26 07:50:56'),
(3, 5, 'PMJ-AST-003', 'elektronik', 'KD-ELK-009', 'Laptop', '2025-10-10', '2025-10-13', 'Disetujui', '2026-07-26 07:53:24', '2026-07-26 07:53:45'),
(4, 7, 'PMJ-AST-004', 'kendaraan', 'KD-KDR-002', 'Motor Dinas Lapangan Diskominfo', '2025-11-12', '2025-11-14', 'Disetujui', '2026-07-26 07:55:23', '2026-07-26 07:55:35'),
(5, 8, 'PMJ-AST-005', 'kendaraan', 'KD-KDR-006', 'Motor Dinas Operasional', '2025-12-02', '2025-12-05', 'Disetujui', '2026-07-26 07:56:57', '2026-07-26 07:57:25');

-- --------------------------------------------------------

--
-- Table structure for table `penempatan_aset`
--

CREATE TABLE `penempatan_aset` (
  `id` bigint UNSIGNED NOT NULL,
  `no_penempatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_penempatan` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penempatan_aset`
--

INSERT INTO `penempatan_aset` (`id`, `no_penempatan`, `jenis_aset`, `kode_aset`, `nama_aset`, `lokasi`, `tanggal_penempatan`, `created_at`, `updated_at`) VALUES
(1, 'PTM-AST-001', 'elektronik', 'KD-ELK-006', 'Scanner', 'Ruang Sekertariat', '2024-02-06', '2026-07-26 08:05:03', '2026-07-26 08:12:09'),
(2, 'PTM-AST-002', 'perabot_kantor', 'KD-PRB-004', 'Meja Rapat Bidang IT', 'Bidang Informatika', '2024-03-13', '2026-07-26 08:05:50', '2026-07-26 08:07:54'),
(3, 'PTM-AST-003', 'kendaraan', 'KD-KDR-004', 'Motor Dinas Bidang Informatika', 'Parkiran depan', '2024-04-08', '2026-07-26 08:07:06', '2026-07-26 11:44:02');

-- --------------------------------------------------------

--
-- Table structure for table `penghapusan_aset`
--

CREATE TABLE `penghapusan_aset` (
  `id` bigint UNSIGNED NOT NULL,
  `no_penghapusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_penghapusan` date NOT NULL,
  `metode_penghapusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alasan_penghapusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penghapusan_aset`
--

INSERT INTO `penghapusan_aset` (`id`, `no_penghapusan`, `jenis_aset`, `kode_aset`, `nama_aset`, `tanggal_penghapusan`, `metode_penghapusan`, `alasan_penghapusan`, `created_at`, `updated_at`) VALUES
(1, 'PGH-AST-001', 'kendaraan', 'KD-KDR-005', 'Mobil Dinas Server dan Jaringan', '2024-10-22', 'Pemusnahan', 'Kendaraan Mengalami rusak berat', '2026-07-26 07:13:43', '2026-07-26 07:13:43'),
(2, 'PGH-AST-002', 'elektronik', 'KD-ELK-005', 'Router', '2024-11-09', 'Pemusnahan', 'Router sudah tidak bisa dipakai lagi', '2026-07-26 07:14:46', '2026-07-26 07:14:46'),
(3, 'PGH-AST-003', 'perabot_kantor', 'KD-PRB-005', 'Rak', '2024-11-10', 'Pemusnahan', 'Tidak bisa digunakan lagi', '2026-07-26 07:15:54', '2026-07-26 07:16:56'),
(4, 'PGH-AST-004', 'elektronik', 'KD-ELK-008', 'Access Point', '2024-07-10', 'Pemusnahan', 'Tidak bisa digunakan lagi', '2026-07-26 07:16:49', '2026-07-26 07:16:49');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'lihat-aset_kendaraan', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(2, 'tambah-aset_kendaraan', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(3, 'detail-aset_kendaraan', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(4, 'edit-aset_kendaraan', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(5, 'hapus-aset_kendaraan', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(6, 'lihat-aset_elektronik', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(7, 'tambah-aset_elektronik', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(8, 'detail-aset_elektronik', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(9, 'edit-aset_elektronik', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(10, 'hapus-aset_elektronik', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(11, 'lihat-aset_perabot_kantor', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(12, 'tambah-aset_perabot_kantor', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(13, 'detail-aset_perabot_kantor', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(14, 'edit-aset_perabot_kantor', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(15, 'hapus-aset_perabot_kantor', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(16, 'lihat-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(17, 'tambah-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(18, 'detail-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(19, 'edit-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(20, 'hapus-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(21, 'approve-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(22, 'reject-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(23, 'selesai-peminjaman_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(24, 'lihat-penempatan_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(25, 'tambah-penempatan_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(26, 'detail-penempatan_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(27, 'edit-penempatan_aset', 'web', '2026-07-25 07:58:22', '2026-07-25 07:58:22'),
(28, 'hapus-penempatan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(29, 'lihat-mutasi_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(30, 'tambah-mutasi_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(31, 'detail-mutasi_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(32, 'edit-mutasi_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(33, 'hapus-mutasi_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(34, 'lihat-pemeliharaan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(35, 'tambah-pemeliharaan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(36, 'detail-pemeliharaan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(37, 'edit-pemeliharaan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(38, 'hapus-pemeliharaan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(39, 'lihat-penghapusan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(40, 'tambah-penghapusan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(41, 'detail-penghapusan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(42, 'edit-penghapusan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(43, 'hapus-penghapusan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(44, 'lihat-asal_perolehan', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(45, 'tambah-asal_perolehan', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(46, 'detail-asal_perolehan', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(47, 'edit-asal_perolehan', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(48, 'hapus-asal_perolehan', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(49, 'lihat-peminjam', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(50, 'tambah-peminjam', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(51, 'detail-peminjam', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(52, 'edit-peminjam', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(53, 'hapus-peminjam', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(54, 'lihat-user', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(55, 'tambah-user', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(56, 'detail-user', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(57, 'edit-user', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(58, 'hapus-user', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(59, 'lihat-role', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(60, 'tambah-role', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(61, 'detail-role', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(62, 'edit-role', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(63, 'hapus-role', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(64, 'lihat-laporan-peminjam', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(65, 'cetak-laporan-peminjam', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(66, 'lihat-laporan-aset_kendaraan', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(67, 'cetak-laporan-aset_kendaraan', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(68, 'lihat-laporan-aset_elektronik', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(69, 'cetak-laporan-aset_elektronik', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(70, 'lihat-laporan-aset_perabot_kantor', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(71, 'cetak-laporan-aset_perabot_kantor', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(72, 'lihat-laporan-peminjaman_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(73, 'cetak-laporan-peminjaman_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(74, 'lihat-laporan-penempatan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(75, 'cetak-laporan-penempatan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(76, 'lihat-laporan-mutasi_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(77, 'cetak-laporan-mutasi_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(78, 'lihat-laporan-pemeliharaan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(79, 'cetak-laporan-pemeliharaan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(80, 'lihat-laporan-penghapusan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23'),
(81, 'cetak-laporan-penghapusan_aset', 'web', '2026-07-25 07:58:23', '2026-07-25 07:58:23');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2026-07-25 07:58:24', '2026-07-25 07:58:24'),
(2, 'Peminjam', 'web', '2026-07-25 08:56:24', '2026-07-25 08:56:24'),
(3, 'Kepala Dinas', 'web', '2026-07-25 09:11:17', '2026-07-25 09:11:17');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(64, 3),
(65, 3),
(66, 3),
(67, 3),
(68, 3),
(69, 3),
(70, 3),
(71, 3),
(72, 3),
(73, 3),
(74, 3),
(75, 3),
(76, 3),
(77, 3),
(78, 3),
(79, 3),
(80, 3),
(81, 3);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Pv9U7QrqZdxqK9Nqp8qoq4MgLTodPnI3HWJln1VI', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSm5sZHV2a0xkUDRaUFhzZFFveHJLTjVTTnJXSlVSdmRTVlRpck5UNCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c2VyIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1785067796),
('tgIiUiGhkz6RFmL88qJPNZaODpOPqeEwPQKJF5hj', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQ2pPUmNpRThObzc5YkdqME1TTFQ0U0hjMFlyRnRiN3c2WnZJQ3pPUiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZW5lbXBhdGFuX2FzZXQvY3JlYXRlIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1785064998);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_depan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_belakang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_depan`, `nama_belakang`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '$2y$12$04yzaPAK/4BNXW7Eg900L.m3ahaUKGINa/A5OgWmMePN7IdF4TMzm', 'Admin', 'Admin', '2026-07-25 07:58:26', '2026-07-25 07:58:26'),
(2, 'Reni', '$2y$12$RvDqC.dCub6937zfovbp4eSMijMi6SpSoj1kgLrQM49jISAXVzDMa', 'Reni', 'Citra', '2026-07-25 08:57:24', '2026-07-25 08:57:24'),
(4, 'Juna', '$2y$12$q/xDZV9UeaYVhSKQItMcUOpRZU8J.4t95GFtRCFUWT6Rya59d0.qS', 'Juna', 'Dana', '2026-07-26 07:17:46', '2026-07-26 07:17:46'),
(5, 'Doni', '$2y$12$Gu/3XzRxWfhJR4yxRHEbQ.lXiDcYFW8gW6JvlS0x53AdXRebSaTsi', 'Doni', 'Martin', '2026-07-26 07:18:27', '2026-07-26 07:18:27'),
(6, 'Agus', '$2y$12$gHi6AzWSHsQcu3B59gv2ieHQl/9BSU.SB2VL1s7X.AEDbAiPXl5Wa', 'Agus', 'Adrian', '2026-07-26 07:18:59', '2026-07-26 08:39:12'),
(7, 'Iwan', '$2y$12$dX9uQBPjyqLPC8yeJGll.e4XOVctUlblbkCtUzCTHVlhb63FrAsCC', 'Iwan', 'Setiawan', '2026-07-26 07:26:42', '2026-07-26 07:26:42'),
(8, 'Mega', '$2y$12$ZMmUkfdb.VOHHJJBmwK9OOe1NgTymQ100lZGbdHsQgraCQkFwkshS', 'Mega', 'Putri', '2026-07-26 07:27:12', '2026-07-26 07:27:12'),
(9, 'Fadhel', '$2y$12$k.SE9gbX0D6UTv.KLlaSyu7wF9w..G0j.3wGVjAldUvuv7lsJ2PVe', 'Fadhel', 'Sanjaya', '2026-07-26 07:27:44', '2026-07-26 11:05:44'),
(15, 'Eman', '$2y$12$zK2tHqfFUlGZnXWVksbzCOLQAGy2T8ANFfO89iCVW5nKcOfvCY1hW', 'Eman', 'Nuel', '2026-07-26 12:09:56', '2026-07-26 12:09:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asal_perolehans`
--
ALTER TABLE `asal_perolehans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `aset_elektronik`
--
ALTER TABLE `aset_elektronik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aset_elektroniks_kode_aset_unique` (`kode_aset`),
  ADD KEY `aset_elektroniks_asal_perolehan_id_foreign` (`asal_perolehan_id`);

--
-- Indexes for table `aset_kendaraan`
--
ALTER TABLE `aset_kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aset_kendaraans_kode_aset_unique` (`kode_aset`),
  ADD KEY `aset_kendaraans_asal_perolehan_id_foreign` (`asal_perolehan_id`);

--
-- Indexes for table `aset_perabot_kantor`
--
ALTER TABLE `aset_perabot_kantor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aset_meubelairs_kode_aset_unique` (`kode_aset`),
  ADD KEY `aset_meubelairs_asal_perolehan_id_foreign` (`asal_perolehan_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `mutasi_aset`
--
ALTER TABLE `mutasi_aset`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mutasi_aset_no_mutasi_unique` (`no_mutasi`);

--
-- Indexes for table `pemeliharaan_aset`
--
ALTER TABLE `pemeliharaan_aset`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pemeliharaan_aset_no_pemeliharaan_unique` (`no_pemeliharaan`);

--
-- Indexes for table `peminjam`
--
ALTER TABLE `peminjam`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman_aset`
--
ALTER TABLE `peminjaman_aset`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_aset_user_id_foreign` (`user_id`);

--
-- Indexes for table `penempatan_aset`
--
ALTER TABLE `penempatan_aset`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aset_penempatan_no_penempatan_unique` (`no_penempatan`);

--
-- Indexes for table `penghapusan_aset`
--
ALTER TABLE `penghapusan_aset`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penghapusan_aset_no_penghapusan_unique` (`no_penghapusan`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asal_perolehans`
--
ALTER TABLE `asal_perolehans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `aset_elektronik`
--
ALTER TABLE `aset_elektronik`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `aset_kendaraan`
--
ALTER TABLE `aset_kendaraan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `aset_perabot_kantor`
--
ALTER TABLE `aset_perabot_kantor`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `mutasi_aset`
--
ALTER TABLE `mutasi_aset`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pemeliharaan_aset`
--
ALTER TABLE `pemeliharaan_aset`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `peminjam`
--
ALTER TABLE `peminjam`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `peminjaman_aset`
--
ALTER TABLE `peminjaman_aset`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `penempatan_aset`
--
ALTER TABLE `penempatan_aset`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `penghapusan_aset`
--
ALTER TABLE `penghapusan_aset`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aset_elektronik`
--
ALTER TABLE `aset_elektronik`
  ADD CONSTRAINT `aset_elektroniks_asal_perolehan_id_foreign` FOREIGN KEY (`asal_perolehan_id`) REFERENCES `asal_perolehans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `aset_kendaraan`
--
ALTER TABLE `aset_kendaraan`
  ADD CONSTRAINT `aset_kendaraans_asal_perolehan_id_foreign` FOREIGN KEY (`asal_perolehan_id`) REFERENCES `asal_perolehans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `aset_perabot_kantor`
--
ALTER TABLE `aset_perabot_kantor`
  ADD CONSTRAINT `aset_meubelairs_asal_perolehan_id_foreign` FOREIGN KEY (`asal_perolehan_id`) REFERENCES `asal_perolehans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman_aset`
--
ALTER TABLE `peminjaman_aset`
  ADD CONSTRAINT `peminjaman_aset_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
