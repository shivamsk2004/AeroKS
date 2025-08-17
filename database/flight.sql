-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2023 at 01:47 PM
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
-- Table structure for table `flight`
--

CREATE TABLE `flight` (
  `flight_name` varchar(15) NOT NULL,
  `tour` varchar(15) DEFAULT NULL,
  `amount` int(10) DEFAULT NULL,
  `DATE` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `flight`
--

INSERT INTO `flight` (`flight_name`, `tour`, `amount`, `DATE`) VALUES
('DG1', 'Delhi-Goa', 15000, '23/11/11'),
('DG2', 'Delhi-Goa', 15000, '23/11/12'),
('DG3', 'Delhi-Goa', 15000, '23/11/13'),
('DG4', 'Delhi-Goa', 15000, '23/11/14'),
('DG5', 'Delhi-Goa', 15000, '23/11/15'),
('DJ1', 'Delhi-Jabalpur', 16000, '23/11/11'),
('DJ2', 'Delhi-Jabalpur', 16000, '23/11/12'),
('DJ3', 'Delhi-Jabalpur', 16000, '23/11/13'),
('DJ4', 'Delhi-Jabalpur', 16000, '23/11/14'),
('DJ5', 'Delhi-Jabalpur', 16000, '23/11/15'),
('DP1', 'Delhi-Pune', 12000, '23/11/11'),
('DP2', 'Delhi-Pune', 12000, '23/11/12'),
('DP3', 'Delhi-Pune', 12000, '23/11/13'),
('DP4', 'Delhi-Pune', 12000, '23/11/14'),
('DP5', 'Delhi-Pune', 12000, '23/11/15'),
('GD1', 'Goa-Delhi', 15000, '23/11/11'),
('GD2', 'Goa-Delhi', 15000, '23/11/12'),
('GD3', 'Goa-Delhi', 15000, '23/11/13'),
('GD4', 'Goa-Delhi', 15000, '23/11/14'),
('GD5', 'Goa-Delhi', 15000, '23/11/15'),
('GJ1', 'Goa-Jabalpur', 20000, '23/11/11'),
('GJ2', 'Goa-Jabalpur', 20000, '23/11/12'),
('GJ3', 'Goa-Jabalpur', 20000, '23/11/13'),
('GJ4', 'Goa-Jabalpur', 20000, '23/11/14'),
('GJ5', 'Goa-Jabalpur', 20000, '23/11/15'),
('GP1', 'Goa-Pune', 7000, '23/11/11'),
('GP2', 'Goa-Pune', 7000, '23/11/12'),
('GP3', 'Goa-Pune', 7000, '23/11/13'),
('GP4', 'Goa-Pune', 7000, '23/11/14'),
('GP5', 'Goa-Pune', 7000, '23/11/15'),
('JD1', 'Jabalpur-Delhi', 16000, '23/11/11'),
('JD2', 'Jabalpur-Delhi', 16000, '23/11/12'),
('JD3', 'Jabalpur-Delhi', 16000, '23/11/13'),
('JD4', 'Jabalpur-Delhi', 16000, '23/11/14'),
('JD5', 'Jabalpur-Delhi', 16000, '23/11/15'),
('JG1', 'Jabalpur-Goa', 20000, '23/11/11'),
('JG2', 'Jabalpur-Goa', 20000, '23/11/12'),
('JG3', 'Jabalpur-Goa', 20000, '23/11/13'),
('JG4', 'Jabalpur-Goa', 20000, '23/11/14'),
('JG5', 'Jabalpur-Goa', 20000, '23/11/15'),
('JP1', 'Jabalpur-Pune', 14000, '23/11/11'),
('JP2', 'Jabalpur-Pune', 14000, '23/11/12'),
('JP3', 'Jabalpur-Pune', 14000, '23/11/13'),
('JP4', 'Jabalpur-Pune', 14000, '23/11/14'),
('JP5', 'Jabalpur-Pune', 14000, '23/11/15'),
('PD1', 'Pune-Delhi', 12000, '23/11/11'),
('PD2', 'Pune-Delhi', 12000, '23/11/12'),
('PD3', 'Pune-Delhi', 12000, '23/11/13'),
('PD4', 'Pune-Delhi', 12000, '23/11/14'),
('PD5', 'Pune-Delhi', 12000, '23/11/15'),
('PG1', 'Pune-Goa', 7000, '23/11/11'),
('PG2', 'Pune-Goa', 7000, '23/11/12'),
('PG3', 'Pune-Goa', 7000, '23/11/13'),
('PG4', 'Pune-Goa', 7000, '23/11/14'),
('PG5', 'Pune-Goa', 7000, '23/11/15'),
('PJ1', 'Pune-Jabalpur', 14000, '23/11/11'),
('PJ2', 'Pune-Jabalpur', 14000, '23/11/12'),
('PJ3', 'Pune-Jabalpur', 14000, '23/11/13'),
('PJ4', 'Pune-Jabalpur', 14000, '23/11/14'),
('PJ5', 'Pune-Jabalpur', 14000, '23/11/15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `flight`
--
ALTER TABLE `flight`
  ADD PRIMARY KEY (`flight_name`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
