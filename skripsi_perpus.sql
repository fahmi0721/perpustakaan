-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 22, 2026 at 12:59 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `skripsi_perpus`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isbn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_terbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` bigint NOT NULL,
  `mapel_id` bigint DEFAULT NULL,
  `kelas_id` bigint DEFAULT NULL,
  `rak_id` bigint NOT NULL,
  `jumlah_stok` int NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `kode`, `isbn`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `kategori_id`, `mapel_id`, `kelas_id`, `rak_id`, `jumlah_stok`, `deskripsi`, `cover`, `created_at`, `updated_at`) VALUES
(5, '-', '-', 'PENDIDIKAN AGAMA ISLAM', 'AFRIZA MUSLIM, S.S', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 4, 2, 73, 'PENDIDIKAN AGAMA ISLAM', '6a1833f509abf.jpg', '2026-05-23 00:46:02', '2026-05-28 04:24:21'),
(6, '-', '-', 'PENDIDIKAN AGAMA ISLAM', 'AFRIZA MUSLIM, S.S', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 4, 2, 73, 'PENDIDIKAN AGAMA ISLAM', NULL, NULL, NULL),
(7, '-', '-', 'KODING & KECERDASAN ARTIFISIAL', 'PETRUS CLEVER K', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 2, 2, 1, 'KODING & KECERDASAN ARTIFISIAL', NULL, NULL, NULL),
(8, '-', '-', 'PENDIDIKAN PANCASILA', 'DWI WINARNO, S.Pd', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 3, 2, 87, 'PENDIDIKAN PANCASILA', NULL, NULL, NULL),
(9, '-', '-', 'MATEMATIKA', 'PRIYANTO, S.Si', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 4, 2, 262, 'MATEMATIKA', NULL, NULL, NULL),
(10, '-', '-', 'PJOK', 'ARDES WIDIYANTO, S.Pd', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 3, 2, 109, 'PJOK', NULL, NULL, NULL),
(11, '-', '-', 'INFORMATIKA', 'CANDRA YANU WARDHANA, S.Kom', 'GLOBAL OFFSET SEJAHTERA', '2018', 7, NULL, 3, 2, 1, 'INFORMATIKA', NULL, NULL, NULL),
(12, '-', '-', 'ENGLISH FOR NUSANTARA', 'PRIYONO DARMANTO, S.Pd', 'GLOBAL OFFSET SEJAHTERA', '2018', 7, NULL, 3, 2, 106, 'ENGLISH FOR NUSANTARA', NULL, NULL, NULL),
(13, '-', '-', 'PRAKARYA', 'SUMIATI', 'CV. GILANG PRATAMA', '2018', 7, NULL, 2, 2, 153, 'PRAKARYA', NULL, NULL, NULL),
(14, '-', '-', 'IPA', 'MEIKA APRIANI, S.Pd', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 2, 2, 151, 'IPA', NULL, NULL, NULL),
(15, '-', '-', 'IPS', 'SAHID W. APRIYANTO, S.S', 'GLOBAL OFFSET SEJAHTERA', '2017', 7, NULL, 2, 2, 78, 'IPS', NULL, NULL, NULL),
(16, '-', '-', 'BAHASA INDONESIA', 'AGUS TRIANTO', 'KEMENTRIAN', '2018', 7, NULL, 2, 2, 91, 'BAHASA INDONESIA', NULL, NULL, NULL),
(17, '-', '-', 'SENI BUDAYA', 'EKO PURNOMO', 'KEMENTRIAN', '2017', 7, NULL, 2, 2, 70, 'SENI BUDAYA', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kategori_buku`
--

