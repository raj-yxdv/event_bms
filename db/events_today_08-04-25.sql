-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 08, 2025 at 01:54 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `events`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
CREATE TABLE IF NOT EXISTS `events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_name` varchar(255) NOT NULL,
  `event_place` varchar(255) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` enum('YES','NO') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'NO',
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `family_members`
--

DROP TABLE IF EXISTS `family_members`;
CREATE TABLE IF NOT EXISTS `family_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `member_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'permanent',
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=102 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `family_members`
--

INSERT INTO `family_members` (`id`, `event_id`, `member_id`, `name`, `mobile_no`, `status`, `is_deleted`, `created_at`, `updated_at`) VALUES
(2, NULL, 1, 'Sagar Maniyar', '9821345364', 'permanent', 'N', '2025-03-10 11:47:57', '2025-04-04 12:03:44'),
(3, NULL, 1, 'Daksha Maniyar', '5478465465', 'permanent', 'N', '2025-03-10 11:47:57', '2025-03-10 11:47:57'),
(8, NULL, 11, 'Test', '2324234234', 'permanent', 'N', '2025-03-15 09:59:12', '2025-03-15 09:59:12'),
(9, NULL, 1, 'Vatsal', '1478451217', 'permanent', 'N', '2025-04-04 05:52:56', '2025-04-04 05:52:56'),
(10, NULL, 1, 'Ragini', '3434343434', 'permanent', 'N', '2025-04-04 05:52:56', '2025-04-04 05:52:56'),
(11, NULL, 1, 'Vatsal', '2324234234', 'permanent', 'N', '2025-04-04 07:41:10', '2025-04-04 07:41:10'),
(12, NULL, 1, 'Test', '2324234234', 'permanent', 'N', '2025-04-04 08:45:26', '2025-04-04 08:45:26'),
(13, '4', 2, 'Test 2', '1478451217', 'temporary', 'N', '2025-04-04 08:47:42', '2025-04-04 12:04:07'),
(14, '4', 2, 'Sagar', '124897780', 'temporary', 'N', '2025-04-04 09:31:09', '2025-04-04 09:31:09'),
(15, '4', 2, 'Checked', '87878787878', 'temporary', 'N', '2025-04-04 09:32:23', '2025-04-04 2:59:43'),
(16, '4', 2, 'Fimal Check', '8787878788', 'temporary', 'N', '2025-04-04 12:08:27', '2025-04-04 12:08:27'),
(17, NULL, 2, 'checked', '1245784578', 'temporary', 'N', '2025-04-04 12:10:01', '2025-04-04 12:10:01'),
(18, NULL, 2, 'Vatsal', '2324234234', 'temporary', 'N', '2025-04-04 12:12:48', '2025-04-04 12:12:48'),
(19, '5', 2, 'Ragini Gupdta Checked', '1478451217', 'temporary', 'N', '2025-04-04 12:14:13', '2025-04-04 12:14:13'),
(20, NULL, 2, 'Sagar Maniyar Checked', '8787878788', 'permanent', 'N', '2025-04-04 12:15:40', '2025-04-04 12:15:40'),
(21, '4', 1, 'Vatsal', '2324234234', 'temporary', 'N', '2025-04-04 13:02:13', '2025-04-04 13:02:13'),
(22, '4', 2, 'Vatsal', '1234567890', 'temporary', 'N', '2025-04-04 13:09:08', '2025-04-04 13:09:08'),
(23, '4', 2, 'Test 2', '87878787878', 'temporary', 'N', '2025-04-04 13:14:53', '2025-04-04 13:14:53'),
(24, '4', 2, 'Test 2', '1478451217', 'temporary', 'N', '2025-04-04 13:27:07', '2025-04-04 13:27:07'),
(25, '4', 2, 'viman', '8787878788', 'temporary', 'N', '2025-04-04 13:28:35', '2025-04-04 13:28:35'),
(26, '4', 2, 'gadha', '87878787878', 'temporary', 'N', '2025-04-04 13:30:19', '2025-04-04 13:30:19'),
(27, '4', 2, 'dsada', '8787878788', 'temporary', 'N', '2025-04-04 13:31:06', '2025-04-04 13:31:06'),
(28, '4', 2, 'dasfdsfgfsgregefr', '1245784578', 'temporary', 'N', '2025-04-04 13:31:44', '2025-04-04 13:31:44'),
(29, '4', 2, 'Test fwe few r32 ', '8787878788', 'temporary', 'N', '2025-04-04 13:41:19', '2025-04-04 13:41:19'),
(30, '5', 2, 'Vatsal', '87878787878', 'temporary', 'N', '2025-04-04 13:51:06', '2025-04-04 13:51:06'),
(31, '5', 2, 'ambani', '7887878787', 'temporary', 'N', '2025-04-04 13:53:54', '2025-04-04 13:53:54'),
(32, '5', 2, 'Vihan', '1478451217', 'temporary', 'N', '2025-04-04 13:56:25', '2025-04-04 13:56:25'),
(33, '5', 2, 'vihan2', '1478451217', 'temporary', 'N', '2025-04-04 13:58:05', '2025-04-04 13:58:05'),
(34, '5', 2, 'vihan2', '1478451217', 'temporary', 'N', '2025-04-04 14:00:30', '2025-04-04 14:00:30'),
(35, '5', 2, 'vihan2', '1478451217', 'temporary', 'N', '2025-04-04 14:07:43', '2025-04-04 14:07:43'),
(36, '5', 2, ' Vatsal Not Checked', '2324234234', 'temporary', 'N', '2025-04-05 2:07:46', '2025-04-05 2:07:46'),
(37, '4', 2, 'Vatsal not checked 2', '2324234234', 'temporary', 'N', '2025-04-05 2:35:47', '2025-04-05 2:35:47'),
(38, '4', 2, 'Sagar not checkrd', '2324234234', 'temporary', 'N', '2025-04-05 2:39:16', '2025-04-05 11:39:16'),
(39, '4', 2, 'Test', '4214244253', 'temporary', 'N', '2025-04-07 10:49:00', '2025-04-07 10:49:00'),
(40, NULL, 3, 'Lalu', '8777878458', 'permanent', 'N', '2025-04-08 07:23:49', '2025-04-08 07:23:49'),
(41, NULL, 3, 'Pappu', '7878787878', 'permanent', 'N', '2025-04-08 07:23:49', '2025-04-08 07:23:49'),
(42, NULL, 3, 'Bablu', '8787878787', 'permanent', 'N', '2025-04-08 07:23:49', '2025-04-08 07:23:49'),
(43, NULL, 3, 'Liam Smith', '9876543201', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(44, NULL, 3, 'Emma Smith', '9876543202', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(45, NULL, 3, 'Olivia Smith', '9876543203', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(46, NULL, 3, 'Ava Smith', '9876543204', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(47, NULL, 4, 'Noah Johnson', '8765432101', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(48, NULL, 4, 'Liam Johnson', '8765432102', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(49, NULL, 4, 'Mason Johnson', '8765432103', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(50, NULL, 4, 'James Johnson', '8765432104', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(51, NULL, 4, 'Isabella Brown', '7654321091', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(52, NULL, 4, 'Sophia Brown', '7654321092', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(53, NULL, 4, 'Mia Brown', '7654321093', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(54, NULL, 4, 'Charlotte Brown', '7654321094', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(55, NULL, 5, 'Benjamin Davis', '6543210981', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(56, NULL, 5, 'Ethan Davis', '6543210982', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(57, NULL, 5, 'Alexander Davis', '6543210983', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(58, NULL, 5, 'Jackson Davis', '6543210984', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(59, NULL, 5, 'Amelia Miller', '5432109871', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(60, NULL, 5, 'Harper Miller', '5432109872', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(61, NULL, 5, 'Ella Miller', '5432109873', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(62, NULL, 6, 'Grace Miller', '5432109874', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(63, NULL, 6, 'Sebastian Wilson', '4321098761', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(64, NULL, 6, 'William Wilson', '4321098762', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(65, NULL, 6, 'Elijah Wilson', '4321098763', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(66, NULL, 6, 'Lucas Wilson', '4321098764', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(67, NULL, 7, 'Zoe Martinez', '3210987651', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(68, NULL, 7, 'Chloe Martinez', '3210987652', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(69, NULL, 7, 'Bella Martinez', '3210987653', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(70, NULL, 7, 'Lily Martinez', '3210987654', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(71, NULL, 7, 'Michael Anderson', '2109876541', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(72, NULL, 7, 'Daniel Anderson', '2109876542', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(73, NULL, 8, 'Matthew Anderson', '2109876543', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(74, NULL, 8, 'Joseph Anderson', '2109876544', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(75, NULL, 8, 'Grace Thomas', '1098765431', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(76, NULL, 8, 'Anna Thomas', '1098765432', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(77, NULL, 13, 'Emily Thomas', '1098765433', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(78, NULL, 13, 'Madeline Thomas', '1098765434', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(79, NULL, 9, 'Samuel Jackson', '9087654321', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(80, NULL, 9, 'Lucas Jackson', '9087654322', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(81, NULL, 9, 'David Jackson', '9087654323', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(82, NULL, 9, 'Jacob Jackson', '9087654324', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(83, NULL, 9, 'Jack Lee', '8076543211', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(84, NULL, 13, 'Matthew Lee', '8076543212', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(85, NULL, 9, 'Owen Lee', '8076543213', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(86, NULL, 9, 'Nathan Lee', '8076543214', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(87, NULL, 10, 'David Lee', '8076543215', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(88, NULL, 10, 'Lucas Lee', '8076543216', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(89, NULL, 10, 'Samuel Lee', '8076543217', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(90, NULL, 10, 'Oliver Lee', '8076543218', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(91, NULL, 10, 'Henry Lee', '8076543219', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(92, NULL, 10, 'James Lee', '8076543220', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(93, NULL, 10, 'Ethan Lee', '8076543221', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(94, NULL, 10, 'George Lee', '8076543222', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(95, NULL, 10, 'Christopher Lee', '8076543223', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(96, NULL, 11, 'Leo Lee', '8076543224', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(97, NULL, 11, 'Joseph Lee', '8076543225', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(98, NULL, 11, 'Michael Lee', '8076543226', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(99, NULL, 12, 'Daniel Lee', '8076543227', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(100, NULL, 12, 'Matthew Lee', '8076543228', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(101, NULL, 12, 'William Lee', '8076543229', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21');

-- --------------------------------------------------------

--
-- Table structure for table `gifts`
--

DROP TABLE IF EXISTS `gifts`;
CREATE TABLE IF NOT EXISTS `gifts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_id` varchar(255) DEFAULT NULL,
  `gift_name` varchar(255) DEFAULT NULL,
  `is_deleted` varchar(1) NOT NULL DEFAULT 'N',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guest_management`
