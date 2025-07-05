-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 21, 2025 at 01:58 PM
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
  `tiffin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'No',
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
