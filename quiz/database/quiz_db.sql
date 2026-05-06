-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 20, 2024 at 02:18 PM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quiz_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`) VALUES
(1, 'vaibhav', 'admin@gmail.com', '6355'),
(2, 'vaibhav', 'vaibhav@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
CREATE TABLE IF NOT EXISTS `courses` (
  `course_id` int NOT NULL AUTO_INCREMENT,
  `course_name` varchar(255) NOT NULL,
  PRIMARY KEY (`course_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`) VALUES
(21, 'BCOM'),
(17, 'MCA'),
(15, 'BCA');

-- --------------------------------------------------------

--
-- Table structure for table `course_category`
--

DROP TABLE IF EXISTS `course_category`;
CREATE TABLE IF NOT EXISTS `course_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_results`
--

DROP TABLE IF EXISTS `exam_results`;
CREATE TABLE IF NOT EXISTS `exam_results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_name` varchar(255) NOT NULL,
  `score` int NOT NULL,
  `total_questions` int NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `exam_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `exam_category` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=122 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `exam_results`
--

INSERT INTO `exam_results` (`id`, `student_name`, `score`, `total_questions`, `percentage`, `exam_date`, `exam_category`) VALUES
(121, 'Vaibhav', 0, 1, 0.00, '2024-03-20 14:14:33', 'BCOM - YEAR 1  - PHP'),
(120, 'Vaibhav', 0, 1, 0.00, '2024-03-20 05:19:32', 'BCOM - YEAR 1  - account'),
(119, 'Vaibhav', 1, 2, 50.00, '2024-03-19 17:31:56', 'MCA - YEAR 1 - MOBLIE TECHNOLOGY'),
(118, 'Vaibhav', 2, 2, 100.00, '2024-03-18 20:59:15', 'BCA - YEAR 3 - PHP'),
(117, 'Vaibhav', 2, 2, 100.00, '2024-03-18 20:41:11', 'BCA - YEAR 1 - C PROGRAMMING'),
(116, 'hero', 1, 1, 100.00, '2024-03-18 17:13:37', 'BCA - YEAR 3 - PHP'),
(115, 'Vaibhav', 1, 2, 50.00, '2024-03-18 17:11:52', 'BCA - YEAR 2 - PYTHON'),
(114, 'Vaibhav', 2, 2, 100.00, '2024-03-18 17:11:34', 'MCA - YEAR 2 - DATABASE MANAGEMENT SYSTEM'),
(113, 'shreya', 2, 2, 100.00, '2024-03-18 17:09:59', 'BCA - YEAR 1 - C PROGRAMMING'),
(112, 'bachi', 2, 2, 100.00, '2024-03-18 04:50:19', 'BCA - YEAR 1 - C PROGRAMMING');

-- --------------------------------------------------------

--
-- Table structure for table `exam_schedule`
--

