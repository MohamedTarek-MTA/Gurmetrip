-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2023 at 06:35 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gurmetrip`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `admin_name` varchar(50) DEFAULT NULL,
  `admin_password` varchar(100) DEFAULT NULL,
  `admin_email` varchar(100) DEFAULT NULL,
  `admin_phone` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `admin_name`, `admin_password`, `admin_email`, `admin_phone`) VALUES
(1, 'admin', 'e739279cb28cdafd7373618313803524', 'admin@admin.com', 1095958524);

-- --------------------------------------------------------

--
-- Table structure for table `cancels`
--

CREATE TABLE `cancels` (
  `id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `passenger_id` int(11) NOT NULL,
  `request_trip_id` int(11) DEFAULT NULL,
  `request_grocery_id` int(11) DEFAULT NULL,
  `canceled_by` varchar(50) DEFAULT NULL,
  `cancel_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `card`
--

CREATE TABLE `card` (
  `card_num` int(15) NOT NULL DEFAULT -1,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `card`
--

INSERT INTO `card` (`card_num`, `name`) VALUES
(0, ''),
(55, ''),
(112, ''),
(123456, 'card'),
(20210800, 'mohamed-tarek'),
(111222444, ' taha mohammed'),
(155486200, ' ramadan gomaa'),
(300200100, 'sultan ahmed'),
(800700500, ' shabaan ali'),
(900600400, ' samer mahmoud');

-- --------------------------------------------------------

--
-- Table structure for table `driver`
--

CREATE TABLE `driver` (
  `driver_id` int(11) NOT NULL,
  `d_lic_num` int(11) NOT NULL,
  `f_name` varchar(50) NOT NULL,
  `l_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `plate_num` int(11) NOT NULL,
  `password` varchar(100) NOT NULL,
  `mobile_no` int(11) NOT NULL,
  `overall_rating` float NOT NULL,
  `ride_status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver`
--

