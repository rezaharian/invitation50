-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.41 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for invitation_db
CREATE DATABASE IF NOT EXISTS `invitation_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `invitation_db`;

-- Dumping structure for table invitation_db.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.cache: ~4 rows (approximately)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('laravel-cache-ydfpmaztgon9tio86xt|127.0.0.1', 'i:1;', 1772849666),
	('laravel-cache-ydfpmaztgon9tio86xt|127.0.0.1:timer', 'i:1772849666;', 1772849666),
	('laravel-cache-ydfpmaztgon9tio86xts|127.0.0.1', 'i:1;', 1772849600),
	('laravel-cache-ydfpmaztgon9tio86xts|127.0.0.1:timer', 'i:1772849600;', 1772849600);

-- Dumping structure for table invitation_db.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.cache_locks: ~0 rows (approximately)

-- Dumping structure for table invitation_db.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table invitation_db.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.jobs: ~0 rows (approximately)

-- Dumping structure for table invitation_db.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.job_batches: ~0 rows (approximately)

-- Dumping structure for table invitation_db.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.migrations: ~5 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(4, '0001_01_01_000000_create_users_table', 1),
	(5, '0001_01_01_000001_create_cache_table', 1),
	(6, '0001_01_01_000002_create_jobs_table', 1),
	(7, '2026_03_07_004342_create_perusahaans_table', 2),
	(8, '2026_03_07_004414_create_perwakilans_table', 2);

-- Dumping structure for table invitation_db.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table invitation_db.perusahaans
CREATE TABLE IF NOT EXISTS `perusahaans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `kode_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hadir` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `perusahaans_token_unique` (`token`),
  KEY `perusahaans_user_id_foreign` (`user_id`),
  CONSTRAINT `perusahaans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.perusahaans: ~6 rows (approximately)
INSERT INTO `perusahaans` (`id`, `user_id`, `kode_perusahaan`, `nama_perusahaan`, `hadir`, `token`, `created_at`, `updated_at`) VALUES
	(2, 5, 'BAYD', 'PT Maju Jaya', '1', 'YdFpmaZTGoN9TIO86XTs', '2026-03-06 18:51:17', '2026-03-07 09:14:27'),
	(3, 6, 'rhs', 'reza harian', '1', '6AVKYIVyto3mkd4PrpGa', '2026-03-06 19:14:42', '2026-03-06 22:19:15'),
	(4, 10, 'SMDR', 'PT. Samudera Jaya Abadi', '0', 'JKlS5cxsJeaa7en1HDd7', '2026-03-07 09:18:33', '2026-03-07 09:18:33'),
	(5, 11, 'PRKS', 'PT. Perkasa Alam Indah', '0', 'q4eas6OZL8XEO4vlL71t', '2026-03-07 09:20:09', '2026-03-07 09:20:09'),
	(6, 12, 'KMLS', 'PT. Kumala Sari', '0', 'GkYnlxd1XPhdEEKzvAc1', '2026-03-07 09:21:46', '2026-03-07 09:21:46'),
	(7, 13, 'ADMIN', 'PT. ADMIN', '0', '7Xw4t6Jq5iiuJOetcUPn', '2026-03-07 23:04:24', '2026-03-07 23:04:24');

-- Dumping structure for table invitation_db.perwakilans
CREATE TABLE IF NOT EXISTS `perwakilans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `perusahaan_id` bigint unsigned NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bagian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hadir` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `perwakilans_perusahaan_id_foreign` (`perusahaan_id`),
  CONSTRAINT `perwakilans_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.perwakilans: ~8 rows (approximately)
INSERT INTO `perwakilans` (`id`, `perusahaan_id`, `nama`, `bagian`, `hadir`, `created_at`, `updated_at`) VALUES
	(38, 3, 'Lokkkk', 'Kolll', 0, '2026-03-06 22:19:15', '2026-03-06 22:19:15'),
	(57, 2, 'sd', 'sd', 0, '2026-03-07 09:14:27', '2026-03-07 09:14:27'),
	(58, 2, 'sdsd', 'sd', 0, '2026-03-07 09:14:27', '2026-03-07 09:14:27'),
	(59, 4, 'Danang', 'hrd', 0, '2026-03-07 09:18:33', '2026-03-07 09:18:33'),
	(60, 5, 'Triyono', 'purc', 0, '2026-03-07 09:20:09', '2026-03-07 09:20:09'),
	(61, 5, 'Bian', 'Kome', 0, '2026-03-07 09:20:09', '2026-03-07 09:20:09'),
	(62, 6, 'mala', 'teknik', 0, '2026-03-07 09:21:46', '2026-03-07 09:21:46'),
	(63, 6, 'diandava', 'Gm', 0, '2026-03-07 09:21:46', '2026-03-07 09:21:46'),
	(64, 7, 'Admin', 'Admin', 0, '2026-03-07 23:04:24', '2026-03-07 23:04:24');

