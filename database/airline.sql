-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2023 at 10:27 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `airline`
--

-- --------------------------------------------------------

--
-- Table structure for table `cargo_location`
--

CREATE TABLE `cargo_location` (
  `awb_number` varchar(15) NOT NULL,
  `current_location` varchar(15) DEFAULT NULL,
  `pickup_location` varchar(15) DEFAULT NULL,
  `delivery_location` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cargo_location`
--

INSERT INTO `cargo_location` (`awb_number`, `current_location`, `pickup_location`, `delivery_location`) VALUES
('AMD-567-CND-901', 'JAIPUR', 'AHMEDABAD', 'CHANDIGARH'),
('ASM-678-HYD-123', 'DELHI', 'ASSAM', 'HYDERABAD'),
('BAL-234-MUM-567', 'CHANDRAPUR', 'BANGALORE', 'MUMBAI'),
('DEH-890-GOA-678', 'MUMBAI', 'DEHRADUN', 'GOA'),
('DEL-123-CHE-567', 'HYDERBAD', 'DELHI', 'CHENNAI'),
('HYD-678-PUN-123', 'NAGPUR', 'HYDERABAD', 'PUNE'),
('JAI-789-LUC-234', 'JABALPUR', 'JAIPUR', 'LUCKNOW'),
('KOC-123-BAL-345', 'CHENNAI', 'KOCHI', 'BANGALORE'),
('KOL-456-GUW-890', 'GUWAHATI', 'KOLKATA', 'GUWAHATI'),
('PUN-901-NAG-345', 'NAGPUR', 'PUNE', 'NAGPUR');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cargo_location`
--
ALTER TABLE `cargo_location`
  ADD PRIMARY KEY (`awb_number`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
