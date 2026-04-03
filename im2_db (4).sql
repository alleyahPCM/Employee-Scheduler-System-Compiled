-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2022 at 04:36 AM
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
  `request_status` enum('Approved','Pending','Denied','') DEFAULT 'Pending',
  `reviewed_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absence_request`
--

INSERT INTO `absence_request` (`request_id`, `employee_id`, `leave_type`, `date_start`, `date_end`, `reason`, `request_status`, `reviewed_by`) VALUES
(20, 123123, 'Annual leave', '2022-12-27', '2022-12-29', 'Reasons Here...', 'Approved', 0),
(21, 123123, '1/2 Annual Leave', '2022-12-30', '2022-12-31', 'Padung New Year', 'Pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `assigned_shift`
--

CREATE TABLE `assigned_shift` (
  `assigned_shift_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assigned_shift`
--

INSERT INTO `assigned_shift` (`assigned_shift_id`, `shift_id`, `employee_id`, `assigned_by`) VALUES
(22, 6, 123123, 0),
(23, 1, 123123, 0);

-- --------------------------------------------------------

--
-- Table structure for table `edited_shift`
--

CREATE TABLE `edited_shift` (
  `edit_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `edit_day` varchar(50) NOT NULL,
  `edit_time_start` time NOT NULL,
  `edit_time_end` time NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp(),
  `edited_by` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `edited_shift`
--

INSERT INTO `edited_shift` (`edit_id`, `shift_id`, `edit_day`, `edit_time_start`, `edit_time_end`, `date_modified`, `edited_by`) VALUES
(24, 1, 'Monday,Thursday,Saturday', '15:00:00', '17:00:00', '2022-12-26 14:54:51', 0),
(26, 1, 'Monday,Thursday,Saturday', '16:00:00', '17:00:00', '2022-12-26 18:17:23', 0);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(10) NOT NULL,
  `fname` varchar(250) NOT NULL,
  `mname` varchar(250) NOT NULL,
  `lname` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `work_year` int(11) NOT NULL,
  `allowed_leaves` int(11) NOT NULL,
  `position` varchar(100) NOT NULL,
  `department` varchar(250) NOT NULL,
  `authority` enum('Admin','Employee','Disabled') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `fname`, `mname`, `lname`, `email`, `password`, `work_year`, `allowed_leaves`, `position`, `department`, `authority`) VALUES
(0, 'Admin', '', 'User', 'manager_email@email.com', '$2y$10$p3m12d558YsFkurA7TGYmejIWydUtyFkwkmTF.w3.b/CAratqvILC', 0, 0, 'Manager', 'Main Branch', 'Admin'),
(123123, 'John', 'Jose', 'Burgis', 'johnjose@email.com', '$2y$10$6.JijRSXb0GQpG6Q2n8Vmu8xXL2DL6Zod9HTnOGUakZiCatMQt0MC', 0, 2, 'Employee', 'Main Branch', 'Employee'),
(123456, 'Mario', 'El', 'Armario', 'MarioDaBeatBoxer@email.com', '$2y$10$MKW8TqvklwpY9L5NCs.CROIZKif8KLMQ4KrsnzuflQejPrYUcz0kC', 0, 0, 'Cashier', 'Main Branch', 'Employee'),
(295186, 'Pedro', 'Santo', 'Calungsod', 'peter@email.com', '$2y$10$qBCOXkSbPidmm81UFjCCXebGJINe7cQtUHBUKYVNNMB58g4zvSUji', 0, 0, 'Bagger', 'Main Branch', 'Employee');

-- --------------------------------------------------------

--
-- Table structure for table `shift`
--

CREATE TABLE `shift` (
  `shift_id` int(11) NOT NULL,
  `working_days` varchar(50) NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL,
  `created_by` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shift`
--

INSERT INTO `shift` (`shift_id`, `working_days`, `time_start`, `time_end`, `created_by`) VALUES
(1, 'Monday,Thursday,Saturday', '16:00:00', '17:00:00', 0),
(6, 'Tuesday,Wednesday,Friday', '23:30:00', '23:59:00', 0),
(7, 'Wednesday', '03:00:00', '07:45:00', 0);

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
(39, 1, 123123, '2022-12-21', '12:48:50', '12:51:27', '00:02:37', 'Late', '00:00:00', '00:51:27'),
(41, 6, 123123, '2022-12-23', '09:48:17', '09:48:36', '00:00:19', 'On Time', '14:10:24', '00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absence_request`
--
ALTER TABLE `absence_request`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `employee_ID_FK` (`employee_id`),
  ADD KEY `admin_FK_3` (`reviewed_by`);

--
-- Indexes for table `assigned_shift`
--
ALTER TABLE `assigned_shift`
  ADD PRIMARY KEY (`assigned_shift_id`),
  ADD KEY `shift_ID_FK_2` (`shift_id`),
  ADD KEY `admin_ID_FK` (`employee_id`),
  ADD KEY `admin_ID_FK_2` (`assigned_by`);

--
-- Indexes for table `edited_shift`
--
ALTER TABLE `edited_shift`
  ADD PRIMARY KEY (`edit_id`),
  ADD KEY `shift_ID_FK` (`shift_id`),
  ADD KEY `admin_FK` (`edited_by`);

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
  ADD KEY `shift_admin_fk` (`created_by`);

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
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `assigned_shift`
--
ALTER TABLE `assigned_shift`
  MODIFY `assigned_shift_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `edited_shift`
--
ALTER TABLE `edited_shift`
  MODIFY `edit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `shift`
--
ALTER TABLE `shift`
  MODIFY `shift_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `time_record`
--
ALTER TABLE `time_record`
  MODIFY `time_record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absence_request`
--
ALTER TABLE `absence_request`
  ADD CONSTRAINT `admin_FK_3` FOREIGN KEY (`reviewed_by`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `employee_ID_FK` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `assigned_shift`
--
ALTER TABLE `assigned_shift`
  ADD CONSTRAINT `admin_ID_FK_2` FOREIGN KEY (`assigned_by`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `employee_ID_FK_3` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `shift_ID_FK_2` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`shift_id`);

--
-- Constraints for table `edited_shift`
--
ALTER TABLE `edited_shift`
  ADD CONSTRAINT `admin_FK` FOREIGN KEY (`edited_by`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `shift_ID_FK` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`shift_id`);

--
-- Constraints for table `shift`
--
ALTER TABLE `shift`
  ADD CONSTRAINT `shift_admin_fk` FOREIGN KEY (`created_by`) REFERENCES `employees` (`employee_id`);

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
