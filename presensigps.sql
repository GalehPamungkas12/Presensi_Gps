-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Agu 2025 pada 05.21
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
-- Database: `presensigps`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `departemen`
--

CREATE TABLE `departemen` (
  `kode_dept` char(3) NOT NULL,
  `nama_dept` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `departemen`
--

INSERT INTO `departemen` (`kode_dept`, `nama_dept`, `created_at`, `updated_at`) VALUES
('ACC', 'Accounting', NULL, NULL),
('ADM', 'Administration', NULL, NULL),
('BD', 'Business Dev', NULL, NULL),
('COM', 'Communication', NULL, NULL),
('CS', 'Customer Service', NULL, NULL),
('ENG', 'Engineering', NULL, NULL),
('FIN', 'Finance', NULL, NULL),
('HRD', 'HR Development', NULL, NULL),
('IT', 'Information Technology', NULL, '2025-07-29 16:01:08'),
('LEG', 'Legal', NULL, NULL),
('LOG', 'Logistics', NULL, NULL),
('MKT', 'Marketing', NULL, NULL),
('OPS', 'Operations', NULL, NULL),
('PMO', 'Project Office', NULL, NULL),
('PRC', 'Procurement', NULL, NULL),
('PRD', 'Production', NULL, NULL),
('QA', 'Quality Assurance', NULL, NULL),
('RND', 'R&D', NULL, NULL),
('SEC', 'Security', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `nik` char(5) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `jabatan` varchar(20) DEFAULT NULL,
  `kode_dept` char(3) NOT NULL,
  `no_hp` varchar(13) DEFAULT NULL,
  `foto` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(225) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`nik`, `nama_lengkap`, `jabatan`, `kode_dept`, `no_hp`, `foto`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
('12233', 'Thanos', 'staff', 'PRC', '08231313231', NULL, '$2y$12$3aAaU1uJoJRSDuQP4A4dLOfU0WJMyTDQhMMb7O72aDEHGTDGv50Oi', '', '2025-07-29 13:35:35', '2025-07-29 13:35:35'),
('12234', 'Messi', 'staff', 'OPS', '083231313', '12234.jpg', '$2y$12$s1b6y15SBaLaRajnV2NDNuq93bdKCksBL/5XBH/m4LuwmiT0NQiXe', '', '2025-07-29 13:33:39', '2025-07-29 14:59:24'),
('12344', 'Ronaldo', 'staff marketing', 'MKT', '082312141233', '12344.jpg', '$2y$12$dnpLRKjc9wMHWxiQnsrPb.WVo6PaKerwSetAvM.wvYZxd7yL61YVy', '', '2025-07-28 17:17:43', '2025-07-29 12:01:10'),
('12345', 'Galeh pamungkas', 'Head Of IT', 'IT', '082123009812', '12345.jpg', '$2y$12$OsNkDVy0nvLqmnMx8LABz.ZJnQ6Q/Bjnmb9OW2a/.XS7xw6Jv6M1W', '', NULL, '2025-07-16 06:01:16'),
('12346', 'Yudha Wicaksono', 'Project Manager', 'HRD', '082123009872', NULL, '$2y$12$s8XUaCla3ATCUa7ENzYPrOKY7I3JIv7oD.00jpONzCRtU8wKDLz82', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_05_11_073243_add_timestamps_to_karyawan_table', 2),
(5, '2025_05_11_074909_modify_password_column_in_karyawan_table', 3),
(6, '2025_05_22_022622_add_lokasi_in_out_to_presensis_table', 4),
(7, '2025_06_26_151359_add_status_to_presensis_table', 5),
(8, '2025_06_26_151901_add_status_to_presensis_table', 6),
(9, '2025_06_26_151909_add_lokasi_to_presensis_table', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan_izin`
--

CREATE TABLE `pengajuan_izin` (
  `id` int(11) NOT NULL,
  `nik` char(5) DEFAULT NULL,
  `tgl_izin` date DEFAULT NULL,
  `status` char(1) DEFAULT NULL COMMENT 'i: izin, s: sakit',
  `keterangan` varchar(255) DEFAULT NULL,
  `status_approved` char(1) DEFAULT NULL COMMENT '0: Pending, 1: Disetujui, 2: Ditolak',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajuan_izin`
--

INSERT INTO `pengajuan_izin` (`id`, `nik`, `tgl_izin`, `status`, `keterangan`, `status_approved`, `created_at`, `updated_at`, `bukti`) VALUES
(1, '12345', '2025-07-23', 'i', 'acara', '1', '2025-07-19 23:44:35', '2025-07-19 23:44:35', NULL),
(2, '12345', '2025-07-23', 'i', 'acara', '0', '2025-07-19 23:47:49', '2025-07-19 23:47:49', 'uploads/bukti/G4KnYHSL2ozez8ibXWB7wCkdGEAmGgfBI3Axrj6w.jpg'),
(3, '12345', '2025-07-24', 'i', 'acara', '0', '2025-07-19 23:47:49', '2025-07-19 23:47:49', 'uploads/bukti/G4KnYHSL2ozez8ibXWB7wCkdGEAmGgfBI3Axrj6w.jpg'),
(5, '12345', '2025-07-30', 's', 'sakit hati', '0', '2025-07-21 15:48:16', '2025-07-21 15:48:16', '1753087696_687dfed020697.jpg'),
(6, '12345', '2025-07-31', 's', 'sakit hati', '1', '2025-07-21 15:48:16', '2025-07-21 15:48:16', '1753087696_687dfed028cc9.jpg'),
(7, '12345', '2025-07-31', 'i', 'nikahan', '0', '2025-07-30 12:08:07', '2025-07-30 12:08:07', '1753852087_6889a8b76ca48.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `presensi`
--

CREATE TABLE `presensi` (
  `id` int(11) NOT NULL,
  `nik` char(5) DEFAULT NULL,
  `tgl_presensi` date DEFAULT NULL,
  `jam_in` time DEFAULT NULL,
  `jam_out` time DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `foto_in` varchar(225) DEFAULT NULL,
  `foto_out` varchar(225) DEFAULT NULL,
  `lokasi_in` text DEFAULT NULL,
  `lokasi_out` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `presensi`
--

INSERT INTO `presensi` (`id`, `nik`, `tgl_presensi`, `jam_in`, `jam_out`, `status`, `foto_in`, `foto_out`, `lokasi_in`, `lokasi_out`) VALUES
(25, '12345', '2025-06-25', '20:12:34', '20:31:49', NULL, '12345-2025-06-25-1750857154.png', '12345-2025-06-25-1750858309.png', '-6.428058,106.8073736', '-6.4280623,106.8073746'),
(26, '12345', '2025-06-26', '18:58:42', '18:58:59', NULL, '12345-2025-06-26-1750939122.png', '12345-2025-06-26-1750939139.png', '-6.428148,106.807236', '-6.428148,106.807236'),
(27, '12345', '2025-06-28', '18:05:44', '18:06:01', NULL, '12345-2025-06-28-1751108744.png', '12345-2025-06-28-1751108761.png', '-6.4280612,106.8073735', '-6.4280612,106.8073735'),
(28, '12346', '2025-06-29', '11:30:21', '11:31:00', NULL, '12346-2025-06-29-1751171421.png', '12346-2025-06-29-1751171460.png', '-6.4280576,106.8073692', '-6.4280576,106.8073692'),
(29, '12345', '2025-06-29', '11:42:31', '12:25:19', NULL, '12345-2025-06-29-1751172151.png', '12345-2025-06-29-1751174719.png', '-6.428148,106.807236', '-6.428148,106.807236'),
(30, '12345', '2025-06-30', '10:55:09', NULL, NULL, '12345-2025-06-30-1751255709.png', NULL, '-6.428148,106.807236', NULL),
(31, '12345', '2025-07-01', '12:25:18', NULL, NULL, '12345-2025-07-01-1751347518.png', NULL, '-6.428148,106.807236', NULL),
(32, '12345', '2025-07-04', '20:30:53', '20:31:01', NULL, '12345-2025-07-04-1751635853.png', '12345-2025-07-04-1751635861.png', '-6.428148,106.807236', '-6.428148,106.807236'),
(34, '12345', '2025-07-27', '18:50:45', '18:50:46', NULL, '12345-2025-07-27-1753617045.png', '12345-2025-07-27-1753617046.png', '-6.4280585,106.8073679', '-6.4280585,106.8073679'),
(35, '12345', '2025-07-28', '18:58:05', '18:58:06', NULL, '12345-2025-07-28-1753703885.png', '12345-2025-07-28-1753703886.png', '-6.428193564027304,106.80732200740141', '-6.428193564027304,106.80732200740141'),
(46, '12345', '2025-08-02', '19:35:21', '19:35:21', NULL, '12345-2025-08-02-1754138121.png', '12345-2025-08-02-1754138121.png', '-6.428175763485478,106.80729425917652', '-6.428175763485478,106.80729425917652'),
(54, '12345', '2025-08-03', '18:23:15', '18:23:15', NULL, '12345-2025-08-03-1754220195.png', '12345-2025-08-03-1754220195.png', '-6.428175763485478,106.80729425917652', '-6.428175763485478,106.80729425917652');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('CWP64ukp9CtcPzZ4jwiWvnd5sbfVWovwsUeCoz01', 12345, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidGtGQmFlckVaWGt2UXk5ODZoN3gwUjRVMXhZZzRENkY2ZEl3WlRCVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjU1OiJsb2dpbl9rYXJ5YXdhbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtzOjU6IjEyMzQ1Ijt9', 1746963504),
('qwExVVtWvwapf1buNHaB0U98SzhEmwEiDsf9fZAX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieGFjY0RXcEJPdTZlTFJxckJYbUxBVjZBSzFiUHZWNkFVdWdWVVJpVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjU1OiJsb2dpbl9rYXJ5YXdhbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtzOjU6IjEyMzQ1Ijt9', 1746950292),
('Zp6pYLWIYqZBKaRqlloMDR6GlDInOCav42Wt8U27', 12345, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMkpid3pNODFJczNDUWhyTzhsWTcxY3Q4YmJQbnNNd3NlckVRb3RTNCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjU1OiJsb2dpbl9rYXJ5YXdhbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtzOjU6IjEyMzQ1Ijt9', 1747020431);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Galeh Pamungkas', 'galehpamungkas@gmail.com', NULL, '$2y$10$ujQv1nYXMPkwQ6FmwH1ZYuEoUm/7CzMEXwBywD2zCQyE9qQCA1kFq\r\n', NULL, NULL, NULL),
(2, 'Admin PLC', 'admin@plc.test', NULL, '$2y$12$nloS9zWzjnA5DXnBLjG4Ju3jY3KMuyu4lBRb.0utrqdkxDP98poqe', NULL, '2025-07-22 09:56:33', '2025-07-22 09:56:33'),
(3, 'Admin1', 'admin@gmail.com', NULL, '$2y$12$tQ2lr79C4drfbcugBrb9.eWKvoFRh/xy7LTKHzuP50RAsGzsya6ui', NULL, '2025-07-22 09:58:56', '2025-07-22 09:58:56'),
(4, 'Admin', 'galeh@mail.com', NULL, '$2y$12$KGJU29ZdxcPW2uIT06tJYe1i1WqZgC8GlolxI/CzT1knvEtm38.hy', NULL, '2025-07-22 12:09:00', '2025-07-22 12:09:00');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `departemen`
--
ALTER TABLE `departemen`
  ADD PRIMARY KEY (`kode_dept`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`nik`);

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
-- Indeks untuk tabel `pengajuan_izin`
--
ALTER TABLE `pengajuan_izin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pengajuan_izin`
--
ALTER TABLE `pengajuan_izin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