INSERT INTO `driver` (`driver_id`, `d_lic_num`, `f_name`, `l_name`, `email`, `plate_num`, `password`, `mobile_no`, `overall_rating`, `ride_status`) VALUES
(1, 406050, 'omer', 'ahmed', 'omerahmed@g.com', 123, 'o102030h', 1124658797, 3, 1),
(2, 107080, 'mohammed', 'ahmed', 'mohammedahmed@g.com', 102, 'm203040a', 1024958797, 2, 1),
(3, 776688, 'ali', 'hany', 'alihany@g.com', 103, 'a997788h', 1004922791, 4, 1),
(10, 100200, 'naser', 'ramadan', 'naserramadan@g.com', 105, 'n200100r', 1114608620, 3.5, 1),
(15, 115599, 'tarek', 'mohammed', 'tarekmohammed@g.com', 789, '669977gg', 1228606643, 4, 1),
(100, 300400, 'fathy', 'ahmed', 'fathyahmed@g.com', 456, 'f500400a', 1529607640, 2.5, 1),
(101, 666, 'driver1', 'driver', 'driver@driver.com', 777, '5752b9eb2786389fa4eea908e15c39c5', 555, 0, 0),
(102, 20210800, 'Mohamed', 'Driver', 'modriver@gmail.com', 20210800, '25f9e794323b453885f5181f1b624d0b', 1095958524, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `passenger`
--

CREATE TABLE `passenger` (
  `User_id` int(11) NOT NULL,
  `f_name` varchar(50) NOT NULL,
  `l_name` varchar(50) NOT NULL,
  `mobile_no` int(11) NOT NULL,
  `overall_rating` float NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `card_num` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passenger`
--

INSERT INTO `passenger` (`User_id`, `f_name`, `l_name`, `mobile_no`, `overall_rating`, `email`, `password`, `card_num`) VALUES
(7, 'ramadan', 'gomaa', 1002258765, 3, 'ramadangomaa@g.com', 'm456789g', 155486200),
(10, 'samer', 'mahmoud', 1234564512, 4, 'samermahmoud@g.com', 's100200m', 900600400),
(15, 'sultan', 'ahmed', 1024008223, 3, 'sultanahmed@g.com', 's400600a', 300200100),
(20, 'shabaan', 'ali', 1114034778, 4, 'shabaanali@g.com', 's900700a', 800700500),
(100, 'taha', 'mohammed', 1529907640, 2, 'tahamohammed@g.com', 't123500m', 111222444),
(104, 'Mohamed', 'Tarek', 1095958524, 1, 'mo@gmail.com', '25d55ad283aa400af464c76d713c07ad', 20210800),
(507, 'mohamed', 'taha', 600600, 0, 'motaha@gmail.com', 'ef775988943825d2871e1cfa75473ec0', 55),
(508, '', '', 0, 0, '', 'd41d8cd98f00b204e9800998ecf8427e', 0),
(509, 'sultan', 'khames', 1125740428, 0, 'sltankas@178', '2f22af9cb71469c8cd7ade2d5f9d69db', 112);

-- --------------------------------------------------------

--
-- Table structure for table `recieves`
--

CREATE TABLE `recieves` (
  `id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `request_trip_id` int(11) DEFAULT NULL,
  `request_grocery_id` int(11) DEFAULT NULL,
  `sent_by` varchar(50) DEFAULT NULL,
  `passenger_loc` varchar(50) DEFAULT NULL,
  `recieve_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `accept` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recieves`
--

INSERT INTO `recieves` (`id`, `driver_id`, `request_trip_id`, `request_grocery_id`, `sent_by`, `passenger_loc`, `recieve_time`, `accept`) VALUES
(6, 100, 18, NULL, 'mohamed taha', 'S0', '2023-05-08 19:10:57', NULL),
(7, 15, 19, NULL, 'Mohamed Tarek', 'S500', '2023-05-08 20:02:09', NULL),
(8, 102, 20, NULL, 'Mohamed Tarek', 'Street0', '2023-05-09 01:02:19', NULL),
(9, 102, 20, NULL, 'Mohamed Tarek', 'Street0', '2023-05-09 01:02:19', NULL),
(10, 102, 20, NULL, 'Mohamed Tarek', 'Street0', '2023-05-09 01:02:19', NULL),
(11, 102, 20, NULL, 'Mohamed Tarek', 'Street0', '2023-05-09 01:02:19', NULL),
(12, 102, 20, NULL, 'Mohamed Tarek', 'Street0', '2023-05-09 01:02:19', NULL),
(13, 102, 21, NULL, 'Mohamed Tarek', 'Street00', '2023-05-09 01:14:18', NULL),
(14, 102, 21, NULL, 'Mohamed Tarek', 'Street00', '2023-05-09 01:14:18', NULL),
(15, 102, 22, NULL, 'Mohamed Tarek', 'Street01', '2023-05-09 01:29:10', NULL),
(16, 102, 22, NULL, 'Mohamed Tarek', 'Street01', '2023-05-09 01:29:10', NULL),
(17, 102, 23, NULL, 'Mohamed Tarek', 'Street1', '2023-05-09 01:34:43', NULL),
(18, 102, 24, NULL, 'Mohamed Driver', 'El-tahrer', '2023-05-09 08:43:59', NULL),
(19, 102, 24, NULL, 'Mohamed Driver', 'El-tahrer', '2023-05-09 08:43:59', NULL),
(20, 102, 25, NULL, 'Mohamed Driver', 'STREET0', '2023-05-09 09:33:14', NULL),
(21, 102, 25, NULL, 'Mohamed Driver', 'STREET0', '2023-05-09 09:33:14', NULL),
(22, 102, 26, NULL, 'mohamed taha', 'Street1', '2023-05-09 12:42:50', NULL),
(23, 102, 26, NULL, 'mohamed taha', 'Street1', '2023-05-09 12:42:50', NULL),
(24, 102, 26, NULL, 'Mohamed Driver', 'Street1', '2023-05-09 12:42:50', NULL),
(25, 10, 27, NULL, 'mohamed taha', 'Street1', '2023-05-09 16:42:42', NULL),
(26, 10, 27, NULL, 'mohamed taha', 'Street1', '2023-05-09 16:42:42', NULL),
(27, 102, 28, NULL, 'mohamed taha', 'S4', '2023-05-09 19:36:42', 1),
(28, 102, 28, NULL, 'mohamed taha', 'S4', '2023-05-09 16:48:09', NULL),
(29, 102, 28, NULL, 'mohamed taha', 'S4', '2023-05-09 16:48:09', NULL),
(30, 102, 28, NULL, 'mohamed taha', 'S4', '2023-05-09 16:48:09', NULL),
(31, 102, 28, NULL, 'mohamed taha', 'S4', '2023-05-09 16:48:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `request_grocery`
--

CREATE TABLE `request_grocery` (
  `request_grocery_id` int(11) NOT NULL,
  `choose_res_meals` varchar(50) DEFAULT NULL,
  `choose_super_items` varchar(50) DEFAULT NULL,
  `passenger_location` varchar(50) NOT NULL,
  `price` double NOT NULL,
  `passenger_id` int(11) DEFAULT NULL,
  `selected` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `request_grocery`
--

INSERT INTO `request_grocery` (`request_grocery_id`, `choose_res_meals`, `choose_super_items`, `passenger_location`, `price`, `passenger_id`, `selected`) VALUES
(1, 'pizza', NULL, 'NULL', 20, NULL, NULL),
(2, 'fride chicken', NULL, 'NULL', 30, NULL, NULL),
(3, 'burger', NULL, 'NULL', 15, NULL, NULL),
(4, 'fries', NULL, 'NULL', 5, NULL, NULL),
(5, 'pepsi', NULL, 'NULL', 3, NULL, NULL),
(6, NULL, 'milk', 'NULL', 5, NULL, NULL),
(7, NULL, 'egg', 'NULL', 1, NULL, NULL),
(8, NULL, 'flour', 'NULL', 6, NULL, NULL),
(9, NULL, 'butter', 'NULL', 10, NULL, NULL),
(10, NULL, 'oil', 'NULL', 7, NULL, NULL),
(11, NULL, 'honey', 'NULL', 15, NULL, NULL),
(12, NULL, NULL, 'helwan', 0, 104, '2'),
(13, NULL, NULL, 'cairo', 0, 104, 'pizza'),
(14, NULL, NULL, 'cairo', 0, 104, 'fride chicken'),
(15, NULL, NULL, 'cairo', 0, 104, 'fride chicken'),
(16, NULL, NULL, 'cairo', 0, 104, 'fride chicken'),
(17, NULL, NULL, 'helwan', 0, 507, 'pizza'),
(18, NULL, NULL, 'helwan', 0, 507, 'pizza'),
(19, NULL, NULL, 'helwan', 0, 507, 'pizza'),
(20, NULL, NULL, 'helwan', 0, 507, 'pizza');

-- --------------------------------------------------------

--
-- Table structure for table `request_trip`
--

CREATE TABLE `request_trip` (
  `request_trip_id` int(11) NOT NULL,
  `loc_street` varchar(50) NOT NULL,
  `loc_city` varchar(50) NOT NULL,
  `dis_city` varchar(50) NOT NULL,
  `dis_street` varchar(50) NOT NULL,
  `ride_type` varchar(5) NOT NULL DEFAULT 'car',
  `num_of_passengers` int(11) NOT NULL DEFAULT 1 CHECK (`num_of_passengers` < 10),
  `est_fare` double NOT NULL DEFAULT 0,
  `start_time` timestamp NOT NULL DEFAULT curtime(),
  `end_time` timestamp NULL DEFAULT NULL,
  `passenger_rating` float NOT NULL,
  `driver_rating` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `request_trip`
--

INSERT INTO `request_trip` (`request_trip_id`, `loc_street`, `loc_city`, `dis_city`, `dis_street`, `ride_type`, `num_of_passengers`, `est_fare`, `start_time`, `end_time`, `passenger_rating`, `driver_rating`) VALUES
(1, 'aljumhuria_street', 'giza', 'giza', 'route 11', 'moto', 1, 20, '2023-04-30 07:28:54', '2023-04-30 07:40:54', 3.5, 3),
(2, 'munsha_albakarii_alharim', 'giza', 'cairo', 'Maadi_Corniche_ElNile', 'car', 4, 60, '2023-05-01 09:35:06', '2023-04-30 22:30:06', 4, 4.5),
(3, 'mallOfArabia_October', 'giza', 'giza', 'cairoUniversty', 'car', 7, 150, '2023-04-29 01:41:31', '2023-04-29 02:55:31', 4.2, 4.8),
(4, 'aldarb alahmir ', 'cairo', 'alexandria', 'Al Baraka Compound', 'car', 9, 400, '2023-04-02 10:00:31', '2023-04-02 03:30:31', 3, 4),
(5, 'helwan universty', 'cairo', 'giza', 'alhawamdia_hospital', 'moto', 2, 30, '2023-05-03 08:07:08', '2023-05-03 08:30:08', 2, 3),
(6, '', '', '', '', '', 0, 0, '2023-05-06 05:01:13', '2023-05-06 06:01:13', 0, 0),
(7, '', '', '', '', '', 0, 0, '2023-05-06 05:01:23', '2023-05-06 06:01:23', 0, 0),
(8, '', '', '', '', '', 0, 0, '2023-05-06 05:02:53', '2023-05-06 06:02:53', 0, 0),
(9, '', '', '', '', '', 0, 0, '2023-05-06 05:05:55', '2023-05-06 06:05:55', 0, 0),
(10, 'Street1', 'Giza', 'Cairo', 'Street2', 'car', 5, 50, '2023-05-06 05:08:15', '2023-05-06 06:08:15', 0, 0),
(11, 'Street4', 'Cairo', 'Helwam', 'Street5', 'moto', 2, 20, '2023-05-06 06:04:52', '2023-05-06 07:04:52', 0, 0),
(12, 'Street', 'City', 'City', 'Street', 'moto', 1, 10, '2023-05-07 04:13:28', NULL, 0, 0),
(13, 'Street66', 'City1', 'City2', 'Street55', 'moto', 1, 10, '2023-05-07 04:15:07', NULL, 0, 0),
(14, 's1', 'c1', 'c2', 's2', 'car', 2, 25, '2023-05-07 08:47:25', NULL, 0, 0),
(15, 'S4', 'C4', 'C5', 'S5', 'car', 6, 80, '2023-05-07 09:23:52', NULL, 0, 0),
(16, 'Street66', 'Giza', 'Cairo', 'Street55', 'car', 7, 60, '2023-05-08 16:58:18', NULL, 0, 0),
(17, 'S99', 'C99', 'C100', 'S100', 'moto', 2, 15, '2023-05-08 18:51:47', NULL, 0, 0),
(18, 'S0', 'C0', 'C1', 'S1', 'moto', 1, 10, '2023-05-08 19:10:57', NULL, 0, 0),
(19, 'S500', 'C500', 'C600', 'S600', 'car', 4, 40, '2023-05-08 20:02:09', NULL, 0, 0),
(20, 'Street0', 'City0', 'City1', 'Street1', 'car', 4, 40, '2023-05-09 01:02:19', NULL, 0, 0),
(21, 'Street00', 'City00', 'City11', 'Street11', 'car', 4, 40, '2023-05-09 01:14:18', NULL, 0, 0),
(22, 'Street01', 'City01', 'City10', 'Street10', 'car', 4, 40, '2023-05-09 01:29:10', NULL, 0, 0),
(23, 'Street1', 'Giza', 'Helwam', 'Street2', 'car', 4, 40, '2023-05-09 01:34:43', NULL, 0, 0),
(24, 'El-tahrer', 'Cairo', 'Helwam', 'Helwan Universty', 'car', 4, 35, '2023-05-09 08:43:59', NULL, 0, 0),
(25, 'STREET0', 'GIZA', 'CAIRO', 'STREET1', 'car', 4, 35, '2023-05-09 09:33:14', NULL, 0, 0),
(26, 'Street1', 'Giza', 'Helwam', 'Street2', 'car', 4, 50, '2023-05-09 12:42:50', NULL, 0, 0),
(27, 'Street1', 'Giza', 'Helwam', 'Street2', 'moto', 1, 15, '2023-05-09 16:42:42', NULL, 0, 0),
(28, 'S4', 'C4', 'C5', 'S5', 'car', 3, 30, '2023-05-09 16:48:09', NULL, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `plate_num` int(11) NOT NULL,
  `color` varchar(10) NOT NULL,
  `car` tinyint(1) DEFAULT NULL,
  `moto` tinyint(1) DEFAULT NULL,
  `model` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`plate_num`, `color`, `car`, `moto`, `model`, `capacity`) VALUES
(102, 'black', 1, 0, 'Toyota', 7),
(103, 'red', 1, 0, 'Suzuki', 9),
(105, 'black', 0, 1, 'Victor 441', 2),
(123, 'red', 1, 0, 'BMW', 4),
(456, 'blue', 0, 1, 'boxer', 2),
(777, 'Black', 1, 0, 'BMW', 4),
(789, 'white', 1, 0, 'Chevrolet', 4),
(20210800, 'Red', 1, 0, 'BMW', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cancels`
--
ALTER TABLE `cancels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cancels_driver_id_fk` (`driver_id`),
  ADD KEY `cancels_passenger_id_fk` (`passenger_id`),
  ADD KEY `cancels_request_trip_id_fk` (`request_trip_id`),
  ADD KEY `cancels_request_grocery_id_fk` (`request_grocery_id`);

--
-- Indexes for table `card`
--
ALTER TABLE `card`
  ADD PRIMARY KEY (`card_num`);

--
-- Indexes for table `driver`
--
ALTER TABLE `driver`
  ADD PRIMARY KEY (`driver_id`),
  ADD KEY `plate_num` (`plate_num`);

--
-- Indexes for table `passenger`
--
ALTER TABLE `passenger`
  ADD PRIMARY KEY (`User_id`),
  ADD KEY `FK_passengercard` (`card_num`);

--
-- Indexes for table `recieves`
--
ALTER TABLE `recieves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `driver_request_trip_driver_id_fk` (`driver_id`),
  ADD KEY `driver_request_trip_request_trip_id_fk` (`request_trip_id`),
  ADD KEY `driver_request_trip_request_grocery_id_fk` (`request_grocery_id`);

--
-- Indexes for table `request_grocery`
--
ALTER TABLE `request_grocery`
  ADD PRIMARY KEY (`request_grocery_id`),
  ADD KEY `passenger_id` (`passenger_id`);

--
-- Indexes for table `request_trip`
--
ALTER TABLE `request_trip`
  ADD PRIMARY KEY (`request_trip_id`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`plate_num`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cancels`
--
ALTER TABLE `cancels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `driver`
--
ALTER TABLE `driver`
  MODIFY `driver_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `passenger`
--
ALTER TABLE `passenger`
  MODIFY `User_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=510;

--
-- AUTO_INCREMENT for table `recieves`
--
ALTER TABLE `recieves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `request_grocery`
--
ALTER TABLE `request_grocery`
  MODIFY `request_grocery_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `request_trip`
--
ALTER TABLE `request_trip`
  MODIFY `request_trip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cancels`
--
ALTER TABLE `cancels`
  ADD CONSTRAINT `cancels_driver_id_fk` FOREIGN KEY (`driver_id`) REFERENCES `driver` (`driver_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cancels_passenger_id_fk` FOREIGN KEY (`passenger_id`) REFERENCES `passenger` (`User_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cancels_request_grocery_id_fk` FOREIGN KEY (`request_grocery_id`) REFERENCES `request_grocery` (`request_grocery_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cancels_request_trip_id_fk` FOREIGN KEY (`request_trip_id`) REFERENCES `request_trip` (`request_trip_id`) ON DELETE CASCADE;

--
-- Constraints for table `driver`
--
ALTER TABLE `driver`
  ADD CONSTRAINT `driver_ibfk_1` FOREIGN KEY (`plate_num`) REFERENCES `vehicle` (`plate_num`);

--
-- Constraints for table `passenger`
--
ALTER TABLE `passenger`
  ADD CONSTRAINT `FK_passengercard` FOREIGN KEY (`card_num`) REFERENCES `card` (`card_num`);

--
-- Constraints for table `recieves`
--
ALTER TABLE `recieves`
  ADD CONSTRAINT `driver_request_trip_driver_id_fk` FOREIGN KEY (`driver_id`) REFERENCES `driver` (`driver_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `driver_request_trip_request_grocery_id_fk` FOREIGN KEY (`request_grocery_id`) REFERENCES `request_grocery` (`request_grocery_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `driver_request_trip_request_trip_id_fk` FOREIGN KEY (`request_trip_id`) REFERENCES `request_trip` (`request_trip_id`) ON DELETE CASCADE;

--
-- Constraints for table `request_grocery`
--
ALTER TABLE `request_grocery`
  ADD CONSTRAINT `request_grocery_ibfk_1` FOREIGN KEY (`passenger_id`) REFERENCES `passenger` (`User_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
