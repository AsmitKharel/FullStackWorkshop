-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 03:01 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250153`
--

-- --------------------------------------------------------

--
-- Table structure for table `Category`
--

CREATE TABLE `Category` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Category`
--

INSERT INTO `Category` (`CategoryID`, `CategoryName`) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(250) NOT NULL,
  `Description` text DEFAULT NULL,
  `Duration` varchar(50) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CourseName`, `Description`, `Duration`, `CategoryID`) VALUES
(1, 'Machine Learning', 'Discover how computers identify patterns, analyse data, and make predictions.', '4 weeks', 2),
(2, 'Object Oriented Programming', 'Learn classes, objects, inheritance, polymorphism, and encapsulation.', '3 weeks', 1),
(3, 'Web Development', 'Learn HTML, CSS, and JavaScript while building responsive websites.', '6 weeks', 1),
(4, 'Database Management', 'Explore relational databases, SQL queries, and database design.', '4 weeks', 1),
(5, 'Artificial Intelligence', 'Explore AI applications, neural networks, and intelligent systems.', '5 weeks', 3),
(6, 'Cybersecurity Fundamentals', 'Learn encryption, network security, and common cyber threats.', '3 weeks', 1),
(7, 'Cloud Computing', 'Discover cloud infrastructure, virtual machines, and storage services.', '4 weeks', 2),
(8, 'Data Science and Analytics', 'Learn Python, data visualisation, statistics, Pandas, and NumPy.', '5 weeks', 2);

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResources`
-- (See below for the actual view)
--
CREATE TABLE `CourseResources` (
`CourseName` varchar(250)
,`Title` varchar(250)
,`Description` text
);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(250) NOT NULL,
  `Description` text DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Title`, `Description`, `CourseID`) VALUES
(1, 'Python for Beginners', 'Start learning Python, from basic to advanced.', 3),
(2, 'Web Development for Beginners', 'Learn HTML and CSS, from basic concepts to building websites.', 3),
(3, 'Database Management for Beginners', 'Learn to manage a database from scratch.', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Category`
--
ALTER TABLE `Category`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `CategoryID` (`CategoryID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

-- --------------------------------------------------------

--
-- Structure for view `CourseResources`
--
DROP TABLE IF EXISTS `CourseResources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250153`@`localhost` SQL SECURITY DEFINER VIEW `CourseResources`  AS SELECT `c`.`CourseName` AS `CourseName`, `r`.`Title` AS `Title`, `r`.`Description` AS `Description` FROM (`Course` `c` join `Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `Category` (`CategoryID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
