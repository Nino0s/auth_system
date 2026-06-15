-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2026 at 04:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `user_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `username_attempted` varchar(50) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `attempt_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `username_attempted`, `ip_address`, `attempt_time`) VALUES
(1, 'duwayne', '::1', '2026-06-14 00:36:57'),
(2, 'duwayne', '::1', '2026-06-14 00:52:01'),
(3, 'admin.joan', '::1', '2026-06-14 00:53:04'),
(4, 'admin.joan', '::1', '2026-06-14 00:54:26'),
(5, 'admin.joan', '::1', '2026-06-14 00:56:19'),
(6, 'duwayne', '::1', '2026-06-14 00:56:27'),
(7, 'admin.joan', '::1', '2026-06-14 00:56:34'),
(8, 'admin.joan', '::1', '2026-06-14 01:00:23'),
(9, 'admin.joan', '::1', '2026-06-14 01:03:02'),
(10, 'admin.joan', '::1', '2026-06-14 01:08:46'),
(11, 'duwayne', '::1', '2026-06-14 01:11:51'),
(12, 'duwayne', '::1', '2026-06-14 01:26:16'),
(13, 'duwayne', '::1', '2026-06-14 01:28:22'),
(14, 'admin.joan', '::1', '2026-06-14 01:28:34'),
(15, 'duwayne', '::1', '2026-06-14 01:28:58'),
(16, 'admin.joan', '::1', '2026-06-14 02:48:53'),
(17, 'duwayne', '::1', '2026-06-14 11:57:27'),
(18, 'duwayne', '::1', '2026-06-14 11:58:01'),
(19, 'duwayne', '::1', '2026-06-14 12:03:13'),
(20, 'duwayne', '::1', '2026-06-14 12:09:23'),
(21, 'duwayne', '::1', '2026-06-14 12:10:21'),
(22, 'duwayne', '::1', '2026-06-14 12:14:18'),
(23, 'duwayne', '::1', '2026-06-14 12:16:22'),
(24, 'admin.joan', '::1', '2026-06-14 12:16:25'),
(25, 'admin.joan', '::1', '2026-06-14 12:20:36'),
(26, 'admin.joan', '::1', '2026-06-14 12:22:05'),
(27, 'admin.joan', '::1', '2026-06-14 12:25:59'),
(28, 'admin.joan', '::1', '2026-06-14 12:26:02'),
(29, 'admin.joan', '::1', '2026-06-14 12:26:04'),
(30, 'admin.joan', '::1', '2026-06-14 12:26:07'),
(31, 'admin.joan', '::1', '2026-06-14 12:26:10'),
(32, 'admin.joan', '::1', '2026-06-14 12:26:12'),
(33, 'admin.joan', '::1', '2026-06-14 12:28:00'),
(34, 'admin.joan', '::1', '2026-06-14 12:28:47'),
(35, 'admin.joan', '::1', '2026-06-14 12:28:50'),
(36, 'admin.joan', '::1', '2026-06-14 12:30:24'),
(37, 'admin.joan', '::1', '2026-06-14 12:30:52'),
(38, 'admin.joan', '::1', '2026-06-14 12:31:33'),
(39, 'duwayne', '::1', '2026-06-14 13:16:05'),
(40, 'duwayne', '::1', '2026-06-14 13:16:44'),
(41, 'duwayne', '::1', '2026-06-14 13:17:11'),
(42, 'duwayne', '::1', '2026-06-14 13:17:22'),
(43, 'duwayne', '::1', '2026-06-14 13:18:54'),
(44, 'duwayne', '::1', '2026-06-14 13:25:15'),
(45, 'duwayne', '::1', '2026-06-14 13:28:08'),
(46, 'duwayne', '::1', '2026-06-14 13:28:14'),
(47, 'duwayne', '::1', '2026-06-14 13:28:37'),
(48, 'duwayne', '::1', '2026-06-14 13:34:14'),
(49, 'duwayne', '::1', '2026-06-14 13:34:22'),
(50, 'duwayne', '::1', '2026-06-14 13:40:36'),
(51, 'duwayne', '::1', '2026-06-14 13:40:43'),
(52, 'duwayne', '::1', '2026-06-14 13:40:47'),
(53, 'duwayne', '::1', '2026-06-14 13:40:56'),
(54, 'duwayne', '::1', '2026-06-14 13:41:08'),
(55, 'duwayne', '::1', '2026-06-14 13:41:51'),
(56, 'duwayne', '::1', '2026-06-14 13:41:54'),
(57, 'duwayne', '::1', '2026-06-14 13:45:18'),
(58, 'duwayne', '::1', '2026-06-14 13:54:28'),
(59, 'duwayne', '::1', '2026-06-14 13:54:35'),
(60, 'duwayne', '::1', '2026-06-14 13:57:04'),
(61, 'duwayne', '::1', '2026-06-14 13:57:17'),
(62, 'duwayne', '::1', '2026-06-14 13:57:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `totp_secret` varchar(32) DEFAULT NULL,
  `is_2fa_enabled` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`, `role`, `totp_secret`, `is_2fa_enabled`) VALUES
(3, 'duwayne', '$2y$10$A9IN3Wpdnwtw5Ua8KN2F3.U8JCKVhL0eDnhXX39pSXR2UAQnZIEau', '2026-06-14 00:23:14', 'user', NULL, 1),
(4, 'admin.joan', '$2y$10$D7iGR1Cz3mIPPFhdOovqOOtu1igupKWfTVYSnghhMAP9EcG7am6ge', '2026-06-14 00:52:52', 'admin', 'YOUR_SECRET_HERE', 1),
(5, 'shawn', '$2y$10$YnmKod3d.pq2xUUOfp9fe.9EFrCjKKQbLuOMjY16dBB8G65hG8R/e', '2026-06-14 12:33:19', 'admin', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `full_name`, `bio`) VALUES
(1, 3, '', ''),
(2, 4, '', ''),
(3, 5, '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