CREATE TABLE `kategori_buku` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_buku`
--

INSERT INTO `kategori_buku` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Pendidikan', '2026-05-20 14:43:45', '2026-05-20 14:43:45'),
(2, 'Novel', '2026-05-20 14:44:07', '2026-05-20 14:44:07'),
(7, 'Pelajaran', '2026-05-22 23:50:23', '2026-05-22 23:50:39'),
(8, 'Cerita Rakyat', '2026-05-23 00:27:54', '2026-05-23 00:27:54'),
(9, 'Sejarah', '2026-05-23 00:28:11', '2026-05-23 00:28:11'),
(10, 'Olahraga', '2026-05-23 00:28:22', '2026-05-23 00:28:22'),
(11, 'Inggris', '2026-05-23 00:28:30', '2026-05-23 00:28:30'),
(12, 'Koding', '2026-05-23 00:28:38', '2026-05-23 00:28:38'),
(13, 'Umum', '2026-05-23 00:28:51', '2026-05-23 00:28:51');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(2, 'VII', '2026-05-20 08:06:11', '2026-05-20 08:06:11'),
(3, 'VIII', '2026-05-20 08:06:18', '2026-05-20 08:06:18'),
(4, 'IX', '2026-05-20 08:06:26', '2026-05-20 08:06:26');

-- --------------------------------------------------------

--
-- Table structure for table `kelas_group`
--

CREATE TABLE `kelas_group` (
  `id` bigint UNSIGNED NOT NULL,
  `kelas_id` bigint NOT NULL,
  `pegawai_id` bigint NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas_group`
--

INSERT INTO `kelas_group` (`id`, `kelas_id`, `pegawai_id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 2, 5, '1', NULL, NULL),
(2, 2, 13, '2', '2026-05-21 09:04:25', '2026-05-23 00:38:18'),
(4, 2, 14, '3', '2026-05-23 00:38:40', '2026-05-23 00:38:40'),
(5, 3, 15, '1', '2026-05-23 00:38:53', '2026-05-23 00:38:53'),
(6, 3, 16, '2', '2026-05-23 00:39:05', '2026-05-23 00:39:05'),
(7, 3, 17, '3', '2026-05-23 00:39:17', '2026-05-23 00:39:17'),
(8, 4, 18, '1', '2026-05-23 00:39:32', '2026-05-23 00:39:40'),
(9, 4, 19, '2', '2026-05-23 00:40:01', '2026-05-23 00:40:01'),
(10, 4, 20, '3', '2026-05-23 00:40:16', '2026-05-23 00:40:16');

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'IPA', '2026-05-20 08:15:13', '2026-05-20 08:15:38'),
(2, 'Matematika', '2026-05-20 08:15:47', '2026-05-20 08:15:47'),
(3, 'IPS', '2026-05-20 08:15:58', '2026-05-20 08:15:58'),
(4, 'PAI', '2026-05-22 23:50:57', '2026-05-23 00:29:45'),
(5, 'Bahasa Indonesia', '2026-05-23 00:29:05', '2026-05-23 00:29:21'),
(6, 'PKN', '2026-05-23 00:29:36', '2026-05-23 00:29:36'),
(7, 'Bahasa Inggris', '2026-05-23 00:29:59', '2026-05-23 00:29:59'),
(8, 'PJOK', '2026-05-23 00:30:08', '2026-05-23 00:30:08'),
(9, 'Seni Budaya', '2026-05-23 00:30:16', '2026-05-23 00:30:16'),
(10, 'PRAKARYA', '2026-05-23 00:30:24', '2026-05-23 00:30:24'),
(11, 'TIK', '2026-05-23 00:30:31', '2026-05-23 00:30:31');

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
(2, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(3, '2026_05_18_222411_create_master_data_table', 2),
(4, '2026_05_18_222722_create_kelas_group_table', 3),
(5, '2026_05_18_222844_create_siswa_table', 4),
(6, '2026_05_18_223018_create_pegawai_table', 5),
(7, '2026_05_18_223133_create_buku_table', 6),
(8, '2026_05_18_223452_create_pinjaman_table', 7),
(9, '2026_05_18_223755_create_pelunasan_denda_table', 8),
(10, '2026_05_18_223930_create_pegaturan_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'L',
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nip`, `nama`, `jk`, `alamat`, `jabatan`, `created_at`, `updated_at`) VALUES
(1, '-', 'HASIRUN, S.Pd., Gr', 'L', '-', 'KEPALA SEKOLAH', '2026-05-21 16:10:39', '2026-05-21 08:22:01'),
(2, '-', 'HAMIATI, S.Pd., Gr', 'P', '-', 'KETUA PERPUS', '2026-05-21 08:23:38', '2026-05-21 08:23:38'),
(3, '-', 'YUYUNG SRIPRATIWI, S.Pd', 'L', '-', 'STAF LAYANAN', '2026-05-21 08:24:04', '2026-05-21 08:24:04'),
(5, '-', 'LA HARIS, S.Pd., Gr', 'L', '-', 'GURU', '2026-05-21 08:26:00', '2026-05-21 08:26:00'),
(6, '-', 'WA ODE IRMA ERPINA, S.Pd', 'P', '-', 'GURU', '2026-05-23 00:34:14', '2026-05-23 00:34:14'),
(7, '-', 'MAYANG ATMA ADINDA, S.Pd', 'P', '-', 'GURU', '2026-05-23 00:34:29', '2026-05-23 00:34:29'),
(8, '-', 'LA IRISANI, S.Pd., Gr', 'P', '-', 'STAF REFERENSI', '2026-05-23 00:34:48', '2026-05-23 00:34:48'),
(9, '-', 'WA ICA, S.Pd', 'P', '-', 'GURU', '2026-05-23 00:35:02', '2026-05-23 00:35:02'),
(10, '-', 'FIJAI, S.Pd', 'L', '-', 'GURU', '2026-05-23 00:35:22', '2026-05-23 00:35:22'),
(11, '-', 'DASNIA, S.Pd', 'P', '-', 'STAF ADMINISTRASI', '2026-05-23 00:35:37', '2026-05-23 00:35:37'),
(12, '-', 'AHMAD EFENDI, S.Pd', 'P', '-', 'GURU', '2026-05-23 00:35:53', '2026-05-23 00:35:53'),
(13, '-', 'NOFIANTI, S.Pd.,Gr', 'P', '-', 'GURU', '2026-05-23 00:36:18', '2026-05-23 00:36:18'),
(14, '-', 'ISMAIL, S.Pd.,Gr', 'P', '-', 'GURU', '2026-05-23 00:36:31', '2026-05-23 00:36:31'),
(15, '-', 'SRI WAHYU NINGSIH, S.Pd.,Gr', 'P', '-', 'GURU', '2026-05-23 00:36:55', '2026-05-23 00:36:55'),
(16, '-', 'FITRIA, S.Pd.,Gr', 'P', '-', 'GURU', '2026-05-23 00:37:08', '2026-05-23 00:37:08'),
(17, '-', 'LA SIUDI, S.Pd.,Gr', 'P', '-', 'GURU', '2026-05-23 00:37:19', '2026-05-23 00:37:19'),
(18, '-', 'HERNIATI, S.Pd.,Gr', 'P', '-', 'GURU', '2026-05-23 00:37:31', '2026-05-23 00:37:31'),
(19, '-', 'ALDINTOS, S.Pd.,Gr', 'L', '-', 'GURU', '2026-05-23 00:37:44', '2026-05-23 00:37:44'),
(20, '-', 'SIATNO, S.Pd.,Gr', 'P', '-', 'GURU', '2026-05-23 00:37:55', '2026-05-23 00:37:55');