-- Dumping structure for table invitation_db.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.sessions: ~5 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('0VsHGCe9OPpbFunlVSCJ0n1OkLSRstUdJbplpr01', 7, '192.168.1.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSFFPODQ1UVhsS2ZxY0FoQUIycTN5VjFRZFZ0TWZzTkI2Z01KYWxrWiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo3NDoiaHR0cDovLzE5Mi4xNjguMS4yMDo4MDAwL3VzZXIvdW5kYW5nYW4vdW5kbmFnYW5fc2F5YT9ZZEZwbWFaVEdvTjlUSU84NlhUcz0iO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozNDoiaHR0cDovLzE5Mi4xNjguMS4yMDo4MDAwL2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo3O30=', 1772898277),
	('1NSflKs8Jo5Dp9ezj78lStzXIes4CFqQpD6Gz5c9', 6, '192.168.1.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoic3Y4eklHcVBrZlpKMUQ3Q3c3eGw5MG1XMmpYT3p2d2lUNFRYZnllYyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM0OiJodHRwOi8vMTkyLjE2OC4xLjIwOjgwMDAvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7fQ==', 1772944810),
	('aIo9C9QGrPluxBe4aHoez0Ttf85iZNfpDg7obdp8', NULL, '192.168.1.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiWWJNT2RHWk5BMlJrTmNFRGRmbTVDeDlJVUlic0loVWNzOG1Bd25uViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772949961),
	('SxPkB125OslxDL8xjCkP8b9TGd6xGFqH2bJhqNZX', NULL, '192.168.1.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYWhWcXhQM3hTTE5oOXVXRDlrdTVwZ3hJcm8yMFlZaWgweFVDYmVFMiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly8xOTIuMTY4LjEuNDo4MDAwIjtzOjU6InJvdXRlIjtOO319', 1772950266),
	('t74FlzpP4CxMKgmk0XqxDmD0JoWbkgH7ZKUs2dzf', 5, '192.168.1.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQUtOTlZLTUxtNFpUTm9hdWpDUWc3MVM1b1JuOWdHc3NNTEJDbGFiMCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjc0OiJodHRwOi8vMTkyLjE2OC4xLjIwOjgwMDAvdXNlci91bmRhbmdhbi91bmRuYWdhbl9zYXlhP1lkRnBtYVpUR29OOVRJTzg2WFRzPSI7czo1OiJyb3V0ZSI7czoyNzoidXNlci51bmRhbmdhbi51bmRuYWdhbl9zYXlhIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTt9', 1772945161),
	('TAPqrkJyw1c04CBx5m4CKrCFR3DF0oQi80OI7Mfr', NULL, '192.168.1.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3ZJVzMwVzRwN2s4SmxsWFJtZHR2SzlPREJZU0JjVEU5WTZsdHBIbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xOTIuMTY4LjEuMjA6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1772898586),
	('xaKxuRVgDc0kWlZ7ALZxyDqCA8sbG476OgtBKWmR', NULL, '192.168.1.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicGw5ZWw3Z1FvZWxqZDZ0YXlLU3ZYTUdKRGc1Q2NqMUVLckFZRWtTQyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNDoiaHR0cDovLzE5Mi4xNjguMS4yMDo4MDAwL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMwOiJodHRwOi8vMTkyLjE2OC4xLjIwOjgwMDAvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772898510),
	('XXdg7hvKrsUts13aNFAbcirNBArsrmsMb5JR8dcZ', 5, '192.168.1.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYm1yYVN2dmNHcnQzeDZZaUVkeHByUFdlcElxbUZ4SVZ2VkU3M3dDUiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xOTIuMTY4LjEuMjA6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTt9', 1772901983),
	('YCb3YhRSE5fenddGlYMnMDZ220YCFOlnehroLNln', 6, '192.168.1.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieGx4bVJPSExhcms1cDZJaU1OTFJMamhhMEcyRHl0TEdyakxvdlcxZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xOTIuMTY4LjEuMjA6ODAwMC9hZG1pbi91bmRhbmdhbiI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4udW5kYW5nYW4uaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo2O30=', 1772900948);

-- Dumping structure for table invitation_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table invitation_db.users: ~7 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
	(5, 'PT BAYER AJA', 'bayd@extrupack.com', NULL, '$2y$12$2wDnOtX87QGJQ/HC8q94HOIErzO6Hoa4yQuADsJ045sSlCmwqdgwq', 'user', NULL, '2026-03-06 18:51:17', '2026-03-06 18:51:17'),
	(6, 'reza harian saputra', 'rhs@extrupack.com', NULL, '$2y$12$2wDnOtX87QGJQ/HC8q94HOIErzO6Hoa4yQuADsJ045sSlCmwqdgwq', 'admin', NULL, '2026-03-06 19:14:42', '2026-03-06 19:14:42'),
	(7, 'tes', 'tes@gmail.com', NULL, '$2y$12$Cyt3wgdCzeLyTnL8/W74Xub3.N5fyDDUGfSdssT3tiRP0Aj6aDF2y', 'user', NULL, '2026-03-07 08:44:18', '2026-03-07 08:44:18'),
	(10, 'PT. Samudera Jaya Abadi', 'smdr@extrupack.com', NULL, '$2y$12$GjSS4qRKPn4ha7eyLn75AOQ/wwW9N4qz2t9BYy1eGbK6evRH.aWAq', 'user', NULL, '2026-03-07 09:18:33', '2026-03-07 09:18:33'),
	(11, 'PT. Perkasa Alam Indah', 'prks@extrupack.com', NULL, '$2y$12$8tvC5a37U7.uiGy35zZHSezX8T5gAVWBlTuKgHi0v35srWB2u08MO', 'user', NULL, '2026-03-07 09:20:09', '2026-03-07 09:20:09'),
	(12, 'PT. Kumala Sari', 'kmls@extrupack.com', NULL, '$2y$12$h5f/JOT9h2VIhgvUGoDH9.RsRc2rOVjnU3OVvxdvclRHr1VH47mP.', 'user', NULL, '2026-03-07 09:21:46', '2026-03-07 09:21:46'),
	(13, 'PT. ADMIN', 'admin@extrupack.com', NULL, '$2y$12$rYpzZBY7oKC.y6AcP2MY0ua6ZTmzrm8mo5v2/b7LETRJ3NwoLM4GK', 'admin', NULL, '2026-03-07 23:04:24', '2026-03-07 23:04:24');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
