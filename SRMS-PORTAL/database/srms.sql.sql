-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Sep 27, 2025 at 06:52 PM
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
-- Database: `srms`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_create`
--

CREATE TABLE `tbl_create` (
  `id` int(11) NOT NULL,
  `classname` varchar(255) NOT NULL,
  `classnameinnumeric` varchar(255) NOT NULL,
  `section` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_create`
--

INSERT INTO `tbl_create` (`id`, `classname`, `classnameinnumeric`, `section`) VALUES
(6, 'Third', '5', 'H'),
(7, 'Second', '4', 'B'),
(8, 'Third', '2', 'E'),
(9, 'Third', '2', 'C'),
(17, 'Eighth', '8', 'D');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_front`
--

CREATE TABLE `tbl_front` (
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lock`
--

CREATE TABLE `tbl_lock` (
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_lock`
--

INSERT INTO `tbl_lock` (`username`, `password`) VALUES
('admin', 'admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_result`
--

CREATE TABLE `tbl_result` (
  `id` int(11) NOT NULL,
  `rollid` varchar(255) NOT NULL,
  `subjectname` varchar(255) NOT NULL,
  `subjectcode` varchar(255) NOT NULL,
  `totalmarks` varchar(255) NOT NULL,
  `marksobtained` varchar(255) NOT NULL,
  `grade` varchar(255) NOT NULL,
  `overallresult` varchar(255) NOT NULL,
  `anyposition` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_result`
--

INSERT INTO `tbl_result` (`id`, `rollid`, `subjectname`, `subjectcode`, `totalmarks`, `marksobtained`, `grade`, `overallresult`, `anyposition`) VALUES
(22, '1233', 'Hindi', 'HIN02', '100', '60', 'C1', 'Pass', 'None'),
(23, '1233', 'English', 'ENG03', '100', '73', 'B1', 'Pass', 'None'),
(24, '1233', 'Maths', 'MAT03', '100', '88', 'A2', 'Pass', 'None'),
(25, '1233', 'Science', 'SCI02', '100', '67', 'B2', 'Pass', 'None'),
(26, '1233', 'Computer', 'COMP09', '100', '89', 'A2', 'Pass', 'None'),
(27, '1233', 'Social Science', 'SST08', '100', '83', 'A2', 'Pass', 'None'),
(28, '1020', 'Hindi', 'HIN07', '100', '88', 'A2', 'Pass', 'None'),
(29, '1020', 'English', 'ENG07', '100', '90', 'A2', 'Pass', 'None'),
(30, '1020', 'Maths', 'MAT07', '100', '75', 'B1', 'Pass', 'None'),
(31, '1020', 'Science', 'SCI07', '100', '96', 'A1', 'Pass', 'None'),
(32, '1020', 'Physical Eductaion', 'PEE07', '90', '86', 'A1', 'Pass', 'None'),
(33, '1020', 'Sanskrit', 'SKT07', '100', '65', 'B2', 'Pass', 'None'),
(34, '2567', 'Hindi', 'HIN08', '100', '90', 'A2', 'Pass', 'None'),
(35, '2567', 'English', 'ENG08', '100', '66', 'B2', 'Pass', 'None'),
(36, '2567', 'Science', 'SCI08', '100', '78', 'B1', 'Pass', 'None'),
(37, '2567', 'Social Science', 'SST08', '100', '95', 'A1', 'Pass', 'None'),
(38, '2567', 'Sanskrit', 'SSK08', '100', '76', 'B1', 'Pass', 'None'),
(39, '2567', 'Maths', 'MAT08', '100', '90', 'A2', 'Pass', 'None'),
(40, '2567', 'Computer ', 'COMP08', '100', '77', 'B1', 'Pass', 'None'),
(70, '1100', 'Hindi', 'HIN08', '100', '44', 'C2', 'Pass', 'None'),
(71, '1100', 'English', 'ENG08', '100', '88', 'A2', 'Pass', 'None'),
(72, '1100', 'Maths', 'MAT08', '100', '52', 'C1', 'Pass', 'None'),
(73, '1100', 'Science', 'SCI08', '100', '87', 'A2', 'Pass', 'None'),
(74, '1100', 'Social Science', 'SST08', '100', '88', 'A2', 'Pass', 'None'),
(75, '1100', 'Sanskrit', 'SSK08', '100', '54', 'C1', 'Pass', 'None'),
(76, '1100', 'Computer ', 'COMP08', '100', '87', 'A2', 'Pass', 'None'),
(77, '8586', 'Hindi', 'HIN07', '100', '98', 'A1', 'Pass', 'None'),
(78, '8586', 'English', 'ENG07', '100', '87', 'A2', 'Pass', 'None'),
(79, '8586', 'Maths', 'MAT07', '100', '88', 'A2', 'Pass', 'None'),
(80, '8586', 'Science', 'SCI07', '100', '82', 'A2', 'Pass', 'None'),
(81, '8586', 'Social Science', 'SST07', '100', '76', 'B1', 'Pass', 'None'),
(82, '8586', 'Sanskrit', 'SSK07', '100', '67', 'B2', 'Pass', 'None'),
(83, '8586', 'Physical Education', 'PPT07', '90', '65', 'B1', 'Pass', 'None');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `mothername` varchar(255) NOT NULL,
  `fathername` varchar(255) NOT NULL,
  `rollid` varchar(255) NOT NULL,
  `emailid` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`id`, `fullname`, `mothername`, `fathername`, `rollid`, `emailid`, `gender`, `class`, `dob`, `regdate`) VALUES
(1, 'Sarita', '', '', '48452', '', '', 'First(C)', '', '2025-02-07 08:43:09'),
(2, 'Anuj Kumar', '', '', '10861', 'anujkumar2@gmail.com', 'male', 'Fourth(C)', '2014-01-13', '2025-01-15 08:58:25'),
(3, 'Amit Kumar', '', '', '2623', '', '', 'Sixth(B)', '', '2025-02-07 07:48:16'),
(4, 'Rahul Kumar', '', '', '990', '', 'male', 'Seventh(B)', '', '2025-01-15 08:59:42'),
(5, 'Sanjeev Singh', '', '', '122', '', 'male', 'Eighth(A)', '', '2025-01-15 09:00:21'),
(6, 'Anushka Sharma', '', '', '224', '', 'female', 'Tenth(D)', '', '2025-01-15 09:01:27'),
(7, 'Ayushi Vishkarma', '', '', '220', '', 'female', 'Second(E)', '', '2025-01-15 09:02:53'),
(8, 'Sakshi Singh', '', '', '323', '', 'female', 'Fifth(C)', '', '2025-01-15 09:03:26'),
(9, 'Nancy Boudh', '', '', '424', '', 'female', 'Fourth(E)', '', '2025-01-15 09:04:09'),
(10, 'Sanchi', '', '', '576', '', 'female', 'Sixth(D)', '', '2025-01-15 10:05:06'),
(20, 'Shrinkhal', '', '', '48456', 'shrinkhal@gmail.com', 'male', 'Tenth(F)', '2004-06-03', '2025-09-04 14:25:32'),
(26, 'Chavvi Gupta', 'Maya Gupta', 'Shubh Gupta', '1100', 'chavvigupta@gmail.com', 'female', 'Eighth(D)', '2012-05-15', '2025-09-12 12:36:55'),
(27, 'Megha Verma', 'Khushi Verma', 'Vishnu Verma', '1233', 'meghaverma22@gmail.com', '', 'Ninth(C)', '2011-01-03', '2025-09-12 12:41:14'),
(28, 'Abhinav Sharma', 'Kiran Sharma', 'Vijay Sharma', '1020', 'shrinkhal@gmail.com', 'male', 'Seventh(B)', '2012-01-17', '2025-09-27 10:17:29'),
(29, 'Riya Gupta', 'Kirti Gupta', 'Rishab Gupta', '2567', 'riyagupta@gmail.com', 'female', 'Eighth(A)', '2011-06-27', '2025-09-27 10:19:39'),
(30, 'Keshav Kumar', 'Savitri', 'Kamal', '8586', 'keshavkumar@gmail.com', 'male', 'Seventh(B)', '2012-12-27', '2025-09-27 10:20:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subject`
--

CREATE TABLE `tbl_subject` (
  `id` int(11) NOT NULL,
  `subjectname` varchar(255) NOT NULL,
  `subjectcode` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subject`
--

INSERT INTO `tbl_subject` (`id`, `subjectname`, `subjectcode`) VALUES
(11, 'Maths', 'MTH02'),
(12, 'English', 'ENG11\r\n'),
(13, 'Science', 'SC1'),
(14, 'Music', 'MS'),
(15, 'Social Studies', 'SS08'),
(16, 'Physics', 'PH03'),
(18, 'Hindi', 'HIN07'),
(22, 'Maths', 'MTH01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_create`
--
ALTER TABLE `tbl_create`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_front`
--
ALTER TABLE `tbl_front`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_result`
--
ALTER TABLE `tbl_result`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_create`
--
ALTER TABLE `tbl_create`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbl_front`
--
ALTER TABLE `tbl_front`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_result`
--
ALTER TABLE `tbl_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