-- --------------------------------------------------------

--
-- Table structure for table `pelunasan_denda`
--

CREATE TABLE `pelunasan_denda` (
  `id` bigint UNSIGNED NOT NULL,
  `pinjaman_id` bigint NOT NULL,
  `count_day` int NOT NULL,
  `nominal_denda` int NOT NULL,
  `jumlah_denda` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelunasan_denda`
--

INSERT INTO `pelunasan_denda` (`id`, `pinjaman_id`, `count_day`, `nominal_denda`, `jumlah_denda`, `created_at`, `updated_at`) VALUES
(6, 2, 2, 1000, 2000, '2026-05-26 09:37:54', '2026-05-26 09:37:54'),
(7, 11, 1, 1000, 1000, '2026-05-26 10:06:51', '2026-05-26 10:06:51');

--
-- Triggers `pelunasan_denda`
--
DELIMITER $$
CREATE TRIGGER `update_pinjaman` BEFORE DELETE ON `pelunasan_denda` FOR EACH ROW UPDATE pinjaman SET tgl_kembali = null, status = 'open', updated_at=now()
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_sistem` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_sekolah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `max_day_pinjam` int NOT NULL,
  `max_count_pinjam` int NOT NULL,
  `nominal_denda` int NOT NULL,
  `max_day_denda` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_sistem`, `nama_sekolah`, `max_day_pinjam`, `max_count_pinjam`, `nominal_denda`, `max_day_denda`, `created_at`, `updated_at`) VALUES
(1, 'SIMPUS BATUATAS', 'SMPN 1 BATUATAS', 7, 2, 1000, 7000, '2026-05-18 22:28:14', '2026-05-23 07:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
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
-- Table structure for table `pinjaman`
--

CREATE TABLE `pinjaman` (
  `id` bigint UNSIGNED NOT NULL,
  `no_tiket` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siswa_id` bigint NOT NULL,
  `buku_id` bigint NOT NULL,
  `tgl_awal` date NOT NULL,
  `tgl_akhir` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `durasi_pinjam` int NOT NULL,
  `status` enum('draft','open','close') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `no_tiket`, `siswa_id`, `buku_id`, `tgl_awal`, `tgl_akhir`, `tgl_kembali`, `durasi_pinjam`, `status`, `created_at`, `updated_at`) VALUES
