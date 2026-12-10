-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 01:11 PM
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
-- Database: `np03cs4a250027`
--

-- --------------------------------------------------------

--
-- Table structure for table `About`
--

CREATE TABLE `About` (
  `Title` varchar(255) NOT NULL,
  `Description` longtext NOT NULL,
  `Goals` longtext NOT NULL,
  `MainImage` varchar(255) NOT NULL,
  `SideImage` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `About`
--

INSERT INTO `About` (`Title`, `Description`, `Goals`, `MainImage`, `SideImage`) VALUES
('StudySpace', 'StudySpace is a student-focused platform designed to provide useful academic resources and support independent learning.', 'Making learning accessible, organised and engaging for every student.', '1.jfif', '2.jfif');

-- --------------------------------------------------------

--
-- Table structure for table `LearningResources`
--

CREATE TABLE `LearningResources` (
  `ID` int(11) NOT NULL,
  `CategoryLabel` varchar(255) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` longtext NOT NULL,
  `Images` varchar(255) NOT NULL,
  `AlternativeName` varchar(255) NOT NULL,
  `BeginnerCourses` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearningResources`
--

INSERT INTO `LearningResources` (`ID`, `CategoryLabel`, `Title`, `Description`, `Images`, `AlternativeName`, `BeginnerCourses`) VALUES
(1, 'Programming', 'Web Development', 'Learn HTML, CSS and JavaScript', '3.jfif', 'Types of coding in the background', 'Beginner'),
(2, 'Database', 'Database Systems', 'Understand databases, SQL queries and data management.', '4.jfif', 'Database icon', 'Beginner'),
(3, 'Technology', 'Artificial Intelligence', 'Explore AI concepts and machine learning.', '5.webp', 'Icons related to AI', 'Intermediate'),
(4, 'Security', 'Cyber Security', 'Learn about online safety and information security.', '6.jfif', 'Security icon', 'Intermediate'),
(5, 'Design', 'UI/UX Design', 'Discover user experience principles and interface design.', '7.jfif', 'UI/UX Design icon', 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Modules`
--

CREATE TABLE `Modules` (
  `module_id` int(11) NOT NULL,
  `module_name` varchar(150) NOT NULL,
  `learning_resource_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Modules`
--

INSERT INTO `Modules` (`module_id`, `module_name`, `learning_resource_id`) VALUES
(1, 'HTML Fundamentals', 1),
(2, 'CSS and Responsive Design', 1),
(3, 'JavaScript Basics', 1),
(4, 'Database Fundamentals', 2),
(5, 'SQL Fundamentals', 2),
(6, 'Database Design', 2),
(7, 'Python for AI', 3),
(8, 'Introduction to Machine Learning', 3),
(9, 'Generative AI and LLMs', 3),
(10, 'Introduction to Cyber Security', 4),
(11, 'Network Security', 4),
(12, 'Cryptography Fundamentals', 4),
(13, 'UI/UX Design Principles', 5),
(14, 'Wireframing', 5),
(15, 'Prototyping with Figma', 5);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `ResourceDetail`
-- (See below for the actual view)
--
CREATE TABLE `ResourceDetail` (
`ID` int(11)
,`CourseName` varchar(255)
,`ModuleName` varchar(150)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `ResourceDetails`
-- (See below for the actual view)
--
CREATE TABLE `ResourceDetails` (
`id` int(11)
,`AlternativeName` varchar(255)
,`BeginnerCourses` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_CustomerOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_CustomerOrders` (
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_filter`
-- (See below for the actual view)
--
CREATE TABLE `vw_filter` (
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `LearningResources`
--
ALTER TABLE `LearningResources`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `Modules`
--
ALTER TABLE `Modules`
  ADD PRIMARY KEY (`module_id`),
  ADD KEY `learning_resource_id` (`learning_resource_id`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Modules`
--
ALTER TABLE `Modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

-- --------------------------------------------------------

--
-- Structure for view `ResourceDetail`
--
DROP TABLE IF EXISTS `ResourceDetail`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250027`@`localhost` SQL SECURITY DEFINER VIEW `ResourceDetail`  AS SELECT `LearningResources`.`ID` AS `ID`, `LearningResources`.`Title` AS `CourseName`, `Modules`.`module_name` AS `ModuleName` FROM (`LearningResources` join `Modules` on(`LearningResources`.`ID` = `Modules`.`learning_resource_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `ResourceDetails`
--
DROP TABLE IF EXISTS `ResourceDetails`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250027`@`localhost` SQL SECURITY DEFINER VIEW `ResourceDetails`  AS SELECT `LearningResources`.`ID` AS `id`, `LearningResources`.`AlternativeName` AS `AlternativeName`, `LearningResources`.`BeginnerCourses` AS `BeginnerCourses` FROM `LearningResources` ;

-- --------------------------------------------------------

--
-- Structure for view `vw_CustomerOrders`
--
DROP TABLE IF EXISTS `vw_CustomerOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250027`@`localhost` SQL SECURITY DEFINER VIEW `vw_CustomerOrders`  AS SELECT `c`.`CustomerName` AS `Customer`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName` FROM ((`Customer_info` `c` join `Orders` `o` on(`c`.`CustomerID` = `o`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_filter`
--
DROP TABLE IF EXISTS `vw_filter`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250027`@`localhost` SQL SECURITY DEFINER VIEW `vw_filter`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customer_info` `c` join `Orders` `o` on(`c`.`CustomerID` = `o`.`CustomerID`)) join `Products` `p` on(`o`.`ProductID` = `p`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Modules`
--
ALTER TABLE `Modules`
  ADD CONSTRAINT `Modules_ibfk_1` FOREIGN KEY (`learning_resource_id`) REFERENCES `LearningResources` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
