-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 04:34 PM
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
-- Database: `soa_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `grade_tuition`
--

CREATE TABLE `grade_tuition` (
  `id` int(11) NOT NULL,
  `grade_level` varchar(50) NOT NULL,
  `annual_tuition` decimal(10,2) NOT NULL DEFAULT 0.00,
  `monthly_tuition` decimal(10,2) NOT NULL DEFAULT 0.00,
  `school_year` varchar(9) NOT NULL DEFAULT '2025-2026',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grade_tuition`
--

INSERT INTO `grade_tuition` (`id`, `grade_level`, `annual_tuition`, `monthly_tuition`, `school_year`, `created_at`, `updated_at`) VALUES
(1, 'Grade 1', 5000.00, 416.67, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 23:14:59'),
(2, 'Grade 2', 5500.00, 458.33, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:03'),
(3, 'Grade 3', 6000.00, 500.00, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:10'),
(4, 'Grade 4', 6500.00, 541.67, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:14'),
(5, 'Grade 5', 7000.00, 583.33, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:20'),
(6, 'Grade 6', 7500.00, 625.00, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:27'),
(7, 'Grade 7', 9000.00, 750.00, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:37'),
(8, 'Grade 8', 9500.00, 791.67, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:43'),
(9, 'Grade 9', 10000.00, 833.33, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:47'),
(10, 'Grade 10', 10500.00, 875.00, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:52'),
(11, 'Grade 11', 11000.00, 916.67, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:56'),
(12, 'Grade 12', 11500.00, 958.33, '2025-2026', '2025-11-05 22:51:12', '2025-11-05 22:58:59');

-- --------------------------------------------------------

--
-- Table structure for table `guardians`
--

CREATE TABLE `guardians` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guardians`
--

INSERT INTO `guardians` (`id`, `student_id`, `name`, `relationship`, `phone`, `email`, `is_primary`, `created_at`) VALUES
(9, 11, 'TestGuard', NULL, '093821423', 'testmail@gmail.com', 1, '2025-11-05 23:02:36'),
(10, 12, 'Joshua Morales', NULL, '32314213', 'test123@gmail.com', 1, '2025-11-05 23:08:17'),
(11, 13, 'Juan Testing', NULL, '2312412315', 'jasonpogi123@gmail.com', 1, '2025-11-05 23:14:38');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `guardian_id` int(11) DEFAULT NULL,
  `method` enum('sms','email') NOT NULL,
  `message` text DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `status` enum('queued','sent','failed') DEFAULT 'queued',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `guardian_id` int(11) DEFAULT NULL,
  `guardian_name` varchar(255) DEFAULT NULL,
  `guardian_phone` varchar(50) DEFAULT NULL,
  `guardian_email` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(50) DEFAULT 'cash',
  `receipt_number` varchar(100) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `student_id`, `guardian_id`, `guardian_name`, `guardian_phone`, `guardian_email`, `amount`, `method`, `receipt_number`, `payment_date`, `created_at`) VALUES
(14, 11, 9, 'TestGuard', '093821423', 'testmail@gmail.com', 416.00, 'cash', '234123', '2025-11-05', '2025-11-05 23:05:35'),
(15, 12, 10, 'Joshua Morales', '32314213', 'test123@gmail.com', 458.00, 'cash', '123', '2025-11-05', '2025-11-05 23:08:41'),
(16, 13, 11, 'Juan Testing', '2312412315', 'jasonpogi123@gmail.com', 500.00, 'cash', '123124123', '2025-11-05', '2025-11-05 23:15:26');

-- --------------------------------------------------------

--
-- Table structure for table `soa_records`
--

CREATE TABLE `soa_records` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `period_month` int(11) NOT NULL,
  `period_year` int(11) NOT NULL,
  `previous_balance` decimal(10,2) DEFAULT 0.00,
  `tuition_charge` decimal(10,2) DEFAULT 0.00,
  `payments_made` decimal(10,2) DEFAULT 0.00,
  `current_balance` decimal(10,2) DEFAULT 0.00,
  `generated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soa_records`
--

INSERT INTO `soa_records` (`id`, `student_id`, `period_month`, `period_year`, `previous_balance`, `tuition_charge`, `payments_made`, `current_balance`, `generated_at`) VALUES
(11, 11, 11, 2025, 0.00, 0.00, 416.00, -416.00, '2025-11-05 23:05:35'),
(12, 12, 11, 2025, 0.00, 458.33, 458.00, 0.33, '2025-11-05 23:08:41'),
(13, 13, 11, 2025, 0.00, 500.00, 500.00, 0.00, '2025-11-05 23:15:26');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_number` varchar(50) DEFAULT NULL,
  `first_name` varchar(150) NOT NULL,
  `last_name` varchar(150) NOT NULL,
  `middle_name` varchar(150) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `monthly_tuition` decimal(10,2) DEFAULT 0.00,
  `status` enum('active','inactive','graduated') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_number`, `first_name`, `last_name`, `middle_name`, `grade_level`, `monthly_tuition`, `status`, `created_at`) VALUES
(11, '1001001', 'TestName', 'TestLN', NULL, 'Grade 1', 0.00, 'active', '2025-11-05 23:02:36'),
(12, '1001002', 'Testt', 'Testt', NULL, 'Grade 2', 458.33, 'active', '2025-11-05 23:08:17'),
(13, '1001003', 'Test3', 'Test3', NULL, 'Grade 3', 500.00, 'active', '2025-11-05 23:14:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `grade_tuition`
--
ALTER TABLE `grade_tuition`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grade_level` (`grade_level`),
  ADD UNIQUE KEY `unique_grade_year` (`grade_level`,`school_year`);

--
-- Indexes for table `guardians`
--
ALTER TABLE `guardians`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `guardian_id` (`guardian_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fk_payments_guardian` (`guardian_id`);

--
-- Indexes for table `soa_records`
--
ALTER TABLE `soa_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_period` (`student_id`,`period_month`,`period_year`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `grade_tuition`
--
ALTER TABLE `grade_tuition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `guardians`
--
ALTER TABLE `guardians`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `soa_records`
--
ALTER TABLE `soa_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `guardians`
--
ALTER TABLE `guardians`
  ADD CONSTRAINT `guardians_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`guardian_id`) REFERENCES `guardians` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_guardian` FOREIGN KEY (`guardian_id`) REFERENCES `guardians` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `soa_records`
--
ALTER TABLE `soa_records`
  ADD CONSTRAINT `soa_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
