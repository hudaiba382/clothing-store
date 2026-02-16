-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2026 at 09:12 PM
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
-- Database: `products`
--

-- --------------------------------------------------------

--
-- Table structure for table `canadamen`
--

CREATE TABLE `canadamen` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `canadamen`
--

INSERT INTO `canadamen` (`id`, `title`, `description`, `price`, `country`, `image`, `created_at`) VALUES
(1, 'BURGUNDY BLENDED KAMEEZ SHALWAR | ALWA-KS-557/AM-6343B', '', 0.00, 'Canada', '/uploads/1763466732_canadamen.png', '2025-11-18 11:52:12'),
(2, 'DARK BROWN BLENDED KAMEEZ SHALWAR | ALWA-KS-558/AM-6343C', '', 0.00, 'Pakistan', '/uploads/1763466917_canadamen2.png', '2025-11-18 11:55:17'),
(3, 'DARK BLUE BLENDED KAMEEZ SHALWAR | ALWA-KS-532/AM-6298E', '', 0.00, 'Pakistan', '/uploads/1763466959_canadamen3.png', '2025-11-18 11:55:59'),
(4, 'LIGHT BROWN BLENDED KAMEEZ SHALWAR | ALWA-KS-529/AM-6289B', '', 0.00, 'Pakistan', '/uploads/1763467069_canadamen4.png', '2025-11-18 11:57:49'),
(5, 'OLIVE GREEN BLENDED KAMEEZ SHALWAR | ALWA-KS-530/AM-6289D', '', 0.00, 'Pakistan', '/uploads/1763467141_canadamen5.png', '2025-11-18 11:59:01');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(11) NOT NULL,
  `country_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `country_name`) VALUES
(2, 'Canada'),
(1, 'Pakistan');

-- --------------------------------------------------------

--
-- Table structure for table `frock`
--

CREATE TABLE `frock` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_hover` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_hover` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `description`, `price`, `country`, `image`, `image_hover`, `created_at`) VALUES
(13, 'coat', '', '20000', 'Pakistan', '/uploads/1763434205_jjsw-599_3_.webp', '/uploads/1763434205_featured30.webp', '2025-11-18 02:50:05'),
(15, 'NAVY BLUE SHERWANI', '', '50000', 'Pakistan', '/uploads/1763463686_men4.png', '', '2025-11-18 11:01:26'),
(16, 'BLACK SHERWANI', '', '60000', 'Pakistan', '/uploads/1763463714_men3.png', '', '2025-11-18 11:01:54'),
(17, 'MATT PURPLE SHERWANI', '', '80000', 'Pakistan', '/uploads/1763463742_men2.png', '', '2025-11-18 11:02:22'),
(18, 'CREAM GOLD SHERWANI', '', '20000', 'Pakistan', '/uploads/1763463769_men1.png', '', '2025-11-18 11:02:49');

-- --------------------------------------------------------

--
-- Table structure for table `sweater`
--

CREATE TABLE `sweater` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sweater`
--

INSERT INTO `sweater` (`id`, `title`, `description`, `price`, `country`, `image`, `created_at`, `updated_at`) VALUES
(1, 'RUST LYOCELL CREW NECK SWEATER | CC-SWT-0016', '', 34000.00, 'Pakistan', '/uploads/1763476310_sweater1.webp', '2025-11-18 14:31:50', '2025-11-18 14:31:50'),
(2, 'BLACK SLEEVELESS WINTER JACKET | CC-SWT-0027', '', 23000.00, 'Pakistan', '/uploads/1763476352_sweater2.webp', '2025-11-18 14:32:32', '2025-11-18 14:32:32'),
(3, 'PLUTO B - NAVY V-NECK SWEATER', '', 67000.00, 'Pakistan', '/uploads/1763476397_sweater3.webp', '2025-11-18 14:33:17', '2025-11-18 14:33:17');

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
(1, 'admin', '$2y$10$ohCJGEvRB7L5g4nGyYu.sO7jE4hmKt0GDqfTxr9pG5CpUiM06PgkO', '2025-11-14 23:44:17');

-- --------------------------------------------------------

--
-- Table structure for table `women`
--

CREATE TABLE `women` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `women`
--

INSERT INTO `women` (`id`, `title`, `description`, `price`, `country`, `image`, `created_at`) VALUES
(2, 'BLUE VELVET EMBROIDERED UNSTITCHED 3PC', '', 14000.00, 'Pakistan', '/uploads/1763462258_image.png', '2025-11-18 10:37:38'),
(3, 'MULTICOLOR KHADDAR PRINTED UNSTITCHED 3PC', '', 4400.00, 'Pakistan', '/uploads/1763462923_women2.png', '2025-11-18 10:48:43'),
(4, 'MULTICOLOR KHADDAR PRINTED UNSTITCHED 3PC', '', 4400.00, 'Pakistan', '/uploads/1763462949_women3.png', '2025-11-18 10:49:09'),
(5, 'MULTICOLOR CAMBRIC PRINTED UNSTITCHED 3PC', '', 5500.00, 'Pakistan', '/uploads/1763462978_women4.png', '2025-11-18 10:49:38'),
(6, 'MULTICOLOR KHADDAR PRINTED UNSTITCHED 3PC', '', 6600.00, 'Pakistan', '/uploads/1763463009_women5.png', '2025-11-18 10:50:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `canadamen`
--
ALTER TABLE `canadamen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `country_name` (`country_name`);

--
-- Indexes for table `frock`
--
ALTER TABLE `frock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sweater`
--
ALTER TABLE `sweater`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `women`
--
ALTER TABLE `women`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `canadamen`
--
ALTER TABLE `canadamen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `frock`
--
ALTER TABLE `frock`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sweater`
--
ALTER TABLE `sweater`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `women`
--
ALTER TABLE `women`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
