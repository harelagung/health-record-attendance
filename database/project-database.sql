/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `formulir`;
CREATE TABLE `formulir` (
  `id_formulir` bigint NOT NULL AUTO_INCREMENT,
  `id_karyawan` int NOT NULL,
  `tgl_formulir` date NOT NULL,
  `status` char(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tgl_mulai` date DEFAULT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `lama_cuti` int DEFAULT NULL,
  `jenis_cuti` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `tgl_ijin` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `alasan_ijin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `bukti` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `status_approved` char(1) DEFAULT '0',
  `alasan_penolakan` text,
  PRIMARY KEY (`id_formulir`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `health_status`;
CREATE TABLE `health_status` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_karyawan` int NOT NULL,
  `date` date NOT NULL,
  `kehadiran` enum('hadir','tidak hadir') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('sehat','sakit','pulang_cepat','belum_absen') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `health_status_id_karyawan_date_unique` (`id_karyawan`,`date`),
  CONSTRAINT `health_status_id_karyawan_foreign` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=220 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `karyawan`;
CREATE TABLE `karyawan` (
  `id_karyawan` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenkel` enum('Laki-Laki','Perempuan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` enum('Quality Control','Production Control','Painting','Casting','Machining','HR','Engineering','Finance') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_health_modal_shown` datetime DEFAULT NULL,
  `jabatan` enum('Admin','Staff','Operator','Leader','Foreman','Supervisor','Assistant Manager','Manager') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_perkawinan` enum('Lajang','Menikah','Bercerai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_pekerja` enum('Kontrak','Tetap') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `join` date NOT NULL,
  `end` date NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$2y$12$Bd66WDCcAj22TaiyURMatOvDuO0F.Gifhf.9zahm5A2yvfFech5AW',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `foto` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `face_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `face_descriptor` json DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_karyawan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `lokasi`;
CREATE TABLE `lokasi` (
  `id_lokasi` int NOT NULL AUTO_INCREMENT,
  `lokasi_kantor` varchar(255) NOT NULL,
  `radius` smallint NOT NULL,
  PRIMARY KEY (`id_lokasi`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `presensi`;
CREATE TABLE `presensi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_karyawan` int NOT NULL,
  `tgl_presensi` date NOT NULL,
  `shift` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_in` time DEFAULT NULL,
  `jam_out` time DEFAULT NULL,
  `foto_in` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_out` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_in` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_out` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




INSERT INTO `formulir` (`id_formulir`, `id_karyawan`, `tgl_formulir`, `status`, `tgl_mulai`, `tgl_selesai`, `lama_cuti`, `jenis_cuti`, `tgl_ijin`, `jam_mulai`, `jam_selesai`, `alasan_ijin`, `keterangan`, `bukti`, `status_approved`, `alasan_penolakan`) VALUES
(20, 19231641, '2025-05-26', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-28', '07:00:00', '10:00:00', 'Urusan Keluarga', 'keperluan keluarga', '19231641-20250526.jpg', '2', 'kurang meyakinkan'),
(21, 19230018, '2025-04-26', 'Cuti', '2025-05-05', '2025-09-05', 90, 'Cuti Melahirkan', NULL, NULL, NULL, NULL, 'melahirkan', '19230018-20250426.png', '1', NULL),
(22, 19230018, '2025-04-27', 'Cuti', '2025-04-28', '2025-04-28', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'ada perlu', NULL, '2', NULL),
(23, 19231641, '2025-05-02', 'Cuti', '2025-05-02', '2025-05-05', 2, 'Cuti Istri Melahirkan', NULL, NULL, NULL, NULL, 'istri melahirkan', NULL, '1', NULL),
(24, 19230018, '2025-05-04', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-05', '10:00:00', '11:00:00', 'Dinas Luar', 'ingin ke bank', NULL, '1', NULL),
(25, 19231641, '2025-05-06', 'Cuti', '2025-05-07', '2025-05-07', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'mau mudik', NULL, '1', NULL),
(27, 19231641, '2025-05-10', 'Cuti', '2025-05-21', '2025-05-23', 3, 'Cuti Menikah', NULL, NULL, NULL, NULL, 'get married', NULL, '1', NULL),
(28, 19231641, '2025-05-10', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-05', '08:05:00', '10:00:00', 'Pulang Cepat', 'healing', NULL, '1', NULL),
(29, 19230018, '2025-05-10', 'Cuti', '2025-05-12', '2025-05-14', 3, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'keperluan keluarga', NULL, '1', NULL),
(30, 19232566, '2025-05-11', 'Cuti', '2025-05-13', '2025-05-14', 2, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'keperluan keluarga', NULL, '2', 'sertakan foto bukti'),
(31, 19231641, '2025-05-24', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-05', '08:05:00', '12:00:00', 'Pulang Cepat', 'healing', '19231641-20250524.jpg', '0', NULL),
(38, 19230018, '2025-05-22', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-23', '07:00:00', '11:08:00', 'Sakit', 'mau ke dokter', NULL, '0', NULL),
(39, 19232029, '2025-05-22', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-23', '07:00:00', '06:00:00', 'Sakit', 'mau ke dokter', NULL, '0', NULL),
(51, 19230761, '2025-05-22', 'Cuti', '2025-05-23', '2025-05-23', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'sasda', NULL, '0', NULL),
(53, 19232029, '2025-05-22', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-23', '04:00:00', '06:07:00', 'Sakit', 'sakit', NULL, '0', NULL),
(55, 19230386, '2025-05-22', 'Cuti', '2025-05-26', '2025-05-26', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'ingin pulang kampung', '19230386-20250522.jpg', '0', NULL),
(61, 19231641, '2025-05-26', 'Cuti', '2025-05-26', '2025-05-26', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'pulang kampung unutk mengurus surat domisili', '19231641-20250526.jpg', '0', NULL),
(63, 19231641, '2025-05-24', 'Ijin', NULL, NULL, NULL, NULL, '2025-05-28', '05:00:00', '11:00:00', 'Urusan Keluarga', 'tes', NULL, '0', NULL),
(64, 19230866, '2025-05-24', 'Cuti', '2025-06-02', '2025-06-04', 3, 'Cuti Menikah', NULL, NULL, NULL, NULL, 'menikah', NULL, '0', NULL),
(67, 19232566, '2025-05-26', 'Cuti', '2025-05-27', '2025-05-27', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'keperluan lain', '19232566-20250526.jpg', '1', NULL),
(69, 19232566, '2025-06-18', 'Cuti', '2025-06-19', '2025-06-19', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'ingin liburan', NULL, '0', NULL),
(70, 19232566, '2025-06-20', 'Cuti', '2025-06-20', '2025-06-22', 1, 'Cuti Tahunan', NULL, NULL, NULL, NULL, 'mau healing', NULL, '2', 'lampirkan bukti'),
(71, 19232566, '2025-06-20', 'Ijin', NULL, NULL, NULL, NULL, '2025-06-25', '07:00:00', '12:00:00', 'Pulang Cepat', 'lagi ada keperluan', NULL, '0', NULL);
INSERT INTO `health_status` (`id`, `id_karyawan`, `date`, `kehadiran`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 19230866, '2025-08-08', NULL, 'sehat', NULL, '2025-08-08 19:33:37', '2025-08-08 19:33:37'),
(2, 19232029, '2025-07-08', NULL, 'sehat', NULL, '2025-08-08 19:34:36', '2025-08-08 19:34:36'),
(3, 19232029, '2025-08-08', NULL, 'sakit', 'sakit', '2025-08-08 19:35:37', '2025-08-08 19:35:37'),
(4, 19231641, '2025-08-07', 'hadir', 'sakit', 'sakit', '2025-08-07 21:06:24', '2025-08-08 21:06:24'),
(5, 19231641, '2025-08-08', 'tidak hadir', 'belum_absen', NULL, '2025-08-08 21:23:26', '2025-08-09 19:43:34'),
(6, 19231641, '2025-08-09', 'hadir', 'pulang_cepat', 'sakit aja', '2025-08-09 14:40:24', '2025-08-09 19:43:09'),
(7, 19230866, '2025-08-09', NULL, 'sehat', NULL, '2025-08-09 08:02:09', '2025-08-09 19:44:18'),
(8, 19232045, '2025-08-09', NULL, 'sehat', NULL, '2025-08-09 19:53:54', '2025-08-09 19:53:54'),
(9, 19982121, '2025-08-09', NULL, 'sehat', NULL, '2025-08-09 21:23:42', '2025-08-09 21:23:42'),
(10, 19232566, '2025-08-09', NULL, 'sehat', NULL, '2025-08-09 21:12:16', '2025-08-09 21:12:16'),
(24, 19231641, '2025-08-10', 'hadir', 'sehat', NULL, '2025-08-10 14:36:32', '2025-08-10 15:48:58'),
(25, 19230018, '2025-08-10', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-10 14:37:06', '2025-08-10 14:37:06'),
(26, 19230386, '2025-08-10', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-10 14:37:06', '2025-08-10 14:37:06'),
(27, 19230761, '2025-08-10', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-10 14:37:06', '2025-08-10 14:37:06'),
(28, 19230866, '2025-08-10', 'hadir', 'sehat', NULL, '2025-08-10 14:37:06', '2025-08-10 14:38:01'),
(29, 19232029, '2025-08-10', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-10 14:37:06', '2025-08-10 14:37:06'),
(30, 19232045, '2025-08-10', 'hadir', 'sakit', 'sakit', '2025-08-10 14:37:06', '2025-08-10 15:14:20'),
(31, 19232566, '2025-08-10', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-10 14:37:06', '2025-08-10 14:37:06'),
(32, 19982121, '2025-08-10', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-10 14:37:06', '2025-08-10 14:37:06'),
(170, 19230018, '2025-08-16', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-16 08:46:30', '2025-08-16 08:46:30'),
(171, 19230386, '2025-08-16', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-16 08:46:30', '2025-08-16 08:46:30'),
(172, 19230761, '2025-08-16', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-16 08:46:30', '2025-08-16 08:46:30'),
(173, 19230866, '2025-08-16', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-16 08:46:30', '2025-08-16 08:46:30'),
(174, 19231641, '2025-08-16', 'hadir', 'sehat', NULL, '2025-08-16 08:46:30', '2025-08-16 18:58:56'),
(175, 19232029, '2025-08-16', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-16 08:46:30', '2025-08-16 08:46:30'),
(176, 19232045, '2025-08-16', 'hadir', 'sehat', NULL, '2025-08-16 08:46:30', '2025-08-16 17:28:21'),
(177, 19232566, '2025-08-16', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-16 08:46:30', '2025-08-16 08:46:30'),
(178, 19982121, '2025-08-16', 'hadir', 'sehat', NULL, '2025-08-16 08:46:30', '2025-08-16 18:15:58'),
(179, 21023001, '2025-08-16', 'hadir', 'sehat', NULL, '2025-08-16 08:46:30', '2025-08-16 17:59:08'),
(180, 19230018, '2025-08-17', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-17 07:42:12', '2025-08-17 07:42:12'),
(181, 19230386, '2025-08-17', 'hadir', 'sakit', 'sakit', '2025-08-17 07:42:12', '2025-08-17 09:20:23'),
(182, 19230761, '2025-08-17', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-17 07:42:12', '2025-08-17 07:42:12'),
(183, 19230866, '2025-08-17', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-17 07:42:12', '2025-08-17 07:42:12'),
(184, 19231641, '2025-08-17', 'hadir', 'sehat', NULL, '2025-08-17 07:42:12', '2025-08-17 07:42:12'),
(185, 19232029, '2025-08-17', 'hadir', 'sehat', NULL, '2025-08-17 07:42:12', '2025-08-17 08:48:13'),
(186, 19232045, '2025-08-17', 'hadir', 'sehat', NULL, '2025-08-17 07:42:12', '2025-08-17 09:22:12'),
(187, 19232566, '2025-08-17', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-17 07:42:12', '2025-08-17 07:42:12'),
(188, 19982121, '2025-08-17', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-17 07:42:12', '2025-08-17 07:42:12'),
(189, 21023001, '2025-08-17', 'hadir', 'sehat', NULL, '2025-08-17 07:42:12', '2025-08-17 08:03:08'),
(190, 19230018, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(191, 19230386, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(192, 19230761, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(193, 19230866, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(194, 19231641, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(195, 19232029, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(196, 19232045, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(197, 19232566, '2025-08-18', 'hadir', 'sehat', NULL, '2025-08-18 05:42:36', '2025-08-18 05:42:38'),
(198, 19982121, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(199, 21023001, '2025-08-18', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-08-18 05:42:36', '2025-08-18 05:42:36'),
(200, 19230018, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(201, 19230386, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(202, 19230761, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(203, 19230866, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(204, 19231641, '2025-10-29', 'hadir', 'sehat', NULL, '2025-10-29 17:56:50', '2025-10-29 17:56:52'),
(205, 19232029, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(206, 19232045, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(207, 19232566, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(208, 19982121, '2025-10-29', 'hadir', 'sehat', NULL, '2025-10-29 17:56:50', '2025-10-29 17:58:50'),
(209, 21023001, '2025-10-29', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-10-29 17:56:50', '2025-10-29 17:56:50'),
(210, 19230018, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(211, 19230386, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(212, 19230761, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(213, 19230866, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(214, 19231641, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(215, 19232029, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(216, 19232045, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(217, 19232566, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(218, 19982121, '2025-11-15', 'tidak hadir', 'belum_absen', 'Tidak Hadir', '2025-11-15 15:56:34', '2025-11-15 15:56:34'),
(219, 21023001, '2025-11-15', 'hadir', 'sehat', NULL, '2025-11-15 15:56:34', '2025-11-15 15:56:34');


INSERT INTO `karyawan` (`id_karyawan`, `nama`, `jenkel`, `alamat`, `no_hp`, `department`, `last_health_modal_shown`, `jabatan`, `status_perkawinan`, `status_pekerja`, `join`, `end`, `password`, `remember_token`, `created_at`, `updated_at`, `foto`, `face_image`, `face_descriptor`, `deleted_at`) VALUES
(19230018, 'Friska Rani Puspa', 'Perempuan', 'pasir koja', '081234567890', 'HR', NULL, 'Admin', 'Menikah', 'Kontrak', '2025-04-18', '2035-04-18', '$2y$12$suEhp83lULvO6kl1UvZHveM3pdupGzGlY5qywPLGI3/Hhm55mSatG', NULL, '2025-04-18 00:22:05', '2025-05-21 21:36:50', '19230018.png', '', NULL, NULL),
(19230386, 'Vanny Valisa', 'Perempuan', 'karawang', '080880', 'Painting', '2025-08-17 09:20:23', 'Staff', 'Lajang', 'Kontrak', '2024-08-07', '2025-12-24', '$2y$12$5iaavn2MMZGsYBJqJ19nh.VRj5TQc94kJL1JGK9aM38akd02eBvdO', NULL, '2025-04-18 08:39:05', '2025-04-18 14:31:58', '19230386.jpg', '', NULL, NULL),
(19230761, 'Dinda Setya Ningrum', 'Perempuan', 'karawang, jawa barat', '080880', 'Painting', NULL, 'Operator', 'Lajang', 'Tetap', '2025-02-05', '2025-12-30', '$2y$12$Bd66WDCcAj22TaiyURMatOvDuO0F.Gifhf.9zahm5A2yvfFech5AW', NULL, NULL, NULL, '19230761.png', '', NULL, NULL),
(19230866, 'Abdul Rohman', 'Laki-Laki', 'purwakarta', '081310022580', 'Painting', NULL, 'Admin', 'Lajang', 'Tetap', '2025-02-05', '2025-10-09', '$2y$12$/mLJZk15DpEET3r4fUW6z.agrXsjw4tNZWzJXo9Up0acmF/VIKimm', NULL, NULL, '2025-08-13 20:20:42', '19230866.jpg', '', NULL, NULL),
(19231641, 'Harel Agung Nugroho', 'Laki-Laki', 'bintang alam, teluk jambe timur', '081310022580', 'Painting', '2025-10-29 17:56:52', 'Admin', 'Menikah', 'Tetap', '2024-09-03', '2026-04-29', '$2y$12$EBKfPmwZfvUKcF/7ri.jiOWcwXow26uRis7ZeeRP5PYdvTVlExQG2', '9ePh8BFdWGWvU2kTau32sQy0FpcYs1HPlij5Vp3AEQ51Lp3T9OORfGNhTgFd', '2025-04-18 00:23:37', '2025-05-20 18:46:23', '19231641.jpg', '', NULL, NULL),
(19232029, 'Aulia Sekar', 'Perempuan', 'bandung', '080880', 'Painting', '2025-08-17 08:48:13', 'Operator', 'Lajang', 'Tetap', '2025-02-05', '2025-09-17', '$2y$12$ZzSRAZSIHV2YSzsnn0ImseaCHgUVlpshkgzxWAs3LvXkgpbBFZdnW', NULL, NULL, '2025-05-22 18:00:01', '19232029.jpg', '', NULL, NULL),
(19232045, 'Fadilah Mardotilah', 'Laki-Laki', 'cikarang', '1231', 'Painting', '2025-08-17 09:22:12', 'Operator', 'Lajang', 'Kontrak', '2024-12-10', '2025-10-20', '$2y$12$Bd66WDCcAj22TaiyURMatOvDuO0F.Gifhf.9zahm5A2yvfFech5AW', '16UmBoWBo2GWOny4bOtyOeryEsCm7HXxYIVmzZVABPQvqUJ7uvwsageNq9e8', NULL, NULL, '19232045.jpg', '', NULL, NULL),
(19232566, 'Muhammad Afan Restu Kurnia', 'Laki-Laki', 'karawang, jawa barat', '081310022580', 'Quality Control', '2025-08-18 05:42:38', 'Staff', 'Lajang', 'Tetap', '2025-04-03', '2025-11-24', '$2y$12$nDVT52nCGtF1g2ltUp/TZeNR7MLWzZ/ecxGAbSKDemtPRW6EBx4Sa', 'QNE2WGqmbxGWKg8z2ZzFiBwVSbRyRhHZPeOVdezFXY9MqaWnEWJcKQWTX46H', NULL, '2025-06-20 20:30:14', '19232566.jpg', '', NULL, NULL),
(19982121, 'Imron', 'Laki-Laki', 'bekasi', '085812345678', 'Painting', '2025-10-29 17:58:50', 'Foreman', 'Bercerai', 'Tetap', '2025-04-03', '2025-09-03', '$2y$12$Bd66WDCcAj22TaiyURMatOvDuO0F.Gifhf.9zahm5A2yvfFech5AW', 'Nhs7GH0uVQ2hFpx1cFuQtCs8Vz6W4IBqFh7nlSn9fVGZ4XrvKHF1ouYh3KSj', NULL, NULL, '19982121.png', '', NULL, NULL),
(21023001, 'Harel Agung Nugroho', 'Laki-Laki', 'klari karawang', '082131', 'Painting', '2025-11-15 15:56:34', 'Admin', 'Lajang', 'Tetap', '2025-08-14', '2025-08-14', '$2y$12$qj6/i5YCXu6t.RF7FWFbzOZPV.dyCiSl01oj7fblV4HhRIQVoGgVO', 'E7muEVvWAqYQ23sg74620gaHnDecZ8KiShIhyQHFbpNRttT6yL3JEcn94h39', NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `lokasi` (`id_lokasi`, `lokasi_kantor`, `radius`) VALUES
(1, '-6.329034417981179, 107.32347320370098', 30);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_10_24_110805_create_table_karyawan', 1),
(5, '2025_04_18_000546_create_presensi_table', 1),
(6, '2025_04_18_104009_add_shift_column_to_presensi_table', 2),
(7, '2025_08_08_184039_create_health_status_table', 3),
(8, '2025_08_10_143216_add_deleted_at_to_karyawan_table', 4),
(9, '2025_08_13_203544_update_default_password', 5),
(10, '2025_08_13_205737_add_cascade_delete_to_health_status_table', 6),
(11, '2025_08_16_174901_add_last_modal_shown_to_health_status', 7),
(12, '2025_08_16_180635_add_last_health_modal_shown_to_karyawan_table', 8),
(13, '2025_08_17_094056_add_remember_token_to_karyawan_table', 9);

INSERT INTO `presensi` (`id`, `id_karyawan`, `tgl_presensi`, `shift`, `jam_in`, `jam_out`, `foto_in`, `foto_out`, `lokasi_in`, `lokasi_out`, `created_at`, `updated_at`) VALUES
(8, 19231641, '2025-04-18', '1', '13:31:29', '13:53:45', '19231641-2025-04-18-in.png', '19231641-2025-04-18-out.png', '-6.3333561,107.325766', '-6.3333561,107.325766', '2025-04-18 13:31:29', '2025-04-18 13:53:45'),
(12, 19230018, '2025-04-18', '1', '13:59:04', NULL, '19230018-2025-04-18-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-04-18 13:59:04', '2025-04-18 13:59:04'),
(13, 19230386, '2025-04-18', '1', '14:30:29', NULL, '19230386-2025-04-18-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-04-18 14:30:29', '2025-04-18 14:30:29'),
(16, 19231641, '2025-04-20', '1', '06:01:39', '06:38:35', '19231641-2025-04-20-in.png', '19231641-2025-04-20-out.png', '-6.332416,107.3205929', '-6.332416,107.3205929', '2025-04-20 06:01:39', '2025-04-20 06:38:35'),
(17, 19232566, '2025-04-20', '1', '06:37:49', '06:38:12', '19232566-2025-04-20-in.png', '19232566-2025-04-20-out.png', '-6.332416,107.3205929', '-6.332416,107.3205929', '2025-04-20 06:37:49', '2025-04-20 06:38:13'),
(18, 19232029, '2025-04-20', '2', '16:34:39', '03:37:01', '19232029-2025-04-20-in.png', '19232029-2025-04-20-out.png', '-6.3333415,107.325027', '-6.3333415,107.325027', '2025-04-20 16:34:39', '2025-04-20 16:37:02'),
(19, 19231641, '2025-04-22', '2', '18:18:32', '20:11:23', '19231641-2025-04-22-in.png', '19231641-2025-04-22-out.png', '-6.3327829,107.325027', '-6.3327829,107.325027', '2025-04-22 18:18:32', '2025-04-22 20:11:23'),
(22, 19231641, '2025-04-27', '1', '09:23:36', '10:46:25', '19231641-2025-04-27-in.png', '19231641-2025-04-27-out.png', '-6.3333561,107.325766', '-6.3333561,107.325766', '2025-04-27 09:23:36', '2025-04-27 10:46:25'),
(23, 19230018, '2025-04-27', '1', '09:30:41', NULL, '19230018-2025-04-27-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-04-27 09:30:41', '2025-04-27 09:30:41'),
(24, 19231641, '2025-05-04', '1', '06:41:41', '06:55:18', '19231641-2025-05-04-in.png', '19231641-2025-05-04-out.png', '-6.3333561,107.325766', '-6.3333561,107.325766', '2025-05-04 06:41:41', '2025-05-04 06:55:18'),
(25, 19230866, '2025-05-04', '1', '06:44:17', '21:06:37', '19230866-2025-05-04-in.png', '19230866-2025-05-04-out.png', '-6.3333561,107.325766', '-6.3333415,107.325027', '2025-05-04 06:44:17', '2025-05-04 21:06:37'),
(26, 19232029, '2025-05-04', '1', '06:44:49', NULL, '19232029-2025-05-04-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-05-04 06:44:49', '2025-05-04 06:44:49'),
(27, 19230761, '2025-05-04', '1', '06:45:27', NULL, '19230761-2025-05-04-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-05-04 06:45:27', '2025-05-04 06:45:27'),
(28, 19232045, '2025-05-04', '1', '06:45:53', NULL, '19232045-2025-05-04-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-05-04 06:45:53', '2025-05-04 06:45:53'),
(29, 19230018, '2025-05-04', '1', '06:46:19', '12:57:36', '19230018-2025-05-04-in.png', '19230018-2025-05-04-out.png', '-6.3333561,107.325766', '-6.3333561,107.325766', '2025-05-04 06:46:19', '2025-05-04 12:57:36'),
(30, 19982121, '2025-05-04', '2', '21:07:58', '23:09:22', '19982121-2025-05-04-in.png', '19982121-2025-05-04-out.png', '-6.3333415,107.325027', '-6.3333415,107.325027', '2025-05-04 21:07:58', '2025-05-04 21:09:23'),
(31, 19231641, '2025-05-10', '1', '06:06:47', '10:48:47', '19231641-2025-05-10-in.png', '19231641-2025-05-10-out.png', '-6.3315582,107.3205929', '-6.3340544,107.347968', '2025-05-10 06:06:47', '2025-05-10 10:48:47'),
(32, 19230018, '2025-05-10', '1', '06:19:17', '08:05:33', '19230018-2025-05-10-in.png', '19230018-2025-05-10-out.png', '-6.3315582,107.3205929', '-6.3315582,107.3205929', '2025-05-10 06:19:17', '2025-05-10 08:05:33'),
(33, 19232029, '2025-05-10', '1', '06:33:05', NULL, '19232029-2025-05-10-in.png', NULL, '-6.3315582,107.3205929', NULL, '2025-05-10 06:33:05', '2025-05-10 06:33:05'),
(34, 19232566, '2025-05-11', '1', '06:20:05', NULL, '19232566-2025-05-11-in.png', NULL, '-6.3333521,107.323549', NULL, '2025-05-11 06:20:05', '2025-05-11 06:20:05'),
(36, 19231641, '2025-05-12', '1', '06:20:59', NULL, '19231641-2025-05-12-in.png', NULL, '-6.3327454,107.3227391', NULL, '2025-05-12 06:20:59', '2025-05-12 06:20:59'),
(37, 19230761, '2025-05-12', '1', '06:22:38', NULL, '19230761-2025-05-12-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-05-12 06:22:39', '2025-05-12 06:22:39'),
(38, 19982121, '2025-05-12', '1', '06:23:22', NULL, '19982121-2025-05-12-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-05-12 06:23:22', '2025-05-12 06:23:22'),
(39, 19231641, '2025-05-17', '2', '17:25:38', NULL, '19231641-2025-05-17-in.png', NULL, '-6.3333561,107.325766', NULL, '2025-05-17 17:25:38', '2025-05-17 17:25:38'),
(40, 19231641, '2025-05-18', '1', '09:35:47', '09:35:49', '19231641-2025-05-18-in.png', '19231641-2025-05-18-out.png', '-6.3333561,107.325766', '-6.3333561,107.325766', '2025-05-18 09:35:48', '2025-05-18 09:35:50'),
(41, 19231641, '2025-05-20', '2', '17:11:22', '17:11:34', '19231641-2025-05-20-in.png', '19231641-2025-05-20-out.png', '-6.3333561,107.325766', '-6.3333561,107.325766', '2025-05-20 17:11:22', '2025-05-20 17:11:34'),
(42, 19231641, '2025-05-22', '2', '17:11:47', '17:58:34', '19231641-2025-05-22-in.png', '19231641-2025-05-22-out.png', '-6.3333561,107.325766', '-6.3333561,107.325766', '2025-05-22 17:11:48', '2025-05-22 17:58:34'),
(43, 19231641, '2025-06-11', '2', '20:43:59', NULL, '19231641-2025-06-11-in.png', NULL, '-6.3327673,107.32275', NULL, '2025-06-11 20:44:00', '2025-06-11 20:44:00'),
(44, 19231641, '2025-08-09', '1', '06:20:48', NULL, '19231641-2025-08-09-in.png', NULL, '-6.3291433,107.323549', NULL, '2025-08-09 06:20:48', '2025-08-09 06:20:48');
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('BO3qmUtsBEyz1FgX8gBDYGOG5X4eDqPtPHTYmk5x', 21023001, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidEZYYXF0WGt0SjI1Um1XUmhLNE5YVHRBa0gxeGRGakt1ZVFQVmViNiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1755399780),
('MvbdukLfqY7jS2YyoeMdPCDAq7G6RM5dnYMCnPQb', 21023001, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMjhmVmIzT0t3YVlYR1Y3bm53UnFLWXRXN0IyTnFpdFNxT2V5Yk1MbyI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjEwMjMwMDE7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1755399435),
('uvEdI2ZsW0pFCTZepxPpzlPX70YnazAVBO8bpfgi', 21023001, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYWZWYTR4T040cjBnQmFDbGdGSlMyRFBTem52dEltUDBLZldUV0xoZSI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjEwMjMwMDE7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1755399302);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2025-04-18 00:22:05', '$2y$12$7lDH8ot/lSyiTZlLjJn5GeBNh0hZfParzExGx2RuVzahGIwPoeSfy', 'qaQSp4lqMr', '2025-04-18 00:22:05', '2025-04-18 00:22:05');


/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;