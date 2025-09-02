-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2025 at 07:01 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ibm`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `password` varchar(25) NOT NULL,
  `admin_key` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `full_name`, `username`, `password`, `admin_key`) VALUES
(25, 'Marcus', 'maneth', '12', 1),
(51, 'Marcus', 'cus', 'cus', 0),
(52, 'Marcus Nethan', 'nethan', '123', 1),
(53, '123', '123', '12', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `failed_attempts` int(11) DEFAULT 0,
  `account_locked` tinyint(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `username`, `password`, `created_at`, `failed_attempts`, `account_locked`) VALUES
(183, 'Marcus Nethan Armia ', 'marcus@gmail.com', 'maneth', '$2y$10$Cy/OoFCqN3FnEQNSIcBr9.rli2WOVa12HTjxeSPDySq.d5GyIz48O', '2025-01-10 09:18:07', 0, 0),
(187, 'Maneth Cosico', 'manethcosico@gmail.com', 'maneth123', '$2y$10$SMgSUTCTrxsqSkfwSdzr9OVfXx4z4HkeuJ.6Xz5MkoogGneyyyqWK', '2025-01-11 04:17:50', 0, 0),
(188, 'marineth', 'mnet@gmail.com', 'marineth', '$2y$10$VpoDR3hAFm4vX3R4kNZfLeHZC673lpBaiiKxp0X.sPnobPTmFG/JG', '2025-01-12 03:11:43', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_visits`
--

CREATE TABLE `user_visits` (
  `visit_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `visit_time` datetime NOT NULL,
  `visit_purpose` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_visits`
--

INSERT INTO `user_visits` (`visit_id`, `username`, `visit_time`, `visit_purpose`) VALUES
(78, 'maneth', '2025-01-08 11:26:41', 'Business Meeting'),
(79, 'maneth', '2025-01-08 11:26:44', 'Conference'),
(80, 'maneth', '2025-01-10 16:36:32', 'Sample 1'),
(81, 'maneth', '2025-01-10 16:37:50', 'Sample 2'),
(83, 'maneth', '2025-01-10 17:18:11', 'Sample 2'),
(84, 'maneth', '2025-01-10 18:05:50', 'Sample 2'),
(86, 'maneth123', '2025-01-10 18:27:37', 'Sample 2'),
(87, 'maneth123', '2025-01-10 18:38:46', 'Sample 2'),
(88, 'maneth123', '2025-01-10 18:38:48', 'Inquiries'),
(89, 'marineth', '2025-01-12 11:11:48', 'sample2'),
(90, 'marineth', '2025-01-12 11:11:51', 'Inquiries');

-- --------------------------------------------------------

--
-- Table structure for table `vst_reason`
--

CREATE TABLE `vst_reason` (
  `id` int(11) NOT NULL,
  `purpose` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vst_reason`
--

INSERT INTO `vst_reason` (`id`, `purpose`) VALUES
(51, 'Chinese New Year Party'),
(54, 'Conference'),
(55, 'Interview'),
(57, 'Business Meeting'),
(58, 'Inquiries'),
(70, 'Sample 1'),
(72, 'Sample 2'),
(73, 'sample2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_visits`
--
ALTER TABLE `user_visits`
  ADD PRIMARY KEY (`visit_id`);

--
-- Indexes for table `vst_reason`
--
ALTER TABLE `vst_reason`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `user_visits`
--
ALTER TABLE `user_visits`
  MODIFY `visit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `vst_reason`
--
ALTER TABLE `vst_reason`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
