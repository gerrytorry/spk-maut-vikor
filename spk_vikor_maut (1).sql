-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 02 Agu 2025 pada 08.16
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spk_vikor_maut`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alternatifs`
--

CREATE TABLE `alternatifs` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_alternatif` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_alternatif` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `alternatifs`
--

INSERT INTO `alternatifs` (`id`, `kode_alternatif`, `nama_alternatif`, `created_at`, `updated_at`) VALUES
(1, 'A1', 'Amerika Serikat', NULL, NULL),
(2, 'A2', 'Prancis', NULL, NULL),
(3, 'A3', 'Jerman', NULL, NULL),
(4, 'A4', 'Korea Selatan', NULL, NULL),
(5, 'A5', 'Jepang', NULL, NULL),
(6, 'A6', 'Australia', NULL, NULL),
(7, 'A7', 'Belanda', NULL, NULL),
(8, 'A8', 'Spanyol', NULL, NULL),
(9, 'A9', 'Inggris', NULL, NULL),
(10, 'A0', 'Malaysia', NULL, '2024-12-03 06:05:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `kriterias`
--

CREATE TABLE `kriterias` (
  `kode_kriteria` char(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kriteria` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bobot` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kriterias`
--

INSERT INTO `kriterias` (`kode_kriteria`, `nama_kriteria`, `jenis`, `bobot`, `created_at`, `updated_at`) VALUES
('C1', 'Permintaan Pasar', 'Benefit', 27, NULL, '2025-02-13 07:11:43'),
('C2', 'Pangsa Pasar', 'Benefit', 22, NULL, '2025-02-13 09:58:59'),
('C3', 'Tarif Preferensi', 'Benefit', 18, NULL, '2024-12-03 06:08:49'),
('C4', 'Forwarder', 'Cost', 13, NULL, '2025-02-13 07:11:18'),
('C5', 'Payment', 'Benefit', 8, NULL, '2024-12-16 16:10:37'),
('C6', 'Kompetitor', 'Benefit', 4, '2025-02-13 07:08:20', '2025-02-13 07:08:20'),
('C7', 'Stabilitas Ekonomi & Politik', 'Benefit', 4, '2025-02-13 07:09:10', '2025-02-13 09:59:46'),
('C8', 'Perjanjian Perdagangan Internasional (PPI)', 'Benefit', 4, '2025-02-13 07:10:04', '2025-02-13 08:34:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_10_31_125332_create_kriterias_table', 1),
(6, '2024_10_31_125347_create_sub_kriterias_table', 1),
(7, '2024_10_31_125357_create_alternatifs_table', 1),
(8, '2024_11_06_123252_create_penilaians_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penilaians`
--

CREATE TABLE `penilaians` (
  `id` bigint UNSIGNED NOT NULL,
  `alternatif_id` bigint UNSIGNED NOT NULL,
  `sub_kriteria_id` bigint UNSIGNED NOT NULL,
  `kode_kriteria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nilai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penilaians`
--

INSERT INTO `penilaians` (`id`, `alternatif_id`, `sub_kriteria_id`, `kode_kriteria`, `user_id`, `nilai`, `created_at`, `updated_at`) VALUES
(257, 2, 4, 'C1', 12, '4', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(258, 2, 8, 'C2', 12, '3', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(259, 2, 13, 'C3', 12, '3', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(260, 2, 18, 'C4', 12, '3', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(261, 2, 24, 'C5', 12, '4', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(262, 2, 27, 'C6', 12, '3', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(263, 2, 33, 'C7', 12, '4', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(264, 2, 38, 'C8', 12, '4', '2025-04-14 20:25:18', '2025-04-14 20:25:18'),
(265, 3, 5, 'C1', 12, '5', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(266, 3, 8, 'C2', 12, '3', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(267, 3, 14, 'C3', 12, '4', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(268, 3, 18, 'C4', 12, '3', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(269, 3, 24, 'C5', 12, '4', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(270, 3, 27, 'C6', 12, '3', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(271, 3, 33, 'C7', 12, '4', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(272, 3, 38, 'C8', 12, '4', '2025-04-14 20:26:11', '2025-04-14 20:26:11'),
(273, 4, 3, 'C1', 12, '3', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(274, 4, 7, 'C2', 12, '2', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(275, 4, 11, 'C3', 12, '1', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(276, 4, 18, 'C4', 12, '3', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(277, 4, 24, 'C5', 12, '4', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(278, 4, 27, 'C6', 12, '3', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(279, 4, 33, 'C7', 12, '4', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(280, 4, 37, 'C8', 12, '3', '2025-04-14 20:26:58', '2025-04-14 20:26:58'),
(281, 5, 2, 'C1', 12, '2', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(282, 5, 7, 'C2', 12, '2', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(283, 5, 12, 'C3', 12, '2', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(284, 5, 17, 'C4', 12, '2', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(285, 5, 24, 'C5', 12, '4', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(286, 5, 26, 'C6', 12, '4', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(287, 5, 33, 'C7', 12, '4', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(288, 5, 37, 'C8', 12, '3', '2025-04-14 20:27:40', '2025-04-14 20:27:40'),
(289, 6, 5, 'C1', 12, '5', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(290, 6, 9, 'C2', 12, '4', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(291, 6, 13, 'C3', 12, '3', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(292, 6, 17, 'C4', 12, '2', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(293, 6, 40, 'C5', 12, '5', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(294, 6, 28, 'C6', 12, '2', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(295, 6, 33, 'C7', 12, '4', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(296, 6, 39, 'C8', 12, '5', '2025-04-14 20:28:18', '2025-04-14 20:28:18'),
(297, 7, 4, 'C1', 12, '4', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(298, 7, 8, 'C2', 12, '3', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(299, 7, 13, 'C3', 12, '3', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(300, 7, 19, 'C4', 12, '4', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(301, 7, 40, 'C5', 12, '5', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(302, 7, 28, 'C6', 12, '2', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(303, 7, 32, 'C7', 12, '3', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(304, 7, 39, 'C8', 12, '5', '2025-04-14 20:28:53', '2025-04-14 20:28:53'),
(305, 8, 2, 'C1', 12, '2', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(306, 8, 7, 'C2', 12, '2', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(307, 8, 14, 'C3', 12, '4', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(308, 8, 18, 'C4', 12, '3', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(309, 8, 23, 'C5', 12, '3', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(310, 8, 27, 'C6', 12, '3', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(311, 8, 33, 'C7', 12, '4', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(312, 8, 37, 'C8', 12, '3', '2025-04-14 20:29:46', '2025-04-14 20:29:46'),
(313, 9, 4, 'C1', 12, '4', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(314, 9, 9, 'C2', 12, '4', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(315, 9, 15, 'C3', 12, '5', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(316, 9, 19, 'C4', 12, '4', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(317, 9, 24, 'C5', 12, '4', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(318, 9, 26, 'C6', 12, '4', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(319, 9, 33, 'C7', 12, '4', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(320, 9, 39, 'C8', 12, '5', '2025-04-14 20:30:30', '2025-04-14 20:30:30'),
(321, 10, 1, 'C1', 12, '1', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(322, 10, 6, 'C2', 12, '1', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(323, 10, 13, 'C3', 12, '3', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(324, 10, 17, 'C4', 12, '2', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(325, 10, 23, 'C5', 12, '3', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(326, 10, 27, 'C6', 12, '3', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(327, 10, 33, 'C7', 12, '4', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(328, 10, 37, 'C8', 12, '3', '2025-04-14 20:31:06', '2025-04-14 20:31:06'),
(329, 1, 5, 'C1', 12, '5', '2025-05-05 23:54:23', '2025-05-05 23:54:23'),
(330, 1, 9, 'C2', 12, '4', '2025-05-05 23:54:23', '2025-05-05 23:54:23'),
(331, 1, 13, 'C3', 12, '3', '2025-05-05 23:54:23', '2025-05-05 23:54:23'),
(332, 1, 18, 'C4', 12, '3', '2025-05-05 23:54:23', '2025-05-05 23:54:23'),
(333, 1, 40, 'C5', 12, '5', '2025-05-05 23:54:23', '2025-05-05 23:54:23'),
(334, 1, 26, 'C6', 12, '4', '2025-05-05 23:54:23', '2025-05-05 23:54:23'),
(335, 1, 34, 'C7', 12, '5', '2025-05-05 23:54:23', '2025-05-05 23:54:23'),
(336, 1, 39, 'C8', 12, '5', '2025-05-05 23:54:23', '2025-05-05 23:54:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sub_kriterias`
--

CREATE TABLE `sub_kriterias` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_kriteria` char(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_sub` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bobot` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sub_kriterias`
--

INSERT INTO `sub_kriterias` (`id`, `kode_kriteria`, `nama_sub`, `bobot`, `created_at`, `updated_at`) VALUES
(1, 'C1', '0-1000 USD', 1, '2024-12-03 06:11:04', '2025-02-13 06:52:17'),
(2, 'C1', '5000-10.000USD', 2, '2024-12-03 06:11:17', '2025-02-13 06:21:29'),
(3, 'C1', '10.000-15.000USD', 3, '2024-12-03 06:11:26', '2025-02-13 06:20:51'),
(4, 'C1', '15.000-20.000USD', 4, '2024-12-03 06:11:37', '2024-12-03 06:11:37'),
(5, 'C1', '>20.000USD', 5, '2024-12-03 06:11:50', '2024-12-03 06:11:50'),
(6, 'C2', '1-5%', 1, '2024-12-03 06:12:08', '2025-02-13 10:00:55'),
(7, 'C2', '5-10%', 2, '2024-12-03 06:12:22', '2025-02-13 10:01:15'),
(8, 'C2', '10-25%', 3, '2024-12-03 06:12:41', '2025-02-13 10:01:41'),
(9, 'C2', '25-50%', 4, '2024-12-03 06:13:00', '2025-02-13 10:01:57'),
(10, 'C2', '>50%', 5, '2024-12-03 06:13:08', '2025-02-13 10:02:33'),
(11, 'C3', '0-0,5%', 1, '2024-12-03 06:13:22', '2024-12-03 06:13:22'),
(12, 'C3', '0,5-1%', 2, '2024-12-03 06:13:31', '2024-12-03 06:13:31'),
(13, 'C3', '1-5%', 3, '2024-12-03 06:13:41', '2024-12-03 06:13:41'),
(14, 'C3', '5-10%', 4, '2024-12-03 06:13:52', '2024-12-03 06:13:52'),
(15, 'C3', '>10%', 5, '2024-12-03 06:14:00', '2024-12-03 06:14:00'),
(16, 'C4', '0-1000 USD', 1, '2024-12-03 06:14:17', '2024-12-03 06:14:17'),
(17, 'C4', '1000-3000USD', 2, '2024-12-03 06:14:29', '2024-12-03 06:14:29'),
(18, 'C4', '3000-5000USD', 3, '2024-12-03 06:14:43', '2024-12-03 06:14:43'),
(19, 'C4', '5000-10.000USD', 4, '2024-12-03 06:14:53', '2024-12-03 06:14:53'),
(20, 'C4', '>10.000USD', 5, '2024-12-03 06:15:01', '2024-12-03 06:15:01'),
(21, 'C5', 'Advance Payment - Kurang Baik', 1, '2024-12-03 06:15:14', '2025-02-13 09:45:49'),
(22, 'C5', 'Open Account - Cukup Baik', 2, '2024-12-03 06:15:24', '2025-02-13 09:46:11'),
(23, 'C5', 'Collection - Baik', 3, '2024-12-03 06:15:34', '2025-02-13 09:48:24'),
(24, 'C5', 'Documentary Collection - Lebih Baik', 4, '2024-12-03 06:15:42', '2025-02-13 10:15:15'),
(25, 'C6', '<10', 5, '2025-02-13 07:17:14', '2025-02-13 07:59:36'),
(26, 'C6', '10-50', 4, '2025-02-13 07:56:23', '2025-02-13 07:56:23'),
(27, 'C6', '50-100', 3, '2025-02-13 07:56:43', '2025-02-13 07:56:43'),
(28, 'C6', '100-500', 2, '2025-02-13 07:57:26', '2025-02-13 07:57:26'),
(29, 'C6', '>500', 1, '2025-02-13 07:58:09', '2025-02-13 07:58:09'),
(30, 'C7', 'Negara dalam krisis ekonomi atau politik - Kurang Baik', 1, '2025-02-13 08:05:05', '2025-02-13 10:30:20'),
(31, 'C7', 'Ekonomi fluktuatif, ada ketidakpastian kebijakan - Cukup Baik', 2, '2025-02-13 08:05:19', '2025-02-13 10:24:49'),
(32, 'C7', 'Beberapa risiko ekonomi atau politik - Baik', 3, '2025-02-13 08:05:44', '2025-02-13 10:26:40'),
(33, 'C7', 'Ada pertumbuhan ekonomi positif - Lebih Baik', 4, '2025-02-13 08:06:01', '2025-02-13 10:27:03'),
(34, 'C7', 'Ekonomi kuat, kebijakan perdagangan jelas - Sangat Baik', 5, '2025-02-13 08:06:51', '2025-02-13 10:27:29'),
(35, 'C8', 'Tidak mendapat manfaat dari perjanjian perdagangan - Kurang Baik', 1, '2025-02-13 08:35:22', '2025-02-13 10:06:11'),
(36, 'C8', 'Terdaftar dalam perjanjian bilateral terbatas - Cukup Baik', 2, '2025-02-13 08:35:45', '2025-02-13 10:06:30'),
(37, 'C8', 'Memiliki akses melalui beberapa FTA - Baik', 3, '2025-02-13 08:36:04', '2025-02-13 10:06:50'),
(38, 'C8', 'Memanfaatkan banyak perjanjian perdagangan internasional - Lebih Baik', 4, '2025-02-13 08:36:19', '2025-02-13 10:15:54'),
(39, 'C8', 'Memenuhi semua syarat untuk tarif preferensial di banyak negara - Sangat Baik', 5, '2025-02-13 08:36:34', '2025-02-13 10:16:20'),
(40, 'C5', 'Letter Of Credit - Sangat Baik', 5, '2025-02-13 09:39:26', '2025-02-13 09:46:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(10, 'Tiro Malik', 'tiromalik2', 'tiromalik@gmail.com', 'admin', NULL, '$2y$12$qdhlMGbTn3p2IAJfrm7EF.3ev/1O4Cgme4jQwfYsD8BfCaGoLtAqa', NULL, NULL, '2025-04-14 20:15:00'),
(12, 'Tiro Malik Al Hamid', 'tiromalik', 'tiromalik09@gmail.com', 'admin', NULL, '$2y$12$r6e5zpKq488lSIZcAhWgxuVB11mPn7p.lohtq6AsTI4JvCt.gEi5C', NULL, '2025-04-14 20:09:58', '2025-04-14 20:15:24');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alternatifs`
--
ALTER TABLE `alternatifs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kriterias`
--
ALTER TABLE `kriterias`
  ADD PRIMARY KEY (`kode_kriteria`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `penilaians`
--
ALTER TABLE `penilaians`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penilaians_alternatif_id_foreign` (`alternatif_id`),
  ADD KEY `penilaians_sub_kriteria_id_foreign` (`sub_kriteria_id`),
  ADD KEY `penilaians_kode_kriteria_foreign` (`kode_kriteria`),
  ADD KEY `penilaians_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `sub_kriterias`
--
ALTER TABLE `sub_kriterias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_kriterias_kode_kriteria_foreign` (`kode_kriteria`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alternatifs`
--
ALTER TABLE `alternatifs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `penilaians`
--
ALTER TABLE `penilaians`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=337;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sub_kriterias`
--
ALTER TABLE `sub_kriterias`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `penilaians`
--
ALTER TABLE `penilaians`
  ADD CONSTRAINT `penilaians_alternatif_id_foreign` FOREIGN KEY (`alternatif_id`) REFERENCES `alternatifs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaians_kode_kriteria_foreign` FOREIGN KEY (`kode_kriteria`) REFERENCES `kriterias` (`kode_kriteria`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaians_sub_kriteria_id_foreign` FOREIGN KEY (`sub_kriteria_id`) REFERENCES `sub_kriterias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaians_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sub_kriterias`
--
ALTER TABLE `sub_kriterias`
  ADD CONSTRAINT `sub_kriterias_kode_kriteria_foreign` FOREIGN KEY (`kode_kriteria`) REFERENCES `kriterias` (`kode_kriteria`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
