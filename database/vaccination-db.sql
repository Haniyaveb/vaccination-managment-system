-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2026 at 11:37 PM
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
-- Database: `vaccination-db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_vaccine_stock`
--

CREATE TABLE `admin_vaccine_stock` (
  `id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_vaccine_stock`
--

INSERT INTO `admin_vaccine_stock` (`id`, `vaccine_id`, `stock`, `updated_at`) VALUES
(2, 17, 90, '2026-07-09 17:11:51');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `child_id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `status` enum('pending','approved','completed','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `child_id`, `hospital_id`, `vaccine_id`, `booking_date`, `status`, `notes`, `created_at`) VALUES
(1, 19, 4, 1, '2026-07-23', 'completed', '', '2026-07-02 09:59:35'),
(2, 20, 4, 2, '2026-07-02', 'completed', '', '2026-07-02 10:10:08'),
(3, 19, 4, 2, '2026-07-03', 'completed', '', '2026-07-02 19:57:27');

-- --------------------------------------------------------

--
-- Table structure for table `children`
--

CREATE TABLE `children` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `bform` varchar(30) DEFAULT NULL,
  `birth_place` varchar(150) DEFAULT NULL,
  `birth_weight` decimal(5,2) DEFAULT NULL,
  `emergency_contact` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `children`
--

INSERT INTO `children` (`id`, `parent_id`, `name`, `dob`, `gender`, `blood_group`, `bform`, `birth_place`, `birth_weight`, `emergency_contact`, `photo`, `address`, `created_at`) VALUES
(18, 28, 'sultana', '2026-06-03', 'male', 'AB-', NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(19, 28, 'hina', '2026-06-17', 'female', 'AB-', NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(20, 28, 'huma', '2026-06-10', 'female', 'AB-', NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(21, 28, 'radhika', '2026-07-03', 'female', 'AB-', '', '', 0.00, '0300123456', '', 'clifton block 9', '2026-07-03 18:27:40');

-- --------------------------------------------------------

--
-- Table structure for table `child_vaccinations`
--

CREATE TABLE `child_vaccinations` (
  `id` int(11) NOT NULL,
  `child_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `scheduled_date` date NOT NULL,
  `status` enum('pending','completed','missed') DEFAULT 'pending',
  `actual_date` date DEFAULT NULL,
  `completed_date` date DEFAULT NULL,
  `hospital_id` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `child_vaccinations`
--

INSERT INTO `child_vaccinations` (`id`, `child_id`, `vaccine_id`, `scheduled_date`, `status`, `actual_date`, `completed_date`, `hospital_id`, `remarks`, `created_at`) VALUES
(35, 18, 1, '2026-06-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(36, 18, 2, '2026-07-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(37, 18, 3, '2026-08-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(38, 18, 4, '2026-08-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(39, 18, 5, '2027-03-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(41, 18, 7, '2026-06-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(42, 18, 8, '2026-06-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(46, 18, 12, '2026-10-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(47, 18, 13, '2026-10-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(48, 18, 14, '2026-12-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(49, 18, 15, '2026-12-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(51, 18, 17, '2027-09-03', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 13:54:16'),
(64, 19, 1, '2026-06-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(65, 19, 2, '2026-07-17', 'completed', '2026-07-06', '2026-07-06', 4, '', '2026-06-26 14:45:35'),
(66, 19, 3, '2026-08-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(67, 19, 4, '2026-08-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(68, 19, 5, '2027-03-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(69, 19, 7, '2026-06-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(70, 19, 8, '2026-06-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(73, 19, 12, '2026-10-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(74, 19, 13, '2026-10-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(75, 19, 14, '2026-12-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(76, 19, 15, '2026-12-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(78, 19, 17, '2027-09-17', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 14:45:35'),
(79, 20, 1, '2026-06-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(80, 20, 2, '2026-07-10', 'completed', '2026-07-03', '2026-07-03', 4, '', '2026-06-26 16:20:32'),
(81, 20, 3, '2026-08-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(82, 20, 4, '2026-08-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(83, 20, 5, '2027-03-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(84, 20, 7, '2026-06-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(85, 20, 8, '2026-06-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(86, 20, 12, '2026-10-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(87, 20, 13, '2026-10-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(88, 20, 14, '2026-12-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(89, 20, 15, '2026-12-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(90, 20, 17, '2027-09-10', 'pending', NULL, NULL, NULL, NULL, '2026-06-26 16:20:32'),
(91, 21, 1, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(92, 21, 2, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(93, 21, 3, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(94, 21, 4, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(95, 21, 5, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(96, 21, 7, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(97, 21, 8, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(98, 21, 12, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(99, 21, 13, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(100, 21, 14, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(101, 21, 15, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40'),
(102, 21, 17, '1970-01-01', 'pending', NULL, NULL, NULL, NULL, '2026-07-03 18:27:40');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `user_id`, `name`, `address`, `contact`, `city`) VALUES
(3, 26, 'civil', '', '', ''),
(4, 27, 'jinah', '', '', ''),
(5, 29, 'Aghakhan', '', '', ''),
(6, 31, 'south city', 'karachi', '09876543211', '');

-- --------------------------------------------------------

--
-- Table structure for table `hospital_requests`
--

CREATE TABLE `hospital_requests` (
  `id` int(11) NOT NULL,
  `hospital_name` varchar(150) NOT NULL,
  `manager_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `license_no` varchar(100) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital_requests`
--

INSERT INTO `hospital_requests` (`id`, `hospital_name`, `manager_name`, `email`, `password`, `phone`, `whatsapp`, `address`, `license_no`, `status`, `created_at`) VALUES
(1, 'Agha khan', 'salwa nadeem', 'Aghakhan@gmail.com', NULL, '02137778960', '03219999880', 'Park lane arcade block 05', 'NA3456', 'approved', '2026-07-03 14:54:18'),
(2, 'Dow hospital', 'salman', 'Dow@gmail.com', NULL, '02136666678', '03219999880', 'Park lane arcade block 05', 'NA3454', 'approved', '2026-07-04 06:22:22'),
(3, 'south city', 'azeem ali', 'southcity@gmail.com', '302cc2b54cb22fd82fae0ff961f97b83', '09876543211', '0978738238', 'karachi', '127128172819', 'approved', '2026-07-07 20:30:55'),
(4, 'shamsi ', 'nouman shah ', 'shamsi@gmail.com', '346b7128162399434638f3fed4e25116', '122345667899', '32323232323', 'karachi', '232334344545566', 'rejected', '2026-07-07 20:41:31');

-- --------------------------------------------------------

--
-- Table structure for table `hospital_vaccines`
--

CREATE TABLE `hospital_vaccines` (
  `id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital_vaccines`
--

INSERT INTO `hospital_vaccines` (`id`, `hospital_id`, `vaccine_id`, `quantity`) VALUES
(9, 3, 1, 6),
(10, 3, 17, 15),
(11, 3, 17, 15),
(12, 4, 2, 12),
(13, 6, 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `restock_requests`
--

CREATE TABLE `restock_requests` (
  `id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `requested_qty` int(11) NOT NULL,
  `approved_qty` int(11) DEFAULT 0,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restock_requests`
--

INSERT INTO `restock_requests` (`id`, `hospital_id`, `vaccine_id`, `requested_qty`, `approved_qty`, `status`, `request_date`) VALUES
(1, 6, 1, 3, 3, 'approved', '2026-07-08 19:31:36'),
(2, 4, 1, 30, 0, 'pending', '2026-07-09 20:28:15'),
(3, 4, 5, 20, 0, 'pending', '2026-07-09 20:28:22'),
(4, 3, 4, 50, 0, 'pending', '2026-07-09 20:28:50'),
(5, 3, 7, 10, 0, 'pending', '2026-07-09 20:28:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','parent','hospital') NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `cnic` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `created_at`, `status`, `cnic`, `image`) VALUES
(18, 'sajida', 'freex97gaming@gmail.com', '202cb962ac59075b964b07152d234b70', 'parent', '300199888', NULL, '2026-06-26 12:42:44', 'pending', NULL, NULL),
(21, 'Admin VAX Care', 'admin@vaxcare', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '0300-0000', NULL, '2026-06-26 15:26:34', 'pending', NULL, NULL),
(22, 'sajida ahmed', 'admin@vaxcare.pk', 'c93ccd78b2076528346216b3b2f701e6', 'admin', '0300-0000', '', '2026-06-26 15:29:59', 'approved', '', '1783288187_vaccine-img.png'),
(24, 'manzor', 'manzore@gmail.com', 'd1e6b917e2b99d7e4a94d0390b84e304', 'parent', '0987654321', NULL, '2026-06-30 07:12:58', 'pending', NULL, NULL),
(25, 'moosalane', 'moosalane@gmail.com', '2b2b6011822e9a7708bb47c71ba3ec05', 'hospital', NULL, NULL, '2026-06-30 14:45:53', 'approved', NULL, NULL),
(26, 'civil', 'civil@gmail.com', 'f6961f0a7385e96770d664e422a82ce9', 'hospital', NULL, NULL, '2026-06-30 18:59:40', 'approved', NULL, NULL),
(27, 'jinah', 'jinah@gmail.com', '6c47743eaa574759ef214671baa1397c', 'hospital', NULL, NULL, '2026-07-01 09:55:53', 'approved', NULL, NULL),
(28, 'bisma', 'bisma@gmail.com', '0c5f07a9bb1afb75a56403f6c215f942', 'parent', '0987654321', 'Park lane arcade block 05', '2026-07-02 17:36:54', 'pending', '423188888775', '1783107130_baby pic.jfif'),
(29, 'Aghakhan', 'Aghakhan@gmail.com', '1c0776712d0cefe2a02f83f29f23a7c6', 'hospital', NULL, NULL, '2026-07-03 15:15:58', 'approved', NULL, NULL),
(30, 'husain', 'husain@gmail.com', 'ba8ac8b66beefa6864ddd8cf71ec5a1a', 'parent', '0300123456', NULL, '2026-07-04 06:43:10', 'pending', NULL, NULL),
(31, 'south city', 'southcity@gmail.com', '302cc2b54cb22fd82fae0ff961f97b83', 'hospital', '09876543211', 'karachi', '2026-07-07 20:34:20', 'approved', NULL, NULL),
(32, 'rizwan khan', 'rizwankhan@gmail.com', 'e799f3693348def0de1aabe44647d539', 'parent', '123344559999', NULL, '2026-07-07 20:53:43', 'pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dose` varchar(20) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `dose_number` int(11) DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`id`, `name`, `dose`, `age`, `dose_number`, `description`, `created_at`) VALUES
(1, 'BCG', '', 0, 1, 'Dose 1', '2026-06-25 14:47:17'),
(2, 'Hepatitis B', '', 1, 1, 'Dose 1 -paidaish pe', '2026-06-25 14:53:05'),
(3, 'Penta-1', '', 2, 1, 'Dose 1 Diphtheria, tetanus, HeB, Hib', '2026-06-25 14:56:11'),
(4, 'OPV-1', '', 2, 1, 'Polio drops', '2026-06-25 14:57:40'),
(5, 'Measles', '', 9, 1, 'Dose 1 khasra ki vaccine', '2026-06-25 14:59:17'),
(7, 'OPV-0', '', 0, 1, 'At Birth', '2026-06-26 12:55:09'),
(8, 'Hep-B', '', 0, 1, 'At Birth', '2026-06-26 12:55:09'),
(12, 'Penta-2', '', 4, 1, '4 Months', '2026-06-26 12:55:09'),
(13, 'OPV-2', '', 4, 1, '4 Months', '2026-06-26 12:55:09'),
(14, 'Penta-3', '', 6, 1, '6 Months', '2026-06-26 12:55:09'),
(15, 'OPV-3', '', 6, 1, '6 Months', '2026-06-26 12:55:09'),
(17, 'Measles-2', '2', 15, 1, '15 Months', '2026-06-26 12:55:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_vaccine_stock`
--
ALTER TABLE `admin_vaccine_stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_id` (`child_id`),
  ADD KEY `hospital_id` (`hospital_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `child_vaccinations`
--
ALTER TABLE `child_vaccinations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_id` (`child_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `hospital_requests`
--
ALTER TABLE `hospital_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hospital_id` (`hospital_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `restock_requests`
--
ALTER TABLE `restock_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hospital_id` (`hospital_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_vaccine_stock`
--
ALTER TABLE `admin_vaccine_stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `child_vaccinations`
--
ALTER TABLE `child_vaccinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `hospital_requests`
--
ALTER TABLE `hospital_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `restock_requests`
--
ALTER TABLE `restock_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_vaccine_stock`
--
ALTER TABLE `admin_vaccine_stock`
  ADD CONSTRAINT `admin_vaccine_stock_ibfk_1` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `children_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `child_vaccinations`
--
ALTER TABLE `child_vaccinations`
  ADD CONSTRAINT `child_vaccinations_ibfk_1` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_vaccinations_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD CONSTRAINT `hospitals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  ADD CONSTRAINT `hospital_vaccines_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hospital_vaccines_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restock_requests`
--
ALTER TABLE `restock_requests`
  ADD CONSTRAINT `restock_requests_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `restock_requests_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
