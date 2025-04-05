-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 18, 2025 at 05:10 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.19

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

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Friends', 'N', '2025-03-10 06:02:54', '2025-03-10 06:02:54');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_place` varchar(255) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` enum('YES','NO') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'NO',
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `event_place`, `start_date`, `end_date`, `is_active`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Independence Day', 'Udaipur', '2025-03-14 00:00:00', '2025-03-15 00:00:00', 'NO', 'N', '2025-03-10 09:21:22', '2025-03-15 05:09:55'),
(2, 'Vatsal Party', 'Udaipur', '2025-03-12 00:00:00', '2025-03-13 00:00:00', 'NO', 'N', '2025-03-11 11:51:00', '2025-03-13 09:29:15'),
(3, 'Test New', 'Jaaipur', '2025-03-17 00:00:00', '2025-03-19 00:00:00', 'YES', 'N', '2025-03-15 05:05:38', '2025-03-15 05:09:55');

-- --------------------------------------------------------

--
-- Table structure for table `family_members`
--

CREATE TABLE `family_members` (
  `id` int NOT NULL,
  `member_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `family_members`
--

INSERT INTO `family_members` (`id`, `member_id`, `name`, `mobile_no`, `is_deleted`, `created_at`, `updated_at`) VALUES
(2, 1, 'Sagar Maniyar', '9821345364', 'N', '2025-03-10 11:47:57', '2025-03-10 11:47:57'),
(3, 1, 'Daksha Maniyar', '5478465465', 'N', '2025-03-10 11:47:57', '2025-03-10 11:47:57'),
(8, 11, 'Test', '2324234234', 'N', '2025-03-15 09:59:12', '2025-03-15 09:59:12');

-- --------------------------------------------------------

--
-- Table structure for table `gifts`
--

CREATE TABLE `gifts` (
  `Id` int NOT NULL,
  `gift_name` varchar(255) DEFAULT NULL,
  `is_deleted` varchar(1) NOT NULL DEFAULT 'N',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gifts`
--

INSERT INTO `gifts` (`Id`, `gift_name`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Test', 'N', '2025-03-15 19:01:05', '2025-03-15 19:01:05'),
(2, 'Test 2', 'N', '2025-03-17 14:05:38', '2025-03-17 14:05:38');

-- --------------------------------------------------------

--
-- Table structure for table `guest_management`
--

CREATE TABLE `guest_management` (
  `id` int NOT NULL,
  `event_id` int NOT NULL,
  `member_id` int NOT NULL,
  `family_member_id` varchar(255) DEFAULT NULL,
  `arrival_notes` text,
  `arrival_transport_mode` varchar(50) DEFAULT NULL,
  `arrival_flight_no` varchar(50) DEFAULT NULL,
  `arrival_flight_name` varchar(100) DEFAULT NULL,
  `arrival_airport` varchar(100) DEFAULT NULL,
  `arrival_terminal` varchar(255) DEFAULT NULL,
  `arrival_air_toa` datetime DEFAULT NULL,
  `arrival_train_no` varchar(50) DEFAULT NULL,
  `arrival_train_name` varchar(100) DEFAULT NULL,
  `arrival_station` varchar(100) DEFAULT NULL,
  `arrival_train_toa` datetime DEFAULT NULL,
  `arrival_road_type` varchar(50) DEFAULT NULL,
  `arrival_bus_no` varchar(50) DEFAULT NULL,
  `arrival_bus_name` varchar(100) DEFAULT NULL,
  `arrival_bus_stop` varchar(100) DEFAULT NULL,
  `arrival_bus_toa` datetime DEFAULT NULL,
  `arrival_toa` datetime DEFAULT NULL,
  `departure_notes` text,
  `departure_transport_mode` varchar(50) DEFAULT NULL,
  `departure_flight_no` varchar(50) DEFAULT NULL,
  `departure_flight_name` varchar(100) DEFAULT NULL,
  `departure_airport` varchar(100) DEFAULT NULL,
  `departure_terminal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `departure_air_tod` datetime DEFAULT NULL,
  `departure_train_no` varchar(50) DEFAULT NULL,
  `departure_train_name` varchar(100) DEFAULT NULL,
  `departure_station` varchar(100) DEFAULT NULL,
  `departure_train_tod` datetime DEFAULT NULL,
  `departure_road_type` varchar(50) DEFAULT NULL,
  `departure_bus_no` varchar(50) DEFAULT NULL,
  `departure_bus_name` varchar(100) DEFAULT NULL,
  `departure_bus_stop` varchar(100) DEFAULT NULL,
  `departure_bus_tod` datetime DEFAULT NULL,
  `departure_tod` datetime DEFAULT NULL,
  `place_type_id` varchar(255) DEFAULT NULL,
  `place_room_no` varchar(255) DEFAULT NULL,
  `place_address` varchar(255) DEFAULT NULL,
  `check_in_date` varchar(50) DEFAULT NULL,
  `check_out_date` varchar(50) DEFAULT NULL,
  `tiffin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `gift_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `stay_count` varchar(255) DEFAULT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `guest_management`
--

INSERT INTO `guest_management` (`id`, `event_id`, `member_id`, `family_member_id`, `arrival_notes`, `arrival_transport_mode`, `arrival_flight_no`, `arrival_flight_name`, `arrival_airport`, `arrival_terminal`, `arrival_air_toa`, `arrival_train_no`, `arrival_train_name`, `arrival_station`, `arrival_train_toa`, `arrival_road_type`, `arrival_bus_no`, `arrival_bus_name`, `arrival_bus_stop`, `arrival_bus_toa`, `arrival_toa`, `departure_notes`, `departure_transport_mode`, `departure_flight_no`, `departure_flight_name`, `departure_airport`, `departure_terminal`, `departure_air_tod`, `departure_train_no`, `departure_train_name`, `departure_station`, `departure_train_tod`, `departure_road_type`, `departure_bus_no`, `departure_bus_name`, `departure_bus_stop`, `departure_bus_tod`, `departure_tod`, `place_type_id`, `place_room_no`, `place_address`, `check_in_date`, `check_out_date`, `tiffin`, `gift_id`, `stay_count`, `is_deleted`, `created_at`, `updated_at`) VALUES
(21, 1, 11, NULL, NULL, 'road', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, NULL, NULL, NULL, '2025-03-14 18:36:00', NULL, 'road', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bus', 'tregtr', 'etgretre', 'regtre', '2025-03-29 18:36:00', NULL, '8', 'etgreg', 'regreg', '2025-03-22', '2025-03-27', 'No', '0', NULL, 'N', '2025-03-13 12:52:32', '2025-03-13 13:07:13'),
(22, 1, 11, '7', NULL, 'road', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bus', '2314', 'Bus Bhai', 'Thane', '2025-03-14 18:52:00', NULL, NULL, 'road', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, NULL, NULL, NULL, '2025-03-15 18:52:00', '7', 'etgreg', 'Ttset', '2025-03-13', '2025-03-21', 'No', '1', '1', 'N', '2025-03-13 13:08:18', '2025-03-13 13:22:35'),
(23, 3, 11, NULL, NULL, 'air', '124ar', 'Quattar', 'Mumbai Terminal 1', NULL, '2025-03-15 12:03:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'road', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'self', NULL, NULL, NULL, NULL, '2025-03-23 12:03:00', '7,7', '2001,321', 'Test,Test', '2025-03-15,2025-03-17', '2025-03-16,2025-03-18', 'Yes', '1', '2', 'N', '2025-03-15 05:15:26', '2025-03-15 06:34:19'),
(24, 3, 1, '3', NULL, 'train', NULL, NULL, NULL, NULL, NULL, '12334', 'Dakshin Express', 'Mumbai', '2025-03-16 16:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'train', NULL, NULL, NULL, NULL, NULL, '132432', 'Varodra express', 'varodra', '2025-03-17 14:05:00', NULL, NULL, NULL, NULL, NULL, NULL, '8', '2001', 'Test', '2025-03-19', '2025-03-21', 'Yes', '2', '1', 'N', '2025-03-15 08:35:45', '2025-03-17 08:35:49'),
(26, 3, 1, '2', NULL, 'air', '124ar', 'Quattar', 'Mumbai Terminal 1', 'T1', '2025-03-18 15:54:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'train', NULL, NULL, NULL, NULL, NULL, '132432', 'Varodra express', 'Thane', '2025-03-22 15:54:00', NULL, NULL, NULL, NULL, NULL, NULL, '9', 'sd', 'TEst', '2025-03-19', '2025-03-21', 'Yes', '2', '1', 'N', '2025-03-17 10:33:32', '2025-03-17 10:33:32'),
(27, 3, 11, '8', NULL, 'air', '124ar', 'Indigo', 'Mumbai Terminal 1', 'T1', '2025-03-18 17:10:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'road', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bus', 'tregtr', 'etgretre', 'regtre', '2025-03-22 16:09:00', NULL, '9,7', 'A212,123', 'Bhindi Bajar Mumbai,Test', '2025-03-17,2025-03-20', '2025-03-20,2025-03-29', 'Yes', '1', '2', 'N', '2025-03-17 10:40:55', '2025-03-17 10:40:55');

-- --------------------------------------------------------

--
-- Table structure for table `invited_members`
--

CREATE TABLE `invited_members` (
  `id` int NOT NULL,
  `event_id` varchar(255) NOT NULL,
  `member_id` varchar(255) NOT NULL,
  `family_member_id` varchar(255) DEFAULT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `invited_members`
--

INSERT INTO `invited_members` (`id`, `event_id`, `member_id`, `family_member_id`, `is_deleted`, `created_at`, `updated_at`) VALUES
(2, '1', '1', '3,2', 'N', '2025-03-11 10:16:29', '2025-03-11 13:53:29'),
(3, '2', '', '', 'N', '2025-03-11 12:35:50', '2025-03-12 14:07:40'),
(4, '3', '1', '3,2', 'N', '2025-03-15 06:38:58', '2025-03-17 05:05:11');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `first_name`, `middle_name`, `last_name`, `contact_1`, `contact_2`, `mobile_1`, `mobile_2`, `email`, `address_1`, `address_2`, `landmark`, `road`, `station`, `city_name`, `state_id`, `pincode`, `category_id`, `sub_category_id`, `family_count`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Sanjay', '', 'Maniyar', 'Sagar Maniyar', '', '9284549935', '', '', 'B6 002 chandresh corner sai nagar', 'opp police station nallasopara wesr', 'Sai Mandir', 'Station Road', 'Nallasopara', 'Palghar', 14, '401203', 1, 1, 2, 'N', '2025-03-10 11:46:52', '2025-03-10 11:51:51'),
(11, 'Test', '', 'Test', 'Sagar', NULL, '8798798712', NULL, '', 'Test', '', 'Test', 'Test', 'Test', 'test', 3, '102102', 1, 1, 1, 'N', '2025-03-12 09:06:40', '2025-03-15 09:59:12');

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `id` int NOT NULL,
  `place_name` varchar(255) NOT NULL,
  `place_type_id` bigint NOT NULL,
  `place_contact` varchar(12) NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`id`, `place_name`, `place_type_id`, `place_contact`, `is_deleted`, `created_at`, `updated_at`) VALUES
(7, 'Green View', 1, '1212345365', 'N', '2025-03-10 08:55:11', '2025-03-17 12:31:07'),
(8, '2025 Office', 3, '', 'N', '2025-03-10 08:55:19', '2025-03-10 11:12:38'),
(9, 'Udaipur', 2, '8787578787', 'N', '2025-03-10 10:10:24', '2025-03-17 11:05:19'),
(10, 'Palghar', 2, '1212345365', 'N', '2025-03-10 10:24:50', '2025-03-17 10:55:29'),
(11, 'Jaaipur', 5, '8787578787', 'N', '2025-03-17 11:05:37', '2025-03-17 11:05:37');

-- --------------------------------------------------------

--
-- Table structure for table `place_types`
--

CREATE TABLE `place_types` (
  `id` int NOT NULL,
  `place_type` varchar(100) NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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

CREATE TABLE `states` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `capital` varchar(50) NOT NULL,
  `established_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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

CREATE TABLE `stay_details` (
  `id` int NOT NULL,
  `event_id` int DEFAULT NULL,
  `member_id` varchar(255) DEFAULT NULL,
  `family_member_id` varchar(255) DEFAULT NULL,
  `hotel_name` varchar(255) DEFAULT NULL,
  `hotel_room_no` varchar(50) DEFAULT NULL,
  `hotel_address` text,
  `check_in_date` datetime DEFAULT NULL,
  `check_out_date` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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

CREATE TABLE `sub_categories` (
  `id` int NOT NULL,
  `sub_category_name` varchar(100) NOT NULL,
  `category_id` int NOT NULL,
  `is_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `sub_category_name`, `category_id`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Office', 1, 'Y', '2025-03-10 06:03:38', '2025-03-12 04:46:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', 'dc647eb65e6711e155375218212b3964', '2025-03-10 05:42:53', '2025-03-10 05:42:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `family_members`
--
ALTER TABLE `family_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gifts`
--
ALTER TABLE `gifts`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `guest_management`
--
ALTER TABLE `guest_management`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invited_members`
--
ALTER TABLE `invited_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `place_types`
--
ALTER TABLE `place_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stay_details`
--
ALTER TABLE `stay_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_category_name` (`sub_category_name`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `family_members`
--
ALTER TABLE `family_members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `gifts`
--
ALTER TABLE `gifts`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `guest_management`
--
ALTER TABLE `guest_management`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `invited_members`
--
ALTER TABLE `invited_members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `place_types`
--
ALTER TABLE `place_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `stay_details`
--
ALTER TABLE `stay_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
