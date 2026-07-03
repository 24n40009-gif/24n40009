-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Jul 2026 pada 07.37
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
-- Database: `uaskte`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email_sha512` char(128) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `raw_id_base64url` text DEFAULT NULL,
  `public_key` text DEFAULT NULL,
  `credential_alg` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `email_sha512`, `name`, `phone`, `role`, `raw_id_base64url`, `public_key`, `credential_alg`, `created_at`, `updated_at`) VALUES
(1, '6b83b3d97465dd0f8e048a5cd3106d31fa0395422d09194ce5b3e9860960859240aee17b5cc636db3172909a3ba566fd94c3b3e67321e2ea59b6fd4b229ce549', 'Admin UAS', '6282130237505', 'admin', 'z1UmW7NSnvpka--rJBgFawcLaUgHZ-V8RJoabl3aNpI', 'MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEUh6qIEe79zhGMxZwmnWn0FISvGEHNTr4IOv85xynmUSXcoWPlaXnx0QlxONnlX3pkyPvQdzBUbj38StZaD2H5w', -7, '2026-06-26 12:35:58', '2026-06-26 16:08:03'),
(2, 'eb5326028ea8205f064ceb0a2b31319334727d4e022361df287a310227e6ffa1f44095554841baaa05d1494fde293f4382eef611808b0b14daa43162e777c254', 'Loren', '6285742662411', 'user', NULL, NULL, NULL, '2026-06-26 16:13:20', '2026-06-29 13:42:16'),
(5, 'd1a146c25f0018a73224e6e9be374bbfa19ee5baadf0ecabf6acaa78a005c467a991b4eed1940df785669b570846c0d85db67a1fa60334d30ce0f59ac60b472b', 'yongi', '6285742662411', 'user', NULL, NULL, NULL, '2026-07-03 05:28:19', '2026-07-03 05:28:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_audit_log`
--

CREATE TABLE `user_audit_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` enum('CREATE','UPDATE','DELETE') NOT NULL,
  `changed_by` int(11) NOT NULL,
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_data`)),
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `user_audit_log`
--

INSERT INTO `user_audit_log` (`id`, `user_id`, `action`, `changed_by`, `old_data`, `new_data`, `changed_at`) VALUES
(1, 2, 'CREATE', 1, NULL, '{\"id\":2,\"email_sha512\":\"eb5326028ea8205f064ceb0a2b31319334727d4e022361df287a310227e6ffa1f44095554841baaa05d1494fde293f4382eef611808b0b14daa43162e777c254\",\"name\":\"Loren\",\"phone\":\"6285800661438\",\"role\":\"user\"}', '2026-06-26 16:13:20'),
(2, NULL, 'CREATE', 1, NULL, '{\"id\":3,\"email_sha512\":\"d1a146c25f0018a73224e6e9be374bbfa19ee5baadf0ecabf6acaa78a005c467a991b4eed1940df785669b570846c0d85db67a1fa60334d30ce0f59ac60b472b\",\"name\":\"yongi\",\"phone\":\"6285742662411\",\"role\":\"user\"}', '2026-06-29 12:48:37'),
(3, NULL, 'UPDATE', 1, '{\"id\":3,\"email_sha512\":\"d1a146c25f0018a73224e6e9be374bbfa19ee5baadf0ecabf6acaa78a005c467a991b4eed1940df785669b570846c0d85db67a1fa60334d30ce0f59ac60b472b\",\"name\":\"yongi\",\"phone\":\"6285742662411\",\"role\":\"user\"}', '{\"id\":3,\"email_sha512\":\"d1a146c25f0018a73224e6e9be374bbfa19ee5baadf0ecabf6acaa78a005c467a991b4eed1940df785669b570846c0d85db67a1fa60334d30ce0f59ac60b472b\",\"name\":\"yungkai\",\"phone\":\"6285742662411\",\"role\":\"user\"}', '2026-06-29 13:16:23'),
(4, 2, 'UPDATE', 1, '{\"id\":2,\"email_sha512\":\"eb5326028ea8205f064ceb0a2b31319334727d4e022361df287a310227e6ffa1f44095554841baaa05d1494fde293f4382eef611808b0b14daa43162e777c254\",\"name\":\"Loren\",\"phone\":\"6285800661438\",\"role\":\"user\"}', '{\"id\":2,\"email_sha512\":\"eb5326028ea8205f064ceb0a2b31319334727d4e022361df287a310227e6ffa1f44095554841baaa05d1494fde293f4382eef611808b0b14daa43162e777c254\",\"name\":\"Loren\",\"phone\":\"62865742662411\",\"role\":\"user\"}', '2026-06-29 13:33:55'),
(5, 2, 'UPDATE', 1, '{\"id\":2,\"email_sha512\":\"eb5326028ea8205f064ceb0a2b31319334727d4e022361df287a310227e6ffa1f44095554841baaa05d1494fde293f4382eef611808b0b14daa43162e777c254\",\"name\":\"Loren\",\"phone\":\"62865742662411\",\"role\":\"user\"}', '{\"id\":2,\"email_sha512\":\"eb5326028ea8205f064ceb0a2b31319334727d4e022361df287a310227e6ffa1f44095554841baaa05d1494fde293f4382eef611808b0b14daa43162e777c254\",\"name\":\"Loren\",\"phone\":\"6285742662411\",\"role\":\"user\"}', '2026-06-29 13:42:16'),
(7, NULL, 'CREATE', 1, NULL, '{\"id\":4,\"email_sha512\":\"d1a146c25f0018a73224e6e9be374bbfa19ee5baadf0ecabf6acaa78a005c467a991b4eed1940df785669b570846c0d85db67a1fa60334d30ce0f59ac60b472b\",\"name\":\"yongi\",\"phone\":\"6285742662411\",\"role\":\"user\"}', '2026-07-03 05:27:48'),
(8, NULL, 'DELETE', 1, '{\"id\":4,\"email_sha512\":\"d1a146c25f0018a73224e6e9be374bbfa19ee5baadf0ecabf6acaa78a005c467a991b4eed1940df785669b570846c0d85db67a1fa60334d30ce0f59ac60b472b\",\"name\":\"yongi\",\"phone\":\"6285742662411\",\"role\":\"user\"}', NULL, '2026-07-03 05:27:53'),
(9, 5, 'CREATE', 1, NULL, '{\"id\":5,\"email_sha512\":\"d1a146c25f0018a73224e6e9be374bbfa19ee5baadf0ecabf6acaa78a005c467a991b4eed1940df785669b570846c0d85db67a1fa60334d30ce0f59ac60b472b\",\"name\":\"yongi\",\"phone\":\"6285742662411\",\"role\":\"user\"}', '2026-07-03 05:28:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_sha512` (`email_sha512`);

--
-- Indeks untuk tabel `user_audit_log`
--
ALTER TABLE `user_audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `changed_by` (`changed_by`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `user_audit_log`
--
ALTER TABLE `user_audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `user_audit_log`
--
ALTER TABLE `user_audit_log`
  ADD CONSTRAINT `user_audit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_audit_log_ibfk_2` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
