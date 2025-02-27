-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2025 at 02:29 PM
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
-- Database: `event`
--

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile_1` varchar(10) DEFAULT NULL,
  `mobile_2` varchar(10) DEFAULT NULL,
  `address_1` text NOT NULL,
  `address_2` text NOT NULL,
  `landmark` varchar(255) NOT NULL,
  `road` varchar(255) NOT NULL,
  `city_name` varchar(255) NOT NULL,
  `pincode` varchar(6) DEFAULT NULL,
  `state_id` bigint(10) DEFAULT NULL,
  `category_id` bigint(11) DEFAULT NULL,
  `sub_category_id` bigint(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `first_name`, `middle_name`, `last_name`, `email`, `mobile_1`, `mobile_2`, `address_1`, `address_2`, `landmark`, `road`, `city_name`, `pincode`, `state_id`, `category_id`, `sub_category_id`, `created_at`, `updated_at`) VALUES
(33, 'Sarah', 'Jane', 'Johnson', 'test@gmail.com', '7755679053', '0', '456 Connaught Place', '', 'India Gate', 'Radial Road', 'Mira Road', '110001', 31, 4, 0, '0000-00-00 00:00:00', '2025-02-22 13:52:43'),
(34, 'Robert', 'Lee', 'Brown', '0', '7878976867', '0', '789 MG Road', 'Flat 5', 'Lalbagh', 'Main Street', 'Churchgate', '560001', 29, NULL, 0, '0000-00-00 00:00:00', '2025-02-22 13:52:43'),
(52, 'Test', 'test', 'test', '0', '7895447831', '0', 'qewtrwe', '', 'India Gate', 'Radial Road', 'Wadala', '401203', 40, NULL, 0, '2025-02-22 14:20:56', '2025-02-22 14:20:56'),
(53, 'Bhavesh', 'Bharat', 'Shah', '0', '8989006575', '0', '109, 1st Floor, Parvati Smruti,', 'Station Road,', 'Near Rajesh Hotel', 'Ambe Mata Road', 'Mahim', '401101', 47, NULL, 0, '2025-02-22 14:31:00', '2025-02-22 14:31:00'),
(54, 'Vatsal', 'Pradeep', 'Mehta', '', '9331221121', '0', 'Bhayander Wast', '', 'India Gate', 'Cantonment Road', '401203', '401152', 47, 4, 0, '2025-02-22 15:02:47', '2025-02-22 15:02:47'),
(55, 'Janki', 'Devi', 'Gupta', 'janki@bmscomputers.com', '7866443312', '', 'Akshya Nagar 1st Block 1st Cross, Rammurthy nagar,\r\n', '', '', 'Cantonment Road', '560016', '56', 65, 4, 0, '2025-02-22 15:39:54', '2025-02-22 15:39:54'),
(56, 'Sagar', 'Michael', 'Smith', 'sagarmaniyar4@gamil.com', '9323456656', '', 'Akshya Nagar 1st Block 1st Cross, Rammurthy nagar, -\r\n', '', 'Lalbagh', 'Radial Road', 'Bangalore', '560016', 60, 4, 0, '2025-02-22 15:42:22', '2025-02-22 15:42:22'),
(57, 'Test', '', 'Johnson', 'bhavvgesh@bmscomputers.com', '9555345635', '', 'Test', '', 'Near Rajesh Hotel', 'Cantonment Road', 'Thane', '560001', 33, 8, 0, '2025-02-24 18:27:39', '2025-02-24 18:27:39'),
(58, 'Sarah', 'Jane', 'Shah', 'admin@test.com', '1234567234', '', 'test', '', 'Lalbagh', 'Cantonment Road', 'Thane', NULL, 67, 4, 0, '2025-02-24 18:29:06', '2025-02-24 18:29:06'),
(59, 'Test', '', 'Smith', 'sagarmaniyar4@gamil.com', '0123456715', '', 'Test', '', 'Sai Mandir', 'Main Street', 'Bangalore', '560001', 30, 8, 2, '2025-02-24 18:40:01', '2025-02-24 18:40:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