(2, 'PJM-20260524-1112', 1, 6, '2026-05-24', '2026-05-25', '2026-05-27', 3, 'close', '2026-05-24 00:18:02', '2026-05-26 09:37:54'),
(10, 'PJM-20260524-1115', 1, 6, '2026-05-24', '2026-05-29', NULL, 2, 'open', '2026-05-24 01:38:58', '2026-05-26 17:37:41'),
(11, 'PJM-20260526-0001', 3, 11, '2026-05-26', '2026-05-26', '2026-05-27', 1, 'close', '2026-05-26 08:01:42', '2026-05-26 10:06:51'),
(12, 'PJM-20260528-0001', 3, 5, '2026-05-26', '2026-05-27', NULL, 1, 'open', '2026-05-28 04:28:01', '2026-05-28 04:40:14'),
(14, 'PJM-20260529-0001', 3, 5, '2026-05-29', '2026-06-01', NULL, 3, 'draft', '2026-05-28 23:39:49', '2026-05-28 23:39:49');

-- --------------------------------------------------------

--
-- Table structure for table `rak`
--

CREATE TABLE `rak` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rak`
--

INSERT INTO `rak` (`id`, `kode`, `nama`, `created_at`, `updated_at`) VALUES
(2, '001', 'Rak A', '2026-05-20 08:27:31', '2026-05-20 08:27:31'),
(3, '002', 'Rak B', '2026-05-20 08:27:41', '2026-05-20 08:27:41'),
(4, '003', 'Rak C', '2026-05-20 08:27:51', '2026-05-20 08:27:51');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `nis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'L',
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas_group_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama`, `jk`, `alamat`, `kelas_group_id`, `created_at`, `updated_at`) VALUES
(1, '3132848985', 'FARDILA LA BECA', 'P', '-', 1, '2026-05-21 11:13:36', '2026-05-23 00:11:02'),
(3, '3123342010', 'ADE RAESYA ODE', 'P', '-', 2, '2026-05-23 00:11:23', '2026-05-23 00:11:23'),
(4, '3120575130', 'AL MUSADAR', 'P', '-', 8, '2026-05-23 00:41:28', '2026-05-23 00:42:07'),
(5, '3112789929', 'WA ODE MONALISA', 'P', '-', 9, '2026-05-23 00:41:53', '2026-05-23 00:41:53'),
(6, '3105223924', 'LA FAJRAN', 'L', '-', 10, '2026-05-23 00:42:31', '2026-05-23 00:42:31'),
(7, '3137251513', 'INUNG AISYARAH', 'P', '-', 5, '2026-05-23 00:42:53', '2026-05-23 00:42:53'),
(8, '3112079121', 'LA ASFASRIN', 'L', '-', 6, '2026-05-23 00:43:25', '2026-05-23 00:43:36'),
(9, '3124436437', 'ABDUL RAHMAD', 'L', '-', 7, '2026-05-23 00:43:52', '2026-05-23 00:43:52'),
(10, '3132927787', 'AMEL MEDIANTI', 'P', '-', 1, '2026-05-23 00:44:11', '2026-05-23 00:44:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('admin','pegawai','siswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `data_id` bigint DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `level`, `data_id`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'admin', NULL, '$2y$10$M8XQbmsNaGGo9pQ.02dXP.aO8djEX5qUpfg9oAHkqX8mvjrRewSpe', '2026-05-18 22:24:57', '2026-05-18 22:24:57'),
(5, 'FARDILA LA BECA', 'tes2', 'siswa', 1, '$2y$10$5kLZw84rVsPtAGSTTcnWyu1vR2d/p5Pl7/mXjtuhKJvqGwQUEewFG', '2026-05-23 08:31:24', '2026-05-23 08:31:24'),
(6, 'HARISUN, S.Pd., Gr', 'tes1', 'pegawai', 1, '$2y$10$ILhY20oZ5kLKH0ZrlYlVJ.h08wb4o/zwS5seNKsWkSh66zOhnj8PG', '2026-05-26 09:49:19', '2026-05-26 09:49:19'),
(7, 'ADE RAESYA ODE', 'ade', 'siswa', 3, '$2y$10$oXJ7.jHpmxf1MUGE3OUfTuRTU1VIMDUWopq./qxZZHLy6Gbu79Qx2', '2026-05-28 04:25:47', '2026-05-28 04:25:47');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_denda_pinjaman`
-- (See below for the actual view)
--
CREATE TABLE `view_denda_pinjaman` (
`pinjaman_id` bigint unsigned
,`no_tiket` varchar(255)
,`tgl_awal` date
,`tgl_akhir` date
,`jumlah_hari_denda` int
,`nominal_denda` int
,`total_denda` bigint
,`status_denda` varchar(14)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_stok_buku`
-- (See below for the actual view)
--
CREATE TABLE `view_stok_buku` (
`id` bigint unsigned
,`judul` varchar(255)
,`jumlah_stok` int
,`jumlah_dipinjam` bigint
,`stok_tersedia` bigint
,`status_stok` varchar(14)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas_group`
--
ALTER TABLE `kelas_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pelunasan_denda`
--
ALTER TABLE `pelunasan_denda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rak`
--
ALTER TABLE `rak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kelas_group`
--
ALTER TABLE `kelas_group`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pelunasan_denda`
--
ALTER TABLE `pelunasan_denda`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `rak`
--
ALTER TABLE `rak`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

-- --------------------------------------------------------

--
-- Structure for view `view_denda_pinjaman`
--
DROP TABLE IF EXISTS `view_denda_pinjaman`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_denda_pinjaman`  AS SELECT `p`.`id` AS `pinjaman_id`, `p`.`no_tiket` AS `no_tiket`, `p`.`tgl_awal` AS `tgl_awal`, `p`.`tgl_akhir` AS `tgl_akhir`, (case when (`pd`.`id` is not null) then 0 when (curdate() <= `p`.`tgl_akhir`) then 0 else (to_days(curdate()) - to_days(`p`.`tgl_akhir`)) end) AS `jumlah_hari_denda`, `pg`.`nominal_denda` AS `nominal_denda`, (case when (`pd`.`id` is not null) then 0 when (curdate() <= `p`.`tgl_akhir`) then 0 else least(((to_days(curdate()) - to_days(`p`.`tgl_akhir`)) * `pg`.`nominal_denda`),`pg`.`max_day_denda`) end) AS `total_denda`, (case when (`pd`.`id` is not null) then 'Lunas' when (curdate() <= `p`.`tgl_akhir`) then 'Belum Denda' else 'Denda Berjalan' end) AS `status_denda` FROM ((`pinjaman` `p` join `pengaturan` `pg`) left join `pelunasan_denda` `pd` on((`pd`.`pinjaman_id` = `p`.`id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `view_stok_buku`
--
DROP TABLE IF EXISTS `view_stok_buku`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_stok_buku`  AS SELECT `b`.`id` AS `id`, `b`.`judul` AS `judul`, `b`.`jumlah_stok` AS `jumlah_stok`, coalesce(count(`p`.`id`),0) AS `jumlah_dipinjam`, (`b`.`jumlah_stok` - coalesce(count(`p`.`id`),0)) AS `stok_tersedia`, (case when ((`b`.`jumlah_stok` - coalesce(count(`p`.`id`),0)) <= 0) then 'Tidak Tersedia' else 'Tersedia' end) AS `status_stok` FROM (`buku` `b` left join `pinjaman` `p` on(((`p`.`buku_id` = `b`.`id`) and (`p`.`status` = 'open')))) GROUP BY `b`.`id`, `b`.`judul`, `b`.`jumlah_stok` ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