DROP TABLE IF EXISTS `exam_schedule`;
CREATE TABLE IF NOT EXISTS `exam_schedule` (
  `schedule_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `exam_date` datetime DEFAULT NULL,
  `course_name` varchar(255) NOT NULL,
  PRIMARY KEY (`schedule_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `exam_schedule`
--

INSERT INTO `exam_schedule` (`schedule_id`, `course_id`, `category`, `exam_date`, `course_name`) VALUES
(7, 17, 'LECTURE', '2024-03-21 10:00:00', ''),
(6, 17, 'MEETING', '2024-03-20 10:00:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `feedback_id` int NOT NULL AUTO_INCREMENT,
  `recipient` varchar(50) NOT NULL,
  `feedback` text NOT NULL,
  `admin_reply` text,
  PRIMARY KEY (`feedback_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `recipient`, `feedback`, `admin_reply`) VALUES
(12, 'TEST', 'WANT MORE QUESTIONS FOR PRATICE', 'OKAY WE DO IT.'),
(14, 'vaibhav', 'nice work!!', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

DROP TABLE IF EXISTS `questions`;
CREATE TABLE IF NOT EXISTS `questions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_a` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_b` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_c` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_d` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `correct_answer` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_id` int DEFAULT NULL,
  `year_id` int DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  `course` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  KEY `year_id` (`year_id`),
  KEY `subject_id` (`subject_id`)
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`, `category`, `course_id`, `year_id`, `subject_id`, `course`) VALUES
(29, 'THE MAIN AIM OF THE FILE SYSTEM IS TO SUPPORT________', 'TRANSPARENT ACCESS TO DATA ', ' EFFICIENT ACCESS TO DATA ', 'CONSISTENT ACCESS TO DATA', ' ALL OF THE ABOVE', 'D', 'MCA - YEAR 1 - MOBLIE TECHNOLOGY', 17, 13, 15, 'MCA'),
(30, 'WHO CREATED THE FIRST DBMS?  ', 'EDGAR FRANK CODD ', 'CHARLES BACHMAN', 'CHARLES BABBAGE ', 'SHARON B. CODD', 'B', 'MCA - YEAR 2 - DATABASE MANAGEMENT SYSTEM', 17, 14, 16, 'MCA'),
(27, 'IN THE CELLULAR NETWORK, ON WHICH OF THE FOLLOWING THE CELL\'S THE SHAPE DEPENDS?', 'POLITICAL CONDITIONS', 'SOCIAL CONDITIONS ', 'ENVIRONMENT CONDITION ', 'NONE OF THE ABOVE', 'C', 'MCA - YEAR 1 - MOBLIE TECHNOLOGY', 17, 13, 15, 'MCA'),
(26, 'C IS A WHICH LEVEL LANGUAGE?', 'LOW LEVEL', 'HIGH LEVEL', 'LOW+ HIGH', 'NONE', 'B', 'BCA - YEAR 1 - C PROGRAMMING', 15, 13, 13, 'BCA'),
(25, 'WHO IS THE FATHER OF C LANGUAGE?', 'STEVE JOBS', 'JAMES GOSLING', 'DENNIS RITCHIE', 'RASMUS LERDOF', 'C', 'BCA - YEAR 1 - C PROGRAMMING', 15, 13, 13, 'BCA'),
(31, 'WHAT IS DBMS?', 'DBMS IS A COLLECTION OF QUERIES', ' DBMS IS A HIGH-LEVEL LANGUAGE', 'DBMS IS A PROGRAMMING LANGUAGE', 'DBMS STORES, MODIFIES AND RETRIEVES DATA', 'D', 'MCA - YEAR 2 - DATABASE MANAGEMENT SYSTEM', 17, 14, 16, 'MCA'),
(32, 'IS PYTHON CASE SENSITIVE WHEN DEALING WITH IDENTIFIERS? ', 'YES', 'NO', 'MACHINE DEPENDENT', 'NONE OF THE ABOVE', 'A', 'BCA - YEAR 2 - PYTHON', 15, 14, 14, 'BCA'),
(33, 'WHAT IS THE RETURN TYPE OF FUNCTION ID?', 'INT', 'FLOAT', 'BOOL', 'DICT', 'A', 'BCA - YEAR 2 - PYTHON', 15, 14, 14, 'BCA'),
(35, 'WHICH OF THE FOLLOWING METHOD CAN BE USED TO CLOSE A MYSQL DATABASE USING PHP? ', ' mysql_connect() ', 'mysql_query()', 'mysql_close()', ' none of the above', 'C', 'BCA - YEAR 3 - PHP', 15, 19, 21, 'BCA'),
(37, 'PHP STANDS FOR -', 'HYPERTEXT PREPROCESSOR', 'PRETEXT HYPERTEXT PREPROCESSOR', 'PERSONAL HOME PROCESSOR', 'NONE OF THE ABOVE', 'A', 'BCA - YEAR 3 - PHP', 15, 19, 21, 'BCA');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_registration`
--

DROP TABLE IF EXISTS `schedule_registration`;
CREATE TABLE IF NOT EXISTS `schedule_registration` (
  `registration_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `schedule_id` int DEFAULT NULL,
  `registration_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`registration_id`),
  KEY `user_id` (`user_id`),
  KEY `schedule_id` (`schedule_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `schedule_registration`
--

INSERT INTO `schedule_registration` (`registration_id`, `user_id`, `schedule_id`, `registration_date`, `name`, `email`, `category`) VALUES
(8, NULL, 7, '2024-03-18 06:16:02', 'vaibhav', 'vaibhav@gmail.com', 'LECTURE'),
(7, NULL, 6, '2024-03-18 06:15:07', 'khushi', 'khushi@gmail.com', 'MEETING'),
(6, NULL, 6, '2024-03-18 06:13:34', 'shreya', 'shreya@gmail.com', 'MEETING');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `subject_id` int NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(255) NOT NULL,
  PRIMARY KEY (`subject_id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_id`, `subject_name`) VALUES
(21, 'PHP'),
(16, 'DATABASE MANAGEMENT SYSTEM'),
(15, 'MOBLIE TECHNOLOGY'),
(14, 'PYTHON'),
(13, 'C PROGRAMMING'),
(22, 'account');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `school` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contact_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `dob`, `school`, `city`, `contact_number`, `course`) VALUES
(4, 'khushi', 'khushi@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '0004-08-25', 'naran lala', 'surat', '14875944845', NULL),
(6, 'shreya', 'shreya@gmail.com', '$2y$10$psFCxSesfFo8UjCRMNZtRu7OqMQHvvKJu2XfpQQIX54z8x58MfT3u', '2003-10-30', 'agrawal', 'surat', '7894587855', NULL),
(9, 'hero', 'hero@gmail.com', '$2y$10$ldyNvehcCaagElbAxiStk.1.iEl1ARhul1XTUAPGN1dO9qEu0cSkK', '2003-08-31', 'naran lala', 'navsari', '8958659654', NULL),
(11, 'hero', 'hero31@gmail.com', '$2y$10$ViGlpg2iosMXctq24suOLuLOksar2n1xL9TTStVeYUTC72bypgeie', '2004-08-25', 'agrawal', 'navsari', '6355775951', 'bca'),
(21, 'khushi', 'khushi8025@gmali.com', '$2y$10$as8hk3bgvUZ7x5GLqEEZ/OnO4Fs0.IfL.FOoms01TT0TnxjVkk/72', '2004-01-22', 'agrawal', 'Navsari', '635577595', 'BCA'),
(22, 'Vaibhav', 'vaibhavbk2020@gmail.com', '$2y$10$OBe4bqwLut9qANOKg0jFuuGMncXLoVY1i0kANj0FIWOHAAy2stZWm', '2024-08-31', 'agrawal', 'Navsari', '6355775951', 'BCA');

-- --------------------------------------------------------

--
-- Table structure for table `years`
--

DROP TABLE IF EXISTS `years`;
CREATE TABLE IF NOT EXISTS `years` (
  `year_id` int NOT NULL AUTO_INCREMENT,
  `year_name` varchar(255) NOT NULL,
  PRIMARY KEY (`year_id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `years`
--

INSERT INTO `years` (`year_id`, `year_name`) VALUES
(20, 'YEAR 1 '),
(19, 'YEAR 3'),
(14, 'YEAR 2'),
(13, 'YEAR 1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
