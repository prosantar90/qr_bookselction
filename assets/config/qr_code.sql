-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 07, 2025 at 10:44 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `qr_code`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `qr_name` varchar(255) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `vendor_name` varchar(255) DEFAULT NULL,
  `book_photo` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `qr_name`, `book_name`, `brand`, `vendor_name`, `book_photo`, `created_at`) VALUES
(1, 'Decorating_India_I-Lam_Explore', 'Decorating India I-Lam Explore', 'Airolam_i-LAM', 'AIROLAM', 'https://cpimg.tistatic.com/07160077/b/6/Advance-Emporio-Laminate-Sheet.jpg', '2025-11-06 13:42:55'),
(2, 'RoyalCrown_LamPrt_SF', 'Laminate Portflio', 'RoyalCrown', 'RoyalCrown', 'http://localhost/qr/uploads/1762508467_laminate_portfolio.jpeg', '2025-11-06 13:39:54'),
(3, 'Shapes_Forms_Airolam', 'Shapes Forms', 'Airolam', 'AIROLAM', 'http://localhost/qr/uploads/1762508160_Shapes_Forms.jpeg', '2025-11-07 06:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `book_finishes`
--

CREATE TABLE `book_finishes` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `range_label` varchar(50) NOT NULL,
  `finish_name` varchar(100) NOT NULL,
  `price` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_finishes`
--

INSERT INTO `book_finishes` (`id`, `book_id`, `range_label`, `finish_name`, `price`, `created_at`) VALUES
(1, 2, '2', 'SF', 1250, '2025-11-07 04:49:15'),
(2, 2, '4', 'SW', 2350, '2025-11-07 04:49:15'),
(4, 2, '3', 'HNG', 1820, '2025-11-07 04:53:06'),
(5, 1, '2', 'DR', NULL, '2025-11-07 05:49:59'),
(6, 1, '2', 'CT', NULL, '2025-11-07 05:49:59'),
(7, 1, '2', 'SF', 1379, '2025-11-07 05:49:59'),
(8, 1, '2', 'RNDP', 1479, '2025-11-07 05:49:59'),
(9, 1, '2', 'HWI', 1479, '2025-11-07 05:49:59'),
(10, 1, '2', 'VRS', NULL, '2025-11-07 05:49:59'),
(11, 1, '2', 'SPK', 1679, '2025-11-07 05:49:59'),
(12, 1, '2', 'HGLS', 1479, '2025-11-07 05:49:59'),
(13, 1, '2', 'SHM', 1679, '2025-11-07 05:49:59'),
(14, 1, '2', 'COC', 2179, '2025-11-07 05:49:59'),
(15, 1, '2', 'SAT', 1479, '2025-11-07 05:49:59'),
(16, 1, '2', 'MM', 1479, '2025-11-07 05:49:59'),
(17, 1, '2', 'SMC', 1579, '2025-11-07 05:49:59'),
(18, 1, '2', 'FLT', 1479, '2025-11-07 05:49:59'),
(19, 1, '2', 'SGLS', NULL, '2025-11-07 05:49:59'),
(20, 1, '2', 'DVR', 1479, '2025-11-07 05:49:59'),
(21, 1, '2', 'SS', 1479, '2025-11-07 05:49:59'),
(22, 1, '2', 'BRX', 1479, '2025-11-07 05:49:59'),
(23, 1, '2', 'VZO', 1479, '2025-11-07 05:49:59'),
(24, 1, '2', 'GK', 1479, '2025-11-07 05:49:59'),
(25, 1, '2', 'SO', 1579, '2025-11-07 05:49:59'),
(26, 1, '2', 'GRF', 1579, '2025-11-07 05:49:59'),
(27, 1, '2', 'OKW', 1479, '2025-11-07 05:49:59'),
(28, 1, '2', 'SA', 1579, '2025-11-07 05:49:59'),
(29, 1, '2', 'KW', 1579, '2025-11-07 05:49:59'),
(30, 1, '2', 'TMS', 1579, '2025-11-07 05:49:59'),
(31, 1, '2', 'CL', 1479, '2025-11-07 05:49:59'),
(32, 1, '2', 'SMW', 1579, '2025-11-07 05:49:59'),
(33, 1, '2', 'WVN', 1579, '2025-11-07 05:49:59'),
(34, 1, '2', 'BLW', 1479, '2025-11-07 05:49:59'),
(35, 1, '2', 'BRS', 1479, '2025-11-07 05:49:59'),
(36, 1, '2', 'VPL', 1479, '2025-11-07 05:49:59'),
(37, 1, '2', 'BL', 1579, '2025-11-07 05:49:59'),
(38, 3, '2', 'SMR', 1604, '2025-11-07 06:42:01'),
(39, 3, '4', 'COC', 2429, '2025-11-07 06:42:01'),
(40, 3, '2', 'SS', 1604, '2025-11-07 06:42:01'),
(41, 3, '2', 'SF', 1379, '2025-11-07 06:42:01'),
(42, 3, '2', 'MF', 1379, '2025-11-07 06:42:01'),
(43, 3, '2', 'STC', 1604, '2025-11-07 06:42:01'),
(44, 3, '2', 'PB', 1604, '2025-11-07 06:42:01'),
(45, 3, '2', 'PTL', 1529, '2025-11-07 06:42:01'),
(46, 3, '2', 'PD', 1604, '2025-11-07 06:42:01'),
(47, 3, '', 'ST', NULL, '2025-11-07 06:42:01'),
(48, 3, '2', 'STU', 1604, '2025-11-07 06:42:01'),
(49, 3, '2', 'SG', 1529, '2025-11-07 06:42:01'),
(50, 3, '2', 'CV', 1529, '2025-11-07 06:42:01'),
(51, 3, '2', 'RW', 1704, '2025-11-07 06:42:01'),
(52, 3, '2', 'VOK', 1704, '2025-11-07 06:42:01'),
(53, 3, '2', '1D', 1704, '2025-11-07 06:42:01'),
(54, 3, '2', 'FB', 1379, '2025-11-07 06:42:01'),
(55, 3, '2', 'SLG', 1604, '2025-11-07 06:42:01'),
(56, 3, '2', 'DT', 1529, '2025-11-07 06:42:01'),
(57, 3, '2', 'VPL', 1529, '2025-11-07 06:42:01'),
(58, 3, '2', 'AVT', 1529, '2025-11-07 06:42:01'),
(59, 3, '2', 'PL', 1529, '2025-11-07 06:42:01'),
(60, 3, '2', 'CDBR', 1604, '2025-11-07 06:42:01'),
(61, 3, '2', 'BLG', 1604, '2025-11-07 06:42:01'),
(62, 3, '2', 'VNR', 1604, '2025-11-07 06:42:01'),
(63, 3, '2', 'ZOK', 1604, '2025-11-07 06:42:01'),
(64, 3, '2', 'SYK', 1604, '2025-11-07 06:42:01'),
(65, 3, '2', 'EW', 1604, '2025-11-07 06:42:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', '2025-11-07 06:03:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qr_name` (`qr_name`);

--
-- Indexes for table `book_finishes`
--
ALTER TABLE `book_finishes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_finishes_ibfk_1` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `book_finishes`
--
ALTER TABLE `book_finishes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `book_finishes`
--
ALTER TABLE `book_finishes`
  ADD CONSTRAINT `book_finishes_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
