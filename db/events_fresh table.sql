-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 19, 2025 at 11:08 AM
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `event_place`, `start_date`, `end_date`, `is_active`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Independence Day', 'Udaipur', '2025-03-14 00:00:00', '2025-03-15 00:00:00', 'NO', 'N', '2025-03-10 09:21:22', '2025-03-15 05:09:55'),
(2, 'Vatsal Party', 'Udaipur', '2025-03-12 00:00:00', '2025-03-13 00:00:00', 'NO', 'N', '2025-03-11 11:51:00', '2025-03-13 09:29:15'),
(3, 'Test New', 'Jaaipur', '2025-03-17 00:00:00', '2025-03-19 00:00:00', 'NO', 'N', '2025-03-15 05:05:38', '2025-04-02 05:48:37'),
(4, 'Ipl', 'Mumbai', '2025-04-07 00:00:00', '2025-04-18 00:00:00', 'NO', 'N', '2025-04-02 05:48:18', '2025-04-10 05:17:56'),
(5, 'Birthday Party', 'Mumbai', '2025-04-25 00:00:00', '2025-04-25 00:00:00', 'YES', 'N', '2025-04-04 11:00:10', '2025-04-10 05:17:56');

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
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
(13, '4', 11, 'Test 2', '1478451217', 'temporary', 'N', '2025-04-04 08:47:42', '2025-04-04 12:04:07'),
(14, '4', 11, 'Sagar', '124897780', 'temporary', 'N', '2025-04-04 09:31:09', '2025-04-04 09:31:09'),
(15, '4', 11, 'Checked', '87878787878', 'temporary', 'N', '2025-04-04 09:32:23', '2025-04-04 11:59:43'),
(16, '4', 11, 'Fimal Check', '8787878788', 'temporary', 'N', '2025-04-04 12:08:27', '2025-04-04 12:08:27'),
(17, NULL, 11, 'checked', '1245784578', 'temporary', 'N', '2025-04-04 12:10:01', '2025-04-04 12:10:01'),
(18, NULL, 11, 'Vatsal', '2324234234', 'temporary', 'N', '2025-04-04 12:12:48', '2025-04-04 12:12:48'),
(19, '5', 11, 'Ragini Gupdta Checked', '1478451217', 'temporary', 'N', '2025-04-04 12:14:13', '2025-04-04 12:14:13'),
(20, NULL, 11, 'Sagar Maniyar Checked', '8787878788', 'permanent', 'N', '2025-04-04 12:15:40', '2025-04-04 12:15:40'),
(21, '4', 1, 'Vatsal', '2324234234', 'temporary', 'N', '2025-04-04 13:02:13', '2025-04-04 13:02:13'),
(22, '4', 11, 'Vatsal', '1234567890', 'temporary', 'N', '2025-04-04 13:09:08', '2025-04-04 13:09:08'),
(23, '4', 11, 'Test 2', '87878787878', 'temporary', 'N', '2025-04-04 13:14:53', '2025-04-04 13:14:53'),
(24, '4', 11, 'Test 2', '1478451217', 'temporary', 'N', '2025-04-04 13:27:07', '2025-04-04 13:27:07'),
(25, '4', 11, 'viman', '8787878788', 'temporary', 'N', '2025-04-04 13:28:35', '2025-04-04 13:28:35'),
(26, '4', 11, 'gadha', '87878787878', 'temporary', 'N', '2025-04-04 13:30:19', '2025-04-04 13:30:19'),
(27, '4', 11, 'dsada', '8787878788', 'temporary', 'N', '2025-04-04 13:31:06', '2025-04-04 13:31:06'),
(28, '4', 11, 'dasfdsfgfsgregefr', '1245784578', 'temporary', 'N', '2025-04-04 13:31:44', '2025-04-04 13:31:44'),
(29, '4', 11, 'Test fwe few r32 ', '8787878788', 'temporary', 'N', '2025-04-04 13:41:19', '2025-04-04 13:41:19'),
(30, '5', 11, 'Vatsal', '87878787878', 'temporary', 'N', '2025-04-04 13:51:06', '2025-04-04 13:51:06'),
(31, '5', 11, 'ambani', '7887878787', 'temporary', 'N', '2025-04-04 13:53:54', '2025-04-04 13:53:54'),
(32, '5', 11, 'Vihan', '1478451217', 'temporary', 'N', '2025-04-04 13:56:25', '2025-04-04 13:56:25'),
(33, '5', 11, 'vihan2', '1478451217', 'temporary', 'N', '2025-04-04 13:58:05', '2025-04-04 13:58:05'),
(34, '5', 11, 'vihan2', '1478451217', 'temporary', 'N', '2025-04-04 14:00:30', '2025-04-04 14:00:30'),
(35, '5', 11, 'vihan2', '1478451217', 'temporary', 'N', '2025-04-04 14:07:43', '2025-04-04 14:07:43'),
(36, '5', 11, ' Vatsal Not Checked', '2324234234', 'temporary', 'N', '2025-04-05 11:07:46', '2025-04-05 11:07:46'),
(37, '4', 11, 'Vatsal not checked 2', '2324234234', 'temporary', 'N', '2025-04-05 11:35:47', '2025-04-05 11:35:47'),
(38, '4', 11, 'Sagar not checkrd', '2324234234', 'temporary', 'N', '2025-04-05 11:39:16', '2025-04-05 11:39:16'),
(39, '4', 11, 'Test', '4214244253', 'temporary', 'N', '2025-04-07 10:49:00', '2025-04-07 10:49:00'),
(40, NULL, 12, 'Lalu', '8777878458', 'permanent', 'N', '2025-04-08 07:23:49', '2025-04-08 07:23:49'),
(41, NULL, 12, 'Pappu', '7878787878', 'permanent', 'N', '2025-04-08 07:23:49', '2025-04-08 07:23:49'),
(42, NULL, 12, 'Bablu', '8787878787', 'permanent', 'N', '2025-04-08 07:23:49', '2025-04-08 07:23:49'),
(43, NULL, 12, 'Liam Smith', '9876543201', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(44, NULL, 12, 'Emma Smith', '9876543202', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(45, NULL, 12, 'Olivia Smith', '9876543203', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(46, NULL, 12, 'Ava Smith', '9876543204', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(47, NULL, 13, 'Noah Johnson', '8765432101', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(48, NULL, 13, 'Liam Johnson', '8765432102', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(49, NULL, 13, 'Mason Johnson', '8765432103', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(50, NULL, 13, 'James Johnson', '8765432104', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(51, NULL, 14, 'Isabella Brown', '7654321091', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(52, NULL, 14, 'Sophia Brown', '7654321092', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(53, NULL, 14, 'Mia Brown', '7654321093', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(54, NULL, 14, 'Charlotte Brown', '7654321094', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(55, NULL, 15, 'Benjamin Davis', '6543210981', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(56, NULL, 15, 'Ethan Davis', '6543210982', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(57, NULL, 15, 'Alexander Davis', '6543210983', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(58, NULL, 15, 'Jackson Davis', '6543210984', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(59, NULL, 16, 'Amelia Miller', '5432109871', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(60, NULL, 16, 'Harper Miller', '5432109872', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(61, NULL, 16, 'Ella Miller', '5432109873', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(62, NULL, 16, 'Grace Miller', '5432109874', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(63, NULL, 17, 'Sebastian Wilson', '4321098761', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(64, NULL, 17, 'William Wilson', '4321098762', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(65, NULL, 17, 'Elijah Wilson', '4321098763', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(66, NULL, 17, 'Lucas Wilson', '4321098764', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(67, NULL, 18, 'Zoe Martinez', '3210987651', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(68, NULL, 18, 'Chloe Martinez', '3210987652', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(69, NULL, 18, 'Bella Martinez', '3210987653', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(70, NULL, 18, 'Lily Martinez', '3210987654', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(71, NULL, 19, 'Michael Anderson', '2109876541', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(72, NULL, 19, 'Daniel Anderson', '2109876542', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(73, NULL, 19, 'Matthew Anderson', '2109876543', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(74, NULL, 19, 'Joseph Anderson', '2109876544', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(75, NULL, 20, 'Grace Thomas', '1098765431', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(76, NULL, 20, 'Anna Thomas', '1098765432', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(77, NULL, 20, 'Emily Thomas', '1098765433', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(78, NULL, 20, 'Madeline Thomas', '1098765434', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(79, NULL, 21, 'Samuel Jackson', '9087654321', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(80, NULL, 21, 'Lucas Jackson', '9087654322', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(81, NULL, 21, 'David Jackson', '9087654323', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(82, NULL, 21, 'Jacob Jackson', '9087654324', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(83, NULL, 22, 'Jack Lee', '8076543211', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(84, NULL, 22, 'Matthew Lee', '8076543212', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(85, NULL, 22, 'Owen Lee', '8076543213', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(86, NULL, 22, 'Nathan Lee', '8076543214', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(87, NULL, 22, 'David Lee', '8076543215', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(88, NULL, 22, 'Lucas Lee', '8076543216', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(89, NULL, 22, 'Samuel Lee', '8076543217', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(90, NULL, 22, 'Oliver Lee', '8076543218', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(91, NULL, 22, 'Henry Lee', '8076543219', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(92, NULL, 22, 'James Lee', '8076543220', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(93, NULL, 22, 'Ethan Lee', '8076543221', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(94, NULL, 22, 'George Lee', '8076543222', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(95, NULL, 22, 'Christopher Lee', '8076543223', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(96, NULL, 22, 'Leo Lee', '8076543224', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(97, NULL, 22, 'Joseph Lee', '8076543225', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(98, NULL, 22, 'Michael Lee', '8076543226', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(99, NULL, 22, 'Daniel Lee', '8076543227', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(100, NULL, 22, 'Matthew Lee', '8076543228', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(101, NULL, 22, 'William Lee', '8076543229', 'permanent', 'N', '2025-04-08 07:33:21', '2025-04-08 07:33:21'),
(102, NULL, 23, 'Vatsal', '8777878458', 'permanent', 'N', '2025-04-09 05:41:40', '2025-04-09 05:41:40');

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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gifts`
--

INSERT INTO `gifts` (`id`, `event_id`, `gift_name`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, '1', 'Test', 'N', '2025-03-15 19:01:05', '2025-03-15 19:01:05'),
(2, '3', 'Test 2', 'Y', '2025-03-17 14:05:38', '2025-03-17 14:05:38'),
(3, '3', 'Test', 'Y', '2025-04-02 11:38:08', '2025-04-02 11:38:08'),
(4, '2', 'Ipl', 'N', '2025-04-02 12:03:52', '2025-04-02 12:03:52'),
(5, '2', 'Test', 'N', '2025-04-02 12:08:00', '2025-04-02 12:08:00'),
(6, '3', 'Gold Coin', 'N', '2025-04-02 12:08:42', '2025-04-02 12:08:42'),
(7, '4', 'Test', 'N', '2025-04-02 12:10:59', '2025-04-02 12:10:59'),
(8, '4', 'Gold Coin', 'N', '2025-04-02 15:49:58', '2025-04-02 15:49:58'),
(9, '4', 'Dinner Set', 'N', '2025-04-03 14:31:48', '2025-04-03 14:31:48'),
(10, '5', 'Bottle', 'N', '2025-04-04 10:32:50', '2025-04-04 10:32:50'),
(11, '5', 'Alexa', 'N', '2025-04-08 13:17:55', '2025-04-08 13:17:55'),
(12, '5', 'Ear Phones', 'N', '2025-04-08 13:18:08', '2025-04-08 13:18:08'),
(13, '5', 'Smart Watch', 'N', '2025-04-08 13:22:26', '2025-04-08 13:22:26');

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
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `guest_management`
--

INSERT INTO `guest_management` (`id`, `event_id`, `member_id`, `family_member_id`, `arrival_notes`, `arrival_transport_mode`, `arrival_flight_no`, `arrival_flight_name`, `arrival_airport`, `arrival_terminal`, `arrival_air_date`, `arrival_air_toa`, `arrival_train_no`, `arrival_train_name`, `arrival_station`, `arrival_train_date`, `arrival_train_toa`, `arrival_road_type`, `arrival_bus_no`, `arrival_bus_name`, `arrival_bus_stop`, `arrival_bus_date`, `arrival_bus_toa`, `arrival_date`, `arrival_toa`, `departure_notes`, `departure_transport_mode`, `departure_flight_no`, `departure_flight_name`, `departure_airport`, `departure_terminal`, `departure_air_date`, `departure_air_tod`, `departure_train_no`, `departure_train_name`, `departure_station`, `departure_train_date`, `departure_train_tod`, `departure_road_type`, `departure_bus_no`, `departure_bus_name`, `departure_bus_stop`, `departure_bus_date`, `departure_bus_tod`, `departure_date`, `departure_tod`, `place_type_id`, `place_room_no`, `place_address`, `check_in_date`, `check_out_date`, `tiffin`, `gift_id`, `stay_count`, `is_deleted`, `created_at`, `updated_at`) VALUES
(21, 1, 11, NULL, NULL, 'road', NULL, NULL, NULL, NULL, '0000-00-00', NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, NULL, NULL, '0000-00-00', NULL, '0000-00-00', '2025-03-14 18:36:00', NULL, 'road', NULL, NULL, NULL, NULL, '0000-00-00', NULL, NULL, NULL, NULL, NULL, NULL, 'bus', 'tregtr', 'etgretre', 'regtre', '0000-00-00', '18:36:00', NULL, NULL, '8', 'etgreg', 'regreg', '2025-03-22', '2025-03-27', 'No', '0', NULL, 'N', '2025-03-13 12:52:32', '2025-03-13 13:07:13'),
(22, 1, 11, '7', NULL, 'road', NULL, NULL, NULL, NULL, '0000-00-00', NULL, NULL, NULL, NULL, NULL, NULL, 'bus', '2314', 'Bus Bhai', 'Thane', '0000-00-00', '00:00:00', '0000-00-00', NULL, NULL, 'road', NULL, NULL, NULL, NULL, '0000-00-00', NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, NULL, NULL, '0000-00-00', NULL, NULL, '00:00:00', '7', 'etgreg', 'Ttset', '2025-03-13', '2025-03-21', 'No', '1', '1', 'N', '2025-03-13 13:08:18', '2025-03-13 13:22:35'),
(23, 3, 11, NULL, NULL, 'air', '124ar', 'Quattar', 'Mumbai Terminal 1', NULL, '0000-00-00', '12:03:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0000-00-00', NULL, '0000-00-00', NULL, NULL, 'road', NULL, NULL, NULL, NULL, '0000-00-00', NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, NULL, NULL, '0000-00-00', NULL, NULL, '00:00:00', '7,7', '2001,321', 'Test,Test', '2025-03-15,2025-03-17', '2025-03-16,2025-03-18', 'Yes', '1', '2', 'N', '2025-03-15 05:15:26', '2025-03-15 06:34:19'),
(24, 3, 1, '3', NULL, 'train', NULL, NULL, NULL, NULL, '0000-00-00', NULL, '12334', 'Dakshin Express', 'Mumbai', NULL, '00:00:00', NULL, NULL, NULL, NULL, '0000-00-00', NULL, '0000-00-00', NULL, NULL, 'train', NULL, NULL, NULL, NULL, '0000-00-00', NULL, '132432', 'Varodra express', 'varodra', NULL, '14:05:00', NULL, NULL, NULL, NULL, '0000-00-00', NULL, NULL, NULL, '8', '2001', 'Test', '2025-03-19', '2025-03-21', 'Yes', '2', '1', 'N', '2025-03-15 08:35:45', '2025-03-17 08:35:49'),
(26, 3, 1, '2', NULL, 'air', '124ar', 'Quattar', 'Mumbai Terminal 1', 'T1', '0000-00-00', '15:54:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0000-00-00', NULL, '0000-00-00', NULL, NULL, 'train', NULL, NULL, NULL, NULL, '0000-00-00', NULL, '132432', 'Varodra express', 'Thane', NULL, '15:54:00', NULL, NULL, NULL, NULL, '0000-00-00', NULL, NULL, NULL, '9', 'sd', 'TEst', '2025-03-19', '2025-03-21', 'Yes', '2', '1', 'N', '2025-03-17 10:33:32', '2025-03-17 10:33:32'),
(38, 4, 1, '3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '11,14', '2001,4001', 'Tet,Teststs wrtgregfd', '2025-04-04,2025-04-04', '2025-04-04,2025-04-05', 'No', '', '2', 'N', '2025-04-03 14:18:24', '2025-04-04 05:21:35'),
(39, 5, 1, '3', NULL, 'train', NULL, NULL, NULL, NULL, NULL, NULL, '12334', 'Kayamani', 'Mumbai', '2025-04-23', '15:30:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'train', NULL, NULL, NULL, NULL, NULL, NULL, '132432', 'Kayamani', 'Thane', '2025-04-26', '19:30:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '15', '2001', 'Andheri West Stration', '2025-04-24', '2025-04-24', 'No', '10,11', '1', 'N', '2025-04-08 07:34:23', '2025-04-09 05:01:25'),
(40, 5, 11, '36', NULL, 'air', '124ar3r3', 'Qatar', 'Mumbai', 'T2', '2025-04-23', '14:30:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'air', '321cxce3', 'Indigo', 'Mumbai', NULL, '2025-04-26', '15:15:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '15', '1425', 'Andheri West near airport', '2025-04-24', '2025-04-24', 'No', '10', '1', 'N', '2025-04-08 07:44:28', '2025-04-08 07:44:28'),
(41, 5, 1, '12', NULL, 'train', NULL, NULL, NULL, NULL, NULL, NULL, '23314', 'BDTS Express', 'Bandra', '2025-04-24', '10:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'train', NULL, NULL, NULL, NULL, NULL, NULL, '12342', '', '', '0000-00-00', '00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '16', '2001', 'Bhayander East Near Station Road', '2025-04-24', '2025-04-24', 'No', '11', '1', 'N', '2025-04-08 09:03:46', '2025-04-08 09:03:46');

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `invited_members`
--

INSERT INTO `invited_members` (`id`, `event_id`, `member_id`, `family_member_id`, `is_deleted`, `created_at`, `updated_at`) VALUES
(2, '1', '1', '3,2', 'N', '2025-03-11 10:16:29', '2025-03-11 13:53:29'),
(3, '2', '', '', 'N', '2025-03-11 12:35:50', '2025-03-12 14:07:40'),
(4, '3', '1', '3,2', 'N', '2025-03-15 06:38:58', '2025-03-17 05:05:11'),
(5, '5', '', '', 'N', '2025-04-10 06:18:43', '2025-04-10 06:35:28');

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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `first_name`, `middle_name`, `last_name`, `contact_1`, `contact_2`, `mobile_1`, `mobile_2`, `email`, `address_1`, `address_2`, `landmark`, `road`, `station`, `city_name`, `state_id`, `pincode`, `category_id`, `sub_category_id`, `family_count`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Sanjay', '', 'Maniyar', 'Sagar Maniyar', '', '9284549935', '', '', 'B6 002 chandresh corner sai nagar', 'opp police station nallasopara wesr', 'Sai Mandir', 'Station Road', 'Nallasopara', 'Palghar', 14, '401203', 1, 1, 1, 'N', '2025-03-10 11:46:52', '2025-04-04 07:41:10'),
(11, 'Test', '', 'Test', 'Sagar', NULL, '8798798712', NULL, '', 'Test', '', 'Test', 'Test', 'Test', 'test', 3, '102102', 1, 1, 1, 'N', '2025-03-12 09:06:40', '2025-03-15 09:59:12'),
(12, 'Vatsal ', '', 'Mehta', 'Vatsal', NULL, '8787874545', NULL, '', 'Jain Mandir Bhayander West', '', '', '60 feet road', 'Bhayander', 'Mumbai', 14, '401101', 1, 1, 3, 'N', '2025-04-08 07:23:49', '2025-04-08 07:23:49'),
(13, 'John', 'Doe', 'Smith', '1234567890', '0987654321', '9876543210', '1234567890', 'john.smith@email.com', '123 Elm Street', 'Apt 4B', 'Near Park', 'Baker Road', 'Central Station', 'New York', 1, '10001', 2, 5, 4, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(14, 'Jane', 'Marie', 'Johnson', '2345678901', '8765432109', '2345678901', '8765432109', 'jane.johnson@email.com', '456 Oak Avenue', 'Suite 10A', 'Next to Library', 'Broadway Road', 'West Station', 'Los Angeles', 2, '90001', 3, 6, 3, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(15, 'Paul', 'A.', 'Brown', '3456789012', '7654321098', '3456789012', '7654321098', 'paul.brown@email.com', '789 Pine Boulevard', 'Unit 22', 'Behind Mall', 'Sunset Road', 'North Station', 'Chicago', 3, '60601', 4, 7, 5, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(16, 'Emily', 'Grace', 'Williams', '4567890123', '6543210987', '4567890123', '6543210987', 'emily.williams@email.com', '321 Maple Lane', 'Floor 2', 'Near Bridge', 'Oak Road', 'South Station', 'Houston', 1, '77001', 2, 4, 2, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(17, 'Michael', 'David', 'Jones', '5678901234', '5432109876', '5678901234', '5432109876', 'michael.jones@email.com', '654 Cedar Circle', 'House 5', 'Opposite Market', 'King Road', 'East Station', 'Phoenix', 2, '85001', 3, 6, 4, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(18, 'Sarah', 'Elizabeth', 'Taylor', '6789012345', '4321098765', '6789012345', '4321098765', 'sarah.taylor@email.com', '987 Birch Road', 'Apartment 12C', 'Near School', 'River Road', 'Park Station', 'San Francisco', 1, '94101', 2, 5, 3, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(19, 'James', 'Henry', 'Anderson', '7890123456', '3210987654', '7890123456', '3210987654', 'james.anderson@email.com', '234 Walnut Drive', 'Suite 15B', 'Next to Hospital', 'Sunset Boulevard', 'East Station', 'Dallas', 3, '75201', 4, 7, 5, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(20, 'Olivia', 'Mae', 'Thomas', '8901234567', '2109876543', '8901234567', '2109876543', 'olivia.thomas@email.com', '543 Redwood Street', 'Unit 5A', 'Near Post Office', 'Hill Road', 'West Station', 'San Diego', 2, '92101', 3, 6, 2, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(21, 'Daniel', 'George', 'Martinez', '9012345678', '1098765432', '9012345678', '1098765432', 'daniel.martinez@email.com', '876 Pinecrest Avenue', 'Apartment 3F', 'Near Cinema', 'Park Avenue', 'Central Station', 'Miami', 1, '33101', 2, 4, 4, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(22, 'Sophia', 'Isabella', 'Garcia', '0123456789', '0987654321', '0123456789', '0987654321', 'sophia.garcia@email.com', '432 Maple Ridge', 'Flat 8', 'Behind Police Station', 'Park Road', 'North Station', 'Seattle', 2, '98101', 3, 5, 3, 'N', '2025-04-08 07:29:08', '2025-04-08 07:29:08'),
(23, 'Arjun ', '', 'Rajput', 'Arjun', NULL, '9875452657', NULL, 'arjum@gmail.com', 'team Ddfs gytdi 104', '', 'Mandir', 'Cabin', 'Bhayander', 'Mumbai', 14, '401203', 1, 1, 1, 'N', '2025-04-09 05:41:40', '2025-04-09 05:41:40');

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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`id`, `event_id`, `place_name`, `place_type_id`, `place_contact`, `is_deleted`, `created_at`, `updated_at`) VALUES
(7, '1', 'Green View', 1, '1212345365', 'N', '2025-03-10 08:55:11', '2025-04-03 09:29:41'),
(8, '1', '2025 Office', 3, '', 'N', '2025-03-10 08:55:19', '2025-04-03 09:29:38'),
(9, '3', 'Udaipur', 2, '8787578787', 'N', '2025-03-10 10:10:24', '2025-04-03 09:29:37'),
(10, '2', 'Palghar', 2, '1212345365', 'N', '2025-03-10 10:24:50', '2025-04-03 09:29:34'),
(11, '4', 'Jaaipur', 5, '8787578787', 'N', '2025-03-17 11:05:37', '2025-04-03 09:28:54'),
(12, '4', 'Jaaipur', 1, '8787578787', 'N', '2025-04-04 04:55:57', '2025-04-04 05:02:19'),
(13, '4', 'Green View', 2, '8787578787', 'N', '2025-04-04 04:58:46', '2025-04-04 05:02:21'),
(14, '4', 'Green View', 1, '8787578787', 'N', '2025-04-04 05:02:05', '2025-04-04 05:02:05'),
(15, '5', 'Green View', 1, '8787578787', 'N', '2025-04-07 07:19:11', '2025-04-07 07:19:11'),
(16, '5', 'Galaxy', 1, '8745154545', 'N', '2025-04-08 09:00:10', '2025-04-08 09:00:10'),
(17, '5', 'Hotel Fountain', 1, '8976435748', 'N', '2025-04-08 09:01:05', '2025-04-08 09:01:05');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stay_details`
--

INSERT INTO `stay_details` (`id`, `event_id`, `member_id`, `family_member_id`, `hotel_name`, `hotel_room_no`, `hotel_address`, `check_in_date`, `check_out_date`, `created_at`, `updated_at`) VALUES
(1, 1, '1', NULL, 'Sahara', '210', 'Test', '2025-03-11 14:55:00', '2025-03-12 14:55:00', '2025-03-11 14:58:14', '2025-03-11 14:58:14'),
(2, 1, '1', '2', 'Sahara', '210', 'Test', '2025-03-11 14:55:00', '2025-03-12 14:55:00', '2025-03-11 14:58:14', '2025-03-11 14:58:14'),
(3, 1, '1', '3', 'Sahara', '210', 'Test', '2025-03-11 14:55:00', '2025-03-12 14:55:00', '2025-03-11 14:58:14', '2025-03-11 14:58:14');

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
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `sub_category_name`, `category_id`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Office', 1, 'Y', '2025-03-10 06:03:38', '2025-03-12 04:46:58'),
(2, 'Friends', 3, 'N', '2025-04-08 08:34:22', '2025-04-08 08:34:22'),
(3, 'Employee', 3, 'N', '2025-04-08 08:35:03', '2025-04-08 08:35:03'),
(4, 'Partys', 3, 'N', '2025-04-08 08:35:18', '2025-04-08 08:35:18'),
(5, 'School', 1, 'N', '2025-04-08 08:41:52', '2025-04-08 08:41:52'),
(6, 'Bhayander', 1, 'N', '2025-04-08 08:44:06', '2025-04-08 08:44:06'),
(7, 'Testngs sub', 6, 'N', '2025-04-10 05:16:57', '2025-04-10 05:16:57');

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
