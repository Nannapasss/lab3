-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 05:03 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school_from`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `st_id` int(11) NOT NULL COMMENT 'รันเลข',
  `prefix` varchar(9) NOT NULL COMMENT 'คำนำหน้า',
  `firstname` varchar(50) NOT NULL COMMENT 'ชื่อ',
  `lastname` varchar(50) NOT NULL COMMENT 'นามสกุล',
  `nickname` varchar(20) NOT NULL COMMENT 'ชื่อเล่น',
  `gender` varchar(5) NOT NULL COMMENT 'เพศ',
  `classroom` varchar(4) NOT NULL COMMENT 'ระดับชั้น',
  `study_plan` varchar(50) NOT NULL COMMENT 'แผนการเรียน',
  `phone` varchar(10) NOT NULL COMMENT 'เบอร์โทรศัพท์'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`st_id`, `prefix`, `firstname`, `lastname`, `nickname`, `gender`, `classroom`, `study_plan`, `phone`) VALUES
(1, '', 'à¸¨à¸£à¸¸à¸”à¸²', 'à¹à¸à¹‰à¸§à¹‚à¸¡à¸£à¸²', 'à¸›à¸£à¸´à¸¡', '', 'à¸¡.', 'à¸§à¸´à¸—à¸¢à¸²à¸¨à¸²à¸ªà¸•à¸£ïœŽ-à¸„à¸“à¸´à¸•à¸¨à', '0813359059'),
(2, 'à¹€à¸”à¹‡', 'à¸¨à¸£à¸¸à¸”à¸²', 'à¹à¸à¹‰à¸§à¹‚à¸¡à¸£à¸²', 'à¸›à¸£à¸´à¸¡', '', 'à¸¡.', 'à¸§à¸´à¸—à¸¢à¸²à¸¨à¸²à¸ªà¸•à¸£ïœŽ-à¸„à¸“à¸´à¸•à¸¨à', '0813359059'),
(3, 'เด็กหญิง', 'ศรุดา', 'แก้วโมรา', 'ปริม', '', 'ม.3', 'วิทยาศาสตร-คณิตศาสตร', '0813359059');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`st_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `st_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รันเลข', AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
