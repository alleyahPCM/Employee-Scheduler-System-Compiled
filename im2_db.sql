-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2022 at 03:37 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `im2_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `absence_request`
--

CREATE TABLE `absence_request` (
  `request_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `leave_type` varchar(100) NOT NULL,
  `date_start` date NOT NULL,
  `date_end` date NOT NULL,
  `reason` text NOT NULL,
  `request_status` enum('Approved','Pending','Denied','') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absence_request`
--

INSERT INTO `absence_request` (`request_id`, `employee_id`, `leave_type`, `date_start`, `date_end`, `reason`, `request_status`) VALUES
(1, 123123, 'Annual leave', '2022-12-06', '2022-12-08', 'Father-Son Bonding', 'Approved'),
(12, 123123, 'Annual leave', '2022-12-09', '2022-12-10', 'Father-Son Bonding', 'Pending'),
(14, 123456, 'Medical Leave', '2022-12-27', '2022-12-31', 'COVID', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `edited_shift`
--

CREATE TABLE `edited_shift` (
  `edit_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `edit_day` varchar(50) NOT NULL,
  `edit_time_start` time NOT NULL,
  `edit_time_end` time NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `edited_shift`
--

INSERT INTO `edited_shift` (`edit_id`, `shift_id`, `employee_id`, `edit_day`, `edit_time_start`, `edit_time_end`, `date_modified`) VALUES
(1, 6, 123123, 'Tuesday,Friday', '01:00:00', '15:00:00', '2022-12-06 16:58:07'),
(2, 7, 123456, 'Wednesday', '02:45:00', '17:45:00', '2022-12-06 18:47:29'),
(3, 7, 123456, 'Wednesday', '23:45:00', '01:45:00', '2022-12-06 18:48:13'),
(4, 7, 123456, 'Wednesday', '23:45:00', '13:45:00', '2022-12-06 19:00:53'),
(5, 7, 123456, 'Wednesday', '03:00:00', '07:45:00', '2022-12-06 19:01:45');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(10) NOT NULL,
  `fname` varchar(250) NOT NULL,
  `mname` varchar(250) DEFAULT NULL,
  `lname` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `work_year` int(11) NOT NULL,
  `allowed_leaves` int(11) NOT NULL,
  `unannounced_leaves` int(11) DEFAULT NULL,
  `position` varchar(100) NOT NULL,
  `authority` enum('Admin','Employee','Disabled') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `fname`, `mname`, `lname`, `password`, `work_year`, `allowed_leaves`, `unannounced_leaves`, `position`, `authority`) VALUES
(0, 'admin', NULL, 'admin', '$2y$10$9U7j3YcfoHaDIdhQ7rcU7.anR8GL4sFgYJm8tumBn/8a5fIkzltDq', 0, 0, NULL, 'Manager', 'Admin'),
(123123, 'John', 'Doe', 'Burgis', '$2y$10$s9jWuLJ6.Pce6jxR.ZR5ZO/24SOOYe7PC9UxBEo6mMbJf/gswOgIq', 0, 5, 1, 'Employee', 'Employee'),
(123456, 'Mario', NULL, 'El Armario', '$2y$10$MKW8TqvklwpY9L5NCs.CROIZKif8KLMQ4KrsnzuflQejPrYUcz0kC', 0, 4, 0, 'Cashier', 'Employee'),
(295186, 'Pedro', NULL, 'Calungsod', '$2y$10$qBCOXkSbPidmm81UFjCCXebGJINe7cQtUHBUKYVNNMB58g4zvSUji', 0, 5, 0, 'Bagger', 'Employee');

-- --------------------------------------------------------

--
-- Table structure for table `shift`
--

CREATE TABLE `shift` (
  `shift_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `working_days` varchar(50) NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shift`
--

INSERT INTO `shift` (`shift_id`, `employee_id`, `working_days`, `time_start`, `time_end`) VALUES
(1, 123123, 'Monday,Thursday,Saturday', '09:00:00', '12:00:00'),
(6, 123123, 'Tuesday,Friday,Wednesday', '01:00:00', '15:00:00'),
(7, 123456, 'Wednesday', '03:00:00', '07:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `time_record`
--

CREATE TABLE `time_record` (
  `time_record_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time_in` time DEFAULT NULL,
  `time_out` time DEFAULT NULL,
  `total_hours` time DEFAULT NULL,
  `shift_status` varchar(50) NOT NULL,
  `undertime` time DEFAULT NULL,
  `overtime` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_record`
--

INSERT INTO `time_record` (`time_record_id`, `shift_id`, `employee_id`, `date`, `time_in`, `time_out`, `total_hours`, `shift_status`, `undertime`, `overtime`) VALUES
(29, 7, 123456, '2022-12-07', '03:15:00', '03:15:06', '00:00:06', 'Late', '04:29:54', '00:00:00'),
(30, 6, 123123, '2022-12-07', '03:18:23', '03:18:24', '00:00:01', 'Late', '11:41:36', '00:00:00'),
(32, 6, 123123, '2022-12-23', '00:14:46', '00:14:51', '00:00:05', 'On Time', '14:45:09', '00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absence_request`
--
ALTER TABLE `absence_request`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `employee_ID_FK` (`employee_id`);

--
-- Indexes for table `edited_shift`
--
ALTER TABLE `edited_shift`
  ADD PRIMARY KEY (`edit_id`),
  ADD KEY `shift_ID_FK` (`shift_id`),
  ADD KEY `employee_ID_FK_2` (`employee_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `shift`
--
ALTER TABLE `shift`
  ADD PRIMARY KEY (`shift_id`),
  ADD KEY `employee_ID_FK_3` (`employee_id`);

--
-- Indexes for table `time_record`
--
ALTER TABLE `time_record`
  ADD PRIMARY KEY (`time_record_id`),
  ADD KEY `employee_ID_FK_4` (`employee_id`),
  ADD KEY `shift_ID_FK_1` (`shift_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absence_request`
--
ALTER TABLE `absence_request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `edited_shift`
--
ALTER TABLE `edited_shift`
  MODIFY `edit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `shift`
--
ALTER TABLE `shift`
  MODIFY `shift_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `time_record`
--
ALTER TABLE `time_record`
  MODIFY `time_record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absence_request`
--
ALTER TABLE `absence_request`
  ADD CONSTRAINT `employee_ID_FK` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `edited_shift`
--
ALTER TABLE `edited_shift`
  ADD CONSTRAINT `employee_ID_FK_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `shift_ID_FK` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`shift_id`);

--
-- Constraints for table `shift`
--
ALTER TABLE `shift`
  ADD CONSTRAINT `employee_ID_FK_3` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `time_record`
--
ALTER TABLE `time_record`
  ADD CONSTRAINT `employee_ID_FK_4` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shift_ID_FK_1` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`shift_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
