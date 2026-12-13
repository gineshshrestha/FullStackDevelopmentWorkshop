-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 06:11 PM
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
-- Database: `np03cs4a250192`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `duration_weeks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `level_id`, `title`, `description`, `duration_weeks`) VALUES
(1, 1, 'CyberShield Lab (Cybersecurity & Digital Defense)', 'Covers network security, encryption basics, how phishing and SQL injection attacks work, and Linux command-line fundamentals.', 6),
(2, 2, 'AlgoVisual (Data Structures & Algorithms)', 'Breaks down abstract computer science theory—like sorting algorithms, binary search trees, recursion, and Big-O notation—using visual step-by-step traces.', 8),
(3, 1, 'AI & Data Atlas (Artificial Intelligence & Machine Learning)', 'Explains how neural networks, large language models, and training datasets work in plain language, paired with AI ethics discussions.', 5),
(4, 3, 'Systems & NetHub (Operating Systems, Hardware & Networking)', 'Focuses on how computers actually work under the hood—CPU architecture, memory management, Git version control, and internet protocols.', 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_deadlines_view`
-- (See below for the actual view)
--
CREATE TABLE `course_deadlines_view` (
`course_id` int(11)
,`course_title` varchar(150)
,`level_name` varchar(50)
,`duration_weeks` int(11)
,`due_date` date
,`deadline_title` varchar(150)
);

-- --------------------------------------------------------

--
-- Table structure for table `deadlines`
--

CREATE TABLE `deadlines` (
  `deadline_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `title` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `deadlines`
--

INSERT INTO `deadlines` (`deadline_id`, `course_id`, `due_date`, `title`) VALUES
(1, 1, '2026-11-30', 'CyberShield Linux Permissions Lab'),
(2, 2, '2026-12-04', 'AlgoVisual Binary Search Tree Trace'),
(3, 3, '2026-12-14', 'AI & Data Atlas Ethics Case Study');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`level_id`, `level_name`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `fk_courses_level` (`level_id`);

--
-- Indexes for table `deadlines`
--
ALTER TABLE `deadlines`
  ADD PRIMARY KEY (`deadline_id`),
  ADD KEY `fk_deadlines_course` (`course_id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`level_id`),
  ADD UNIQUE KEY `level_name` (`level_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `deadlines`
--
ALTER TABLE `deadlines`
  MODIFY `deadline_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `course_deadlines_view`
--
DROP TABLE IF EXISTS `course_deadlines_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250192`@`localhost` SQL SECURITY DEFINER VIEW `course_deadlines_view`  AS SELECT `c`.`course_id` AS `course_id`, `c`.`title` AS `course_title`, `l`.`level_name` AS `level_name`, `c`.`duration_weeks` AS `duration_weeks`, `d`.`due_date` AS `due_date`, `d`.`title` AS `deadline_title` FROM ((`courses` `c` join `levels` `l` on(`c`.`level_id` = `l`.`level_id`)) left join `deadlines` `d` on(`c`.`course_id` = `d`.`course_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`level_id`) ON UPDATE CASCADE;

--
-- Constraints for table `deadlines`
--
ALTER TABLE `deadlines`
  ADD CONSTRAINT `fk_deadlines_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