--

DROP TABLE IF EXISTS `guest_management`;
CREATE TABLE IF NOT EXISTS `guest_management` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_id` int NOT NULL,
  `member_id` int NOT NULL,
  `family_member_id` varchar(255) DEFAULT NULL,
  `arrival_notes` text,
  `arrival_transport_mode` varchar(50) DEFAULT NULL,
  `arrival_flight_no` varchar(50) DEFAULT NULL,
  `arrival_flight_name` varchar(100) DEFAULT NULL,
  `arrival_airport` varchar(100) DEFAULT NULL,
  `arrival_terminal` varchar(255) DEFAULT NULL,
  `arrival_air_date` date DEFAULT NULL,
  `arrival_air_toa` time DEFAULT NULL,
  `arrival_train_no` varchar(50) DEFAULT NULL,
  `arrival_train_name` varchar(100) DEFAULT NULL,
  `arrival_station` varchar(100) DEFAULT NULL,
  `arrival_train_date` date DEFAULT NULL,
  `arrival_train_toa` time DEFAULT NULL,
  `arrival_road_type` varchar(50) DEFAULT NULL,
  `arrival_bus_no` varchar(50) DEFAULT NULL,
  `arrival_bus_name` varchar(100) DEFAULT NULL,
  `arrival_bus_stop` varchar(100) DEFAULT NULL,
  `arrival_bus_date` date DEFAULT NULL,
  `arrival_bus_toa` time DEFAULT NULL,
  `arrival_date` date DEFAULT NULL,
  `arrival_toa` datetime DEFAULT NULL,
  `departure_notes` text,
  `departure_transport_mode` varchar(50) DEFAULT NULL,
  `departure_flight_no` varchar(50) DEFAULT NULL,
  `departure_flight_name` varchar(100) DEFAULT NULL,
  `departure_airport` varchar(100) DEFAULT NULL,
  `departure_terminal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `departure_air_date` date DEFAULT NULL,
  `departure_air_tod` time DEFAULT NULL,
  `departure_train_no` varchar(50) DEFAULT NULL,
  `departure_train_name` varchar(100) DEFAULT NULL,
  `departure_station` varchar(100) DEFAULT NULL,
  `departure_train_date` date DEFAULT NULL,
  `departure_train_tod` time DEFAULT NULL,
  `departure_road_type` varchar(50) DEFAULT NULL,
  `departure_bus_no` varchar(50) DEFAULT NULL,
  `departure_bus_name` varchar(100) DEFAULT NULL,
  `departure_bus_stop` varchar(100) DEFAULT NULL,
  `departure_bus_date` date DEFAULT NULL,
  `departure_bus_tod` time DEFAULT NULL,
  `departure_date` date DEFAULT NULL,
  `departure_tod` time DEFAULT NULL,
  `place_type_id` varchar(255) DEFAULT NULL,
  `place_room_no` varchar(255) DEFAULT NULL,
  `place_address` varchar(255) DEFAULT NULL,
  `check_in_date` varchar(50) DEFAULT NULL,
  `check_out_date` varchar(50) DEFAULT NULL,
  `tiffin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `gift_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `stay_count` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invited_members`
--

DROP TABLE IF EXISTS `invited_members`;
CREATE TABLE IF NOT EXISTS `invited_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_id` varchar(255) NOT NULL,
  `member_id` varchar(255) NOT NULL,
  `family_member_id` varchar(255) DEFAULT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
CREATE TABLE IF NOT EXISTS `members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact_1` varchar(20) DEFAULT NULL,
  `contact_2` varchar(20) DEFAULT NULL,
  `mobile_1` varchar(20) DEFAULT NULL,
  `mobile_2` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address_1` varchar(255) DEFAULT NULL,
  `address_2` varchar(255) DEFAULT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `road` varchar(255) DEFAULT NULL,
  `station` varchar(255) DEFAULT NULL,
  `city_name` varchar(100) DEFAULT NULL,
  `state_id` int NOT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int DEFAULT NULL,
  `family_count` int DEFAULT '0',
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `first_name`, `middle_name`, `last_name`, `contact_1`, `contact_2`, `mobile_1`, `mobile_2`, `email`, `address_1`, `address_2`, `landmark`, `road`, `station`, `city_name`, `state_id`, `pincode`, `category_id`, `sub_category_id`, `family_count`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Sanjay', '', 'Maniyar', 'Sagar Maniyar', '', '9284549935', '', '', 'B6 002 chandresh corner sai nagar', 'opp police station nallasopara wesr', 'Sai Mandir', 'Station Road', 'Nallasopara', 'Palghar', 14, '401203', 1, 1, 1, 'N', '2025-03-10 11:46:52', '2025-04-04 07:41:10'),
(2, 'Test', '', 'Test', 'Sagar', NULL, '8798798712', NULL, '', 'Test', '', 'Test', 'Test', 'Test', 'test', 3, '102102', 1, 1, 1, 'N', '2025-03-12 09:06:40', '2025-04-08 13:43:54'),
(3, 'Vatsal ', '', 'Mehta', 'Vatsal', NULL, '8787874545', NULL, '', 'Jain Mandir Bhayander West', '', '', '60 feet road', 'Bhayander', 'Mumbai', 14, '401101', 1, 1, 3, 'N', '2025-04-08 07:23:49', '2025-04-08 13:43:57'),
(4, 'John', 'Doe', 'Smith', '1234567890', '0987654321', '9876543210', '1234567890', 'john.smith@email.com', '123 Elm Street', 'Apt 4B', 'Near Park', 'Baker Road', 'Central Station', 'New York', 1, '10001', 2, 5, 4, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:00'),
(5, 'Jane', 'Marie', 'Johnson', '2345678901', '8765432109', '2345678901', '8765432109', 'jane.johnson@email.com', '456 Oak Avenue', 'Suite 10A', 'Next to Library', 'Broadway Road', 'West Station', 'Los Angeles', 2, '90001', 3, 6, 3, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:05'),
(6, 'Paul', 'A.', 'Brown', '3456789012', '7654321098', '3456789012', '7654321098', 'paul.brown@email.com', '789 Pine Boulevard', 'Unit 22', 'Behind Mall', 'Sunset Road', 'North Station', 'Chicago', 3, '60601', 4, 7, 5, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:09'),
(7, 'Emily', 'Grace', 'Williams', '4567890123', '6543210987', '4567890123', '6543210987', 'emily.williams@email.com', '321 Maple Lane', 'Floor 2', 'Near Bridge', 'Oak Road', 'South Station', 'Houston', 1, '77001', 2, 4, 2, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:11'),
(8, 'Michael', 'David', 'Jones', '5678901234', '5432109876', '5678901234', '5432109876', 'michael.jones@email.com', '654 Cedar Circle', 'House 5', 'Opposite Market', 'King Road', 'East Station', 'Phoenix', 2, '85001', 3, 6, 4, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:15'),
(9, 'Sarah', 'Elizabeth', 'Taylor', '6789012345', '4321098765', '6789012345', '4321098765', 'sarah.taylor@email.com', '987 Birch Road', 'Apartment 12C', 'Near School', 'River Road', 'Park Station', 'San Francisco', 1, '94101', 2, 5, 3, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:19'),
(10, 'James', 'Henry', 'Anderson', '7890123456', '3210987654', '7890123456', '3210987654', 'james.anderson@email.com', '234 Walnut Drive', 'Suite 15B', 'Next to Hospital', 'Sunset Boulevard', 'East Station', 'Dallas', 3, '75201', 4, 7, 5, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:23'),
(11, 'Olivia', 'Mae', 'Thomas', '8901234567', '2109876543', '8901234567', '2109876543', 'olivia.thomas@email.com', '543 Redwood Street', 'Unit 5A', 'Near Post Office', 'Hill Road', 'West Station', 'San Diego', 2, '92101', 3, 6, 2, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:25'),
(12, 'Daniel', 'George', 'Martinez', '9012345678', '1098765432', '9012345678', '1098765432', 'daniel.martinez@email.com', '876 Pinecrest Avenue', 'Apartment 3F', 'Near Cinema', 'Park Avenue', 'Central Station', 'Miami', 1, '33101', 2, 4, 4, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:27'),
(13, 'Sophia', 'Isabella', 'Garcia', '0123456789', '0987654321', '0123456789', '0987654321', 'sophia.garcia@email.com', '432 Maple Ridge', 'Flat 8', 'Behind Police Station', 'Park Road', 'North Station', 'Seattle', 2, '98101', 3, 5, 3, 'N', '2025-04-08 07:29:08', '2025-04-08 13:44:30');

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

DROP TABLE IF EXISTS `places`;
CREATE TABLE IF NOT EXISTS `places` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_id` varchar(255) NOT NULL,
  `place_name` varchar(255) NOT NULL,
  `place_type_id` bigint NOT NULL,
  `place_contact` varchar(12) NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `place_types`
--

DROP TABLE IF EXISTS `place_types`;
CREATE TABLE IF NOT EXISTS `place_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `place_type` varchar(100) NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `place_types`
--

INSERT INTO `place_types` (`id`, `place_type`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Hotel', 'N', '2025-03-10 05:57:19', '2025-03-10 05:57:34'),
(2, 'Dharamshala', 'N', '2025-03-10 05:57:19', '2025-03-10 05:57:41'),
(3, 'Cottage', 'N', '2025-03-10 05:57:19', '2025-03-10 05:57:45'),
(4, 'Villa', 'N', '2025-03-10 05:57:19', '2025-03-10 05:57:48'),
(5, 'Farmhouse', 'N', '2025-03-10 05:57:19', '2025-03-10 05:57:50');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

DROP TABLE IF EXISTS `states`;
CREATE TABLE IF NOT EXISTS `states` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `capital` varchar(50) NOT NULL,
  `established_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `name`, `capital`, `established_date`) VALUES
(1, 'Andhra Pradesh', 'Amaravati', '1956-11-01'),
(2, 'Arunachal Pradesh', 'Itanagar', '1987-02-20'),
(3, 'Assam', 'Dispur', '1950-01-26'),
(4, 'Bihar', 'Patna', '1950-01-26'),
(5, 'Chhattisgarh', 'Raipur', '2000-11-01'),
(6, 'Goa', 'Panaji', '1987-05-30'),
(7, 'Gujarat', 'Gandhinagar', '1960-05-01'),
(8, 'Haryana', 'Chandigarh', '1966-11-01'),
(9, 'Himachal Pradesh', 'Shimla', '1971-01-25'),
(10, 'Jharkhand', 'Ranchi', '2000-11-15'),
(11, 'Karnataka', 'Bengaluru', '1956-11-01'),
(12, 'Kerala', 'Thiruvananthapuram', '1956-11-01'),
(13, 'Madhya Pradesh', 'Bhopal', '1956-11-01'),
(14, 'Maharashtra', 'Mumbai', '1960-05-01'),
(15, 'Manipur', 'Imphal', '1972-01-21'),
(16, 'Meghalaya', 'Shillong', '1972-01-21'),
(17, 'Mizoram', 'Aizawl', '1987-02-20'),
(18, 'Nagaland', 'Kohima', '1963-12-01'),
(19, 'Odisha', 'Bhubaneswar', '1950-01-26'),
(20, 'Punjab', 'Chandigarh', '1966-11-01'),
(21, 'Rajasthan', 'Jaipur', '1950-01-26'),
(22, 'Sikkim', 'Gangtok', '1975-05-16'),
(23, 'Tamil Nadu', 'Chennai', '1956-11-01'),
(24, 'Telangana', 'Hyderabad', '2014-06-02'),
(25, 'Tripura', 'Agartala', '1972-01-21'),
(26, 'Uttar Pradesh', 'Lucknow', '1950-01-26'),
(27, 'Uttarakhand', 'Dehradun', '2000-11-09'),
(28, 'West Bengal', 'Kolkata', '1950-01-26');

-- --------------------------------------------------------

--
-- Table structure for table `stay_details`
--

DROP TABLE IF EXISTS `stay_details`;
CREATE TABLE IF NOT EXISTS `stay_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_id` int DEFAULT NULL,
  `member_id` varchar(255) DEFAULT NULL,
  `family_member_id` varchar(255) DEFAULT NULL,
  `hotel_name` varchar(255) DEFAULT NULL,
  `hotel_room_no` varchar(50) DEFAULT NULL,
  `hotel_address` text,
  `check_in_date` datetime DEFAULT NULL,
  `check_out_date` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

DROP TABLE IF EXISTS `sub_categories`;
CREATE TABLE IF NOT EXISTS `sub_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sub_category_name` varchar(100) NOT NULL,
  `category_id` int NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sub_category_name` (`sub_category_name`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `image`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$gzgj7J9YefqDLnaMTEIalukgPIiYgz5goGM4Xy7s/uhCVxssJvmWu', '67f3cf01be0a14.17422756.png', '2025-03-10 05:42:53', '2025-04-07 13:11:29');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
