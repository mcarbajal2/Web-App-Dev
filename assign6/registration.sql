-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 30, 2026 at 07:57 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `CourseOffering`
--

CREATE TABLE `CourseOffering` (
  `CRN` int(5) NOT NULL,
  `Subject` varchar(4) NOT NULL,
  `CourseNo` int(4) NOT NULL,
  `SecNo` int(2) NOT NULL,
  `ClassTime` varchar(25) DEFAULT NULL,
  `Instructor` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `CourseOffering`
--

INSERT INTO `CourseOffering` (`CRN`, `Subject`, `CourseNo`, `SecNo`, `ClassTime`, `Instructor`) VALUES
(83015, 'ITFN', 4433, 1, 'W 6:30 PM - 7:45 PM', 'S. Bai'),
(83218, 'ITFN', 4154, 90, NULL, 'S. Akhtar'),
(83370, 'CSCI', 6433, 1, 'T 3:35 PM - 4:50 PM', 'S. Bai'),
(83859, 'CSCI', 2210, 90, NULL, 'M. Rahman'),
(85510, 'CSCI', 6433, 90, 'W 5:00 PM - 6:15 PM', 'K. Nguyen'),
(86001, 'CSCI', 1301, 1, 'M W 1:00 PM - 2:15 PM', 'J. Qu'),
(86002, 'CSCI', 1302, 2, 'T R 2:10 PM - 3:25 PM', 'K. Nguyen'),
(86003, 'CSCI', 3300, 1, 'M W 3:00 PM - 4:15 PM', 'J. Qu'),
(86004, 'ITFN', 1101, 90, NULL, 'S. Akhtar'),
(86005, 'ITFN', 2214, 1, 'F 10:00 AM - 12:50 PM', 'S. Bai');

-- --------------------------------------------------------

--
-- Table structure for table `StudentEnroll`
--

CREATE TABLE `StudentEnroll` (
  `SID` int(3) NOT NULL,
  `CRN` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `StudentEnroll`
--

INSERT INTO `StudentEnroll` (`SID`, `CRN`) VALUES
(1, 83015),
(110, 85510),
(121, 83218),
(121, 85510),
(213, 86005),
(233, 83015),
(233, 83218),
(233, 83370),
(233, 83859),
(233, 85510),
(301, 86001),
(301, 86002),
(302, 86001),
(303, 86003),
(304, 86004),
(304, 86005),
(305, 86002),
(305, 86003);

-- --------------------------------------------------------

--
-- Table structure for table `Students`
--

CREATE TABLE `Students` (
  `SID` int(3) NOT NULL,
  `firstName` varchar(150) NOT NULL,
  `lastName` varchar(150) NOT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Phone` varchar(150) DEFAULT NULL,
  `Address` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Students`
--

INSERT INTO `Students` (`SID`, `firstName`, `lastName`, `Email`, `Phone`, `Address`) VALUES
(1, 'Bunnie', 'Kelly', 'bk@gmail.com', '567-345-2234', '3 Avenue, Morrow, GA 30260'),
(110, 'Travis', 'Lee', 'tl@gmail.com', '333-456-2345', '123 Street, Morrow, GA 30260'),
(121, 'Ted', 'Lasso', 'tl@yahoo.com', '363-456-2346', '456 Street, Atlanta, GA 30260'),
(213, 'Mary', 'Johnson', 'mj@gmail.com', '363-456-2345', '123 Street, Atlanta, GA 30260'),
(233, 'David', 'Lee', 'dl@gmail.com', '333-456-2345', '123 Street, Morrow, GA 30260'),
(301, 'Alice', 'Smith', 'as@gmail.com', '111-222-3333', '789 Road, Morrow, GA 30260'),
(302, 'Bob', 'Jones', 'bj@yahoo.com', '222-333-4444', '101 Blvd, Atlanta, GA 30260'),
(303, 'Charlie', 'Brown', 'cb@gmail.com', '333-444-5555', '202 Lane, Morrow, GA 30260'),
(304, 'Diana', 'Prince', 'dp@gmail.com', '444-555-6666', '303 Way, Atlanta, GA 30260'),
(305, 'Evan', 'Wright', 'ew@yahoo.com', '555-666-7777', '404 Court, Morrow, GA 30260');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CourseOffering`
--
ALTER TABLE `CourseOffering`
  ADD PRIMARY KEY (`CRN`);

--
-- Indexes for table `StudentEnroll`
--
ALTER TABLE `StudentEnroll`
  ADD PRIMARY KEY (`SID`,`CRN`);

--
-- Indexes for table `Students`
--
ALTER TABLE `Students`
  ADD PRIMARY KEY (`SID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
