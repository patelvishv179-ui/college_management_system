-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 20, 2026 at 05:17 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_details`
--

DROP TABLE IF EXISTS `attendance_details`;
CREATE TABLE IF NOT EXISTS `attendance_details` (
  `att_detail_id` int NOT NULL AUTO_INCREMENT,
  `att_id` int DEFAULT NULL,
  `s_id` int DEFAULT NULL,
  `status` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`att_detail_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_details`
--

INSERT INTO `attendance_details` (`att_detail_id`, `att_id`, `s_id`, `status`) VALUES
(1, 1, 2, 'P'),
(2, 2, 2, 'P'),
(3, 2, 8, 'P'),
(4, 3, 3, 'P'),
(5, 3, 9, 'P'),
(6, 4, 4, 'A'),
(7, 4, 10, 'A'),
(8, 5, 6, 'P'),
(9, 6, 7, 'P'),
(10, 7, 2, 'P'),
(11, 7, 3, 'A'),
(12, 7, 9, 'P'),
(13, 8, 4, 'P'),
(14, 8, 10, 'P'),
(15, 9, 8, 'P'),
(16, 10, 2, 'P'),
(17, 10, 3, 'A'),
(18, 10, 9, 'P');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_master`
--

DROP TABLE IF EXISTS `attendance_master`;
CREATE TABLE IF NOT EXISTS `attendance_master` (
  `att_id` int NOT NULL AUTO_INCREMENT,
  `sem` int DEFAULT NULL,
  `att_date` date DEFAULT NULL,
  `FACULTY_ID` int DEFAULT NULL,
  PRIMARY KEY (`att_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_master`
--

INSERT INTO `attendance_master` (`att_id`, `sem`, `att_date`, `FACULTY_ID`) VALUES
(1, 1, '2026-05-21', 1),
(2, 1, '2026-05-23', 1),
(3, 2, '2026-05-23', 1),
(4, 3, '2026-05-23', 1),
(5, 5, '2026-05-23', 1),
(6, 6, '2026-05-23', 1),
(7, 2, '2026-05-25', 1),
(8, 3, '2026-06-12', 1),
(9, 1, '2026-06-20', 1),
(10, 2, '2026-06-20', 1);

-- --------------------------------------------------------

--
-- Table structure for table `book_details`
--

DROP TABLE IF EXISTS `book_details`;
CREATE TABLE IF NOT EXISTS `book_details` (
  `BOOK_ID` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `BOOK_NAME` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `BOOK_AUTHOR` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`BOOK_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `book_details`
--

INSERT INTO `book_details` (`BOOK_ID`, `BOOK_NAME`, `BOOK_AUTHOR`) VALUES
('B101', 'Java Programming', 'James Gosling'),
('B102', 'Database System', 'Korth'),
('B234', 'PhP', 'Vishv Patel');

-- --------------------------------------------------------

--
-- Table structure for table `clerk`
--

DROP TABLE IF EXISTS `clerk`;
CREATE TABLE IF NOT EXISTS `clerk` (
  `C_ID` int NOT NULL AUTO_INCREMENT,
  `c_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `c_password` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `C_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `C_IMAGEURL` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`C_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clerk`
--

INSERT INTO `clerk` (`C_ID`, `c_email`, `c_password`, `C_NAME`, `C_IMAGEURL`) VALUES
(1, 'clerk@gmail.com', '$2y$10$fGvuE5e/eWJYxR1mXD78RuSEwc37gyPZjEaFU/S6tXKBPHoayKvuG', 'Patel Ram', 'uploads/clerk_profile_pictures/Clerk.png');

-- --------------------------------------------------------

--
-- Table structure for table `contact_master`
--

DROP TABLE IF EXISTS `contact_master`;
CREATE TABLE IF NOT EXISTS `contact_master` (
  `C_ID` int NOT NULL AUTO_INCREMENT,
  `C_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `C_REASON` text COLLATE utf8mb4_unicode_ci,
  `C_CONTACT` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CREATED_DATE` date DEFAULT NULL,
  PRIMARY KEY (`C_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_master`
--

INSERT INTO `contact_master` (`C_ID`, `C_NAME`, `C_REASON`, `C_CONTACT`, `CREATED_DATE`) VALUES
(10, 'Patel Ram', 'Inquiry About Admission Process for B.Sc. CA & IT 2026', '9852369696', '2026-06-20');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

DROP TABLE IF EXISTS `faculty`;
CREATE TABLE IF NOT EXISTS `faculty` (
  `F_ID` int NOT NULL AUTO_INCREMENT,
  `F_EMAIL` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `F_PASSWORD` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `F_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `F_DOB` date DEFAULT NULL,
  `F_GENDER` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `F_QUALIFICATION` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `F_CONTACT` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `F_HIREDATE` date DEFAULT NULL,
  `F_IMAGEURL` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`F_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`F_ID`, `F_EMAIL`, `F_PASSWORD`, `F_NAME`, `F_DOB`, `F_GENDER`, `F_QUALIFICATION`, `F_CONTACT`, `F_HIREDATE`, `F_IMAGEURL`) VALUES
(1, 'faculty@gmail.com', '$2y$10$zsOzMDh6/3ocQ9oLZG9IROsy07/mud6rgUWOhi2AX22tabT569GU2', 'VISHV PATEL', '2003-05-07', 'Male', 'BSC IT', '9856362365', '2026-05-05', 'uploads/faculty_profile_pictures/1.jpg'),
(2, 'faculty2@gmail.com', '$2y$10$xhpFhM43.RoYJ.Y79z7mFetqLw/9GarfnKsSvLNyQKJ3uMyRW5MpS', 'RAHUL SHARMA', '1998-05-12', 'Male', 'MCA', '9876543210', '2026-05-20', 'uploads/faculty_profile_pictures/2.jpg'),
(3, 'faculty3@gmail.com', '$2y$10$d3s0OqPJs7mLrCJNpldev.P7PcBw4oXNNodb8ZNEyj8s3qstmWAW2', 'PRIYA PATEL', '2000-08-25', 'Female', 'MSC IT', '9876501234', '2026-05-22', 'uploads/faculty_profile_pictures/3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `fee_structure`
--

DROP TABLE IF EXISTS `fee_structure`;
CREATE TABLE IF NOT EXISTS `fee_structure` (
  `FEE_ID` int NOT NULL AUTO_INCREMENT,
  `FEE_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `FEE_AMOUNT` decimal(10,2) DEFAULT NULL,
  `FEE_DESCRIPTION` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`FEE_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fee_structure`
--

INSERT INTO `fee_structure` (`FEE_ID`, `FEE_NAME`, `FEE_AMOUNT`, `FEE_DESCRIPTION`) VALUES
(1, 'Tuition Fee', 5000.00, 'Semester Tuition Fee'),
(2, 'Library Fee', 1000.00, 'Library Access Fee'),
(3, 'Culture Fee', 500.00, 'University Culture Fee'),
(4, 'Gym Fee', 100.00, 'Gym Fee For Free Gym');

-- --------------------------------------------------------

--
-- Table structure for table `issued_books`
--

DROP TABLE IF EXISTS `issued_books`;
CREATE TABLE IF NOT EXISTS `issued_books` (
  `Issued_Id` int NOT NULL AUTO_INCREMENT,
  `BOOK_ID` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `S_ID` int DEFAULT NULL,
  `ISSUE_DATE` date DEFAULT NULL,
  `STATUS` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`Issued_Id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `issued_books`
--

INSERT INTO `issued_books` (`Issued_Id`, `BOOK_ID`, `S_ID`, `ISSUE_DATE`, `STATUS`) VALUES
(1, 'B101', 2, '2026-05-21', 'RETURNED'),
(2, 'B102', 2, '2026-05-23', 'RETURNED'),
(3, 'B101', 2, '2026-05-24', 'RETURNED'),
(4, 'B234', 6, '2026-05-24', 'RETURNED'),
(5, 'B101', 1, '2026-05-25', 'RETURNED'),
(6, 'B234', 5, '2026-06-20', 'ISSUED');

-- --------------------------------------------------------

--
-- Table structure for table `librarian`
--

DROP TABLE IF EXISTS `librarian`;
CREATE TABLE IF NOT EXISTS `librarian` (
  `L_ID` int NOT NULL AUTO_INCREMENT,
  `l_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `l_password` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `L_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `L_CONTACT` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `L_HIREDATE` date DEFAULT NULL,
  `L_IMAGEURL` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`L_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `librarian`
--

INSERT INTO `librarian` (`L_ID`, `l_email`, `l_password`, `L_NAME`, `L_CONTACT`, `L_HIREDATE`, `L_IMAGEURL`) VALUES
(1, 'librarian@gmail.com', '$2y$10$WftrrHaibMD7l.J2u5q9PuTystxtBoJuk7dShZYP1m3pfr8BVabOO', 'VIshvas', '9856969696', '2026-05-06', 'uploads/librarian_profile_pictures/Librarian.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `marksheet_details`
--

DROP TABLE IF EXISTS `marksheet_details`;
CREATE TABLE IF NOT EXISTS `marksheet_details` (
  `MD_ID` int NOT NULL AUTO_INCREMENT,
  `MS_ID` int DEFAULT NULL,
  `SUB_ID` int DEFAULT NULL,
  `MARKS_OBTAINED` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`MD_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `marksheet_details`
--

INSERT INTO `marksheet_details` (`MD_ID`, `MS_ID`, `SUB_ID`, `MARKS_OBTAINED`) VALUES
(1, 1, 1, 200.00),
(2, 1, 2, 100.00),
(3, 1, 3, 100.00),
(4, 1, 4, 100.00),
(5, 1, 5, 100.00),
(6, 2, 1, 98.00),
(7, 2, 2, 80.00),
(8, 2, 3, 100.00),
(9, 2, 4, 70.00),
(10, 2, 5, 80.00),
(11, 3, 1, 50.00),
(12, 3, 2, 50.00),
(13, 3, 3, 51.00),
(14, 3, 4, 50.00),
(15, 3, 5, 36.00),
(16, 4, 6, 50.00),
(17, 4, 7, 85.00),
(18, 4, 8, 29.00),
(19, 4, 9, 55.00),
(20, 4, 10, 85.00),
(21, 5, 11, 80.00),
(22, 5, 12, 80.00),
(23, 5, 13, 80.00),
(24, 5, 14, 80.00),
(25, 5, 15, 22.00),
(26, 6, 11, 50.00),
(27, 6, 12, 30.00),
(28, 6, 13, 85.00),
(29, 6, 14, 96.00),
(30, 6, 15, 55.00),
(31, 7, 26, 100.00),
(32, 7, 27, 100.00),
(33, 7, 28, 100.00),
(34, 7, 29, 100.00),
(35, 7, 30, 99.00);

-- --------------------------------------------------------

--
-- Table structure for table `marksheet_master`
--

DROP TABLE IF EXISTS `marksheet_master`;
CREATE TABLE IF NOT EXISTS `marksheet_master` (
  `MS_ID` int NOT NULL AUTO_INCREMENT,
  `S_ID` int DEFAULT NULL,
  `SEM` int DEFAULT NULL,
  `TOTAL_MARKS` decimal(10,2) DEFAULT NULL,
  `PERCENTAGE` decimal(10,2) DEFAULT NULL,
  `RESULT` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CREATED_BY` int DEFAULT NULL,
  `CREATED_DATE` date DEFAULT NULL,
  PRIMARY KEY (`MS_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `marksheet_master`
--

INSERT INTO `marksheet_master` (`MS_ID`, `S_ID`, `SEM`, `TOTAL_MARKS`, `PERCENTAGE`, `RESULT`, `CREATED_BY`, `CREATED_DATE`) VALUES
(1, 2, 1, 600.00, 120.00, 'PASS', 1, '2026-05-21'),
(2, 2, 1, 428.00, 85.60, 'PASS', 1, '2026-05-23'),
(3, 2, 1, 237.00, 47.40, 'PASS', 1, '2026-05-23'),
(4, 2, 2, 304.00, 60.80, 'PASS', 1, '2026-05-23'),
(5, 4, 3, 342.00, 68.40, 'PASS', 1, '2026-05-23'),
(6, 10, 3, 316.00, 63.20, 'PASS', 1, '2026-05-23'),
(7, 1, 6, 499.00, 99.80, 'PASS', 1, '2026-05-25');

-- --------------------------------------------------------

--
-- Table structure for table `notice_master`
--

DROP TABLE IF EXISTS `notice_master`;
CREATE TABLE IF NOT EXISTS `notice_master` (
  `NOTICE_ID` int NOT NULL AUTO_INCREMENT,
  `NOTICE_TITLE` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `NOTICE_DESC` text COLLATE utf8mb4_unicode_ci,
  `NOTICE_LINK` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `NOTICE_FILE` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CREATED_DATE` date DEFAULT NULL,
  PRIMARY KEY (`NOTICE_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notice_master`
--

INSERT INTO `notice_master` (`NOTICE_ID`, `NOTICE_TITLE`, `NOTICE_DESC`, `NOTICE_LINK`, `NOTICE_FILE`, `CREATED_DATE`) VALUES
(5, 'Event Deligation', 'Event at 10 AM 23/05/2026', 'https://www.google.com', 'uploads/notices/EVENTS.png', '2026-05-23'),
(3, 'Hackethon Announcment', 'Frontend Student Ready For Race ! Hackethon at 10 PM 24/05/2026', 'https:/www.applyhack.com', 'uploads/notices/HACKETHON.png', '2026-05-23'),
(4, 'Admission Open', 'Contact us now', 'https:/www.applyhack.com', 'uploads/notices/ADMISSION_OPEN.png', '2026-05-23');

-- --------------------------------------------------------

--
-- Table structure for table `principal`
--

DROP TABLE IF EXISTS `principal`;
CREATE TABLE IF NOT EXISTS `principal` (
  `P_ID` int NOT NULL AUTO_INCREMENT,
  `p_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `p_password` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `P_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `P_IMAGEURL` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`P_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `principal`
--

INSERT INTO `principal` (`P_ID`, `p_email`, `p_password`, `P_NAME`, `P_IMAGEURL`) VALUES
(1, 'principal@gmail.com', '$2y$10$ydOgcvUNKosPF95iYdUnHOl7p1tbRdvF4DRuG3fw/1B24VPaBDzMC', 'Patel Vishv', 'uploads/principal_profile_pictures/Principal.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `returned_books`
--

DROP TABLE IF EXISTS `returned_books`;
CREATE TABLE IF NOT EXISTS `returned_books` (
  `Return_Id` int NOT NULL AUTO_INCREMENT,
  `Issued_id` int DEFAULT NULL,
  `Return_Date` date DEFAULT NULL,
  PRIMARY KEY (`Return_Id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `returned_books`
--

INSERT INTO `returned_books` (`Return_Id`, `Issued_id`, `Return_Date`) VALUES
(1, 1, '2026-05-21'),
(2, 2, '2026-05-24'),
(3, 3, '2026-05-24'),
(4, 4, '2026-05-24'),
(5, 5, '2026-05-25');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

DROP TABLE IF EXISTS `student`;
CREATE TABLE IF NOT EXISTS `student` (
  `S_ID` int NOT NULL AUTO_INCREMENT,
  `S_EMAIL` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `S_PASSWORD` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `S_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `S_CONTACT` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `S_GENDER` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `S_DOB` date DEFAULT NULL,
  `S_ADDRESS` text COLLATE utf8mb4_unicode_ci,
  `S_SEM` int DEFAULT NULL,
  `S_IMAGEURL` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`S_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`S_ID`, `S_EMAIL`, `S_PASSWORD`, `S_NAME`, `S_CONTACT`, `S_GENDER`, `S_DOB`, `S_ADDRESS`, `S_SEM`, `S_IMAGEURL`) VALUES
(2, 'rahul1@gmail.com', '$2y$10$wGdcig.x3JHbmQBwWrCz8OBfd2DrcbNGXvAiYkJ.sJMcEwkxwG83a', 'Rahul Patel', '9876543210', 'Male', '2005-01-10', 'Ahmedabad', 2, 'uploads/student_profile_pictures/2.jpg'),
(3, 'priya2@gmail.com', '$2y$10$Qxjws6EFmULA6oyJa6GJmuzZVYwmJteZ0SwB1Kn9Soej93acKHgoW', 'Priya Shah', '9876543211', 'Female', '2004-02-15', 'Surat', 2, 'uploads/student_profile_pictures/3.jpg'),
(4, 'amit3@gmail.com', '$2y$10$xoA3rjwv3shZ/6Frru0mpO7SYtOUtFUyLMGM1j60G4CrchrGtn9/.', 'Amit Joshi', '9876543212', 'Male', '2003-03-20', 'Rajkot', 3, 'uploads/student_profile_pictures/4.jpg'),
(5, 'neha4@gmail.com', '$2y$10$GzuWv//C0F22Ig65D6eqj.lZzeCSkWkVGp.yZltEhMGr7nJsAjKfW', 'Neha Patel', '9876543213', 'Female', '2002-04-25', 'Vadodara', 4, 'uploads/student_profile_pictures/5.jpg'),
(6, 'karan5@gmail.com', '$2y$10$cBaOuTK9W7.llYHBhDkb.OrFsdySGi5tHmSH31.OLbrYZF/bZzMra', 'Karan Mehta', '9876543214', 'Male', '2001-05-12', 'Bhavnagar', 5, 'uploads/student_profile_pictures/6.jpg'),
(7, 'sneha6@gmail.com', '$2y$10$3tVvGGpc/YzpZzx3lmCh8et/FUXUen48.IL0l4OXtRmJOn3Y34Ux6', 'Sneha Trivedi', '9876543215', 'Female', '2000-06-18', 'Jamnagar', 6, 'uploads/student_profile_pictures/7.jpg'),
(8, 'vishal1@gmail.com', '$2y$10$VFNcda0cSsFy2qVtblx7ReadsqLLO1XVczFIzaiRYx1XmXyV3MAYu', 'Vishal Kumar', '9876500001', 'Male', '2005-07-11', 'Ahmedabad', 1, 'uploads/student_profile_pictures/8.jpg'),
(9, 'pooja2@gmail.com', '$2y$10$/lCCc3liEYtxA5riH5e9sOaGugs2cqH36BNHanHuC7672h83oOUGS', 'Pooja Rana', '9876500002', 'Female', '2004-08-19', 'Surat', 2, 'uploads/student_profile_pictures/9.jpg'),
(10, 'harsh3@gmail.com', '$2y$10$Cs1MQLeFTti0T16UbfX/iuK2/At2NzviiVBfud482qMph2sQEl8EK', 'Harsh Desai', '9876500003', 'Male', '2003-09-25', 'Rajkot', 3, 'uploads/student_profile_pictures/10.jpg'),
(1, 'student@gmail.com', '$2y$10$ocpYjzVfweFfOGamRn1bqOFiZ5McXgTr8dmOgMRxUc/leGX.xYWe2', 'VISHV PATEL', '9876543210', 'Male', '2003-05-07', 'Ahmedabad, Gujarat', 6, 'uploads/student_profile_pictures/1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `student_fee_details`
--

DROP TABLE IF EXISTS `student_fee_details`;
CREATE TABLE IF NOT EXISTS `student_fee_details` (
  `SFD_ID` int NOT NULL AUTO_INCREMENT,
  `sfm_id` int DEFAULT NULL,
  `fee_id` int DEFAULT NULL,
  `fee_amount` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`SFD_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_fee_details`
--

INSERT INTO `student_fee_details` (`SFD_ID`, `sfm_id`, `fee_id`, `fee_amount`) VALUES
(1, 1, 1, 5000.00),
(2, 1, 2, 1000.00),
(3, 1, 3, 120.00),
(4, 2, 1, 5000.00),
(5, 2, 2, 1000.00),
(6, 2, 3, 120.00),
(7, 3, 1, 5000.00),
(8, 3, 2, 1000.00),
(9, 3, 3, 120.00),
(10, 4, 1, 5000.00),
(11, 4, 2, 1000.00),
(12, 4, 3, 120.00),
(13, 5, 1, 5000.00),
(14, 5, 2, 1000.00),
(15, 5, 3, 500.00),
(16, 6, 1, 5000.00),
(17, 6, 2, 1000.00),
(18, 6, 3, 500.00),
(19, 7, 1, 5000.00),
(20, 7, 2, 1000.00),
(21, 7, 3, 500.00),
(22, 8, 1, 5000.00),
(23, 8, 2, 1000.00),
(24, 8, 3, 500.00),
(25, 9, 1, 5000.00),
(26, 9, 2, 1000.00),
(27, 9, 3, 500.00),
(28, 10, 1, 5000.00),
(29, 10, 2, 1000.00),
(30, 10, 3, 500.00),
(31, 11, 1, 5000.00),
(32, 11, 2, 1000.00),
(33, 11, 3, 500.00),
(34, 12, 1, 5000.00),
(35, 12, 2, 1000.00),
(36, 12, 3, 500.00),
(37, 12, 4, 100.00),
(38, 13, 1, 5000.00),
(39, 13, 2, 1000.00),
(40, 13, 3, 500.00),
(41, 13, 4, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `student_fee_master`
--

DROP TABLE IF EXISTS `student_fee_master`;
CREATE TABLE IF NOT EXISTS `student_fee_master` (
  `sfm_id` int NOT NULL AUTO_INCREMENT,
  `s_id` int DEFAULT NULL,
  `sem` int DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_mode` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `receipt_no` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`sfm_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_fee_master`
--

INSERT INTO `student_fee_master` (`sfm_id`, `s_id`, `sem`, `total_amount`, `payment_mode`, `payment_date`, `receipt_no`) VALUES
(1, 2, 1, 6120.00, 'CASH', '2026-05-21', 'RCPT1779343735'),
(2, 8, 1, 6120.00, 'ONLINE', '2026-05-21', 'RCPT1779343770'),
(3, 3, 2, 6120.00, 'CASH', '2026-05-21', 'RCPT1779343928'),
(4, 9, 2, 6120.00, 'CASH', '2026-05-21', 'RCPT1779344036'),
(5, 4, 3, 6500.00, 'CASH', '2026-05-21', 'RCPT1779347084'),
(6, 6, 5, 6500.00, 'CASH', '2026-05-21', 'RCPT1779347284'),
(7, 5, 4, 6500.00, 'CASH', '2026-05-21', 'RCPT1779347306'),
(8, 10, 3, 6500.00, 'CASH', '2026-05-21', 'RCPT1779347477'),
(10, 2, 2, 6500.00, 'CASH', '2026-05-23', 'RCPT1779511083'),
(11, 7, 6, 6500.00, 'ONLINE', '2026-05-23', 'RCPT1779513473'),
(12, 14, 1, 6600.00, 'CASH', '2026-05-23', 'RCPT1779534514');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `SUB_ID` int NOT NULL AUTO_INCREMENT,
  `SUB_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SEM` int DEFAULT NULL,
  PRIMARY KEY (`SUB_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`SUB_ID`, `SUB_NAME`, `SEM`) VALUES
(1, 'Java', 1),
(2, 'DBMS', 1),
(3, 'HTML', 1),
(4, 'CSS', 1),
(5, 'JavaScript', 1),
(6, 'Python', 2),
(7, 'C++', 2),
(8, 'Operating System', 2),
(9, 'Data Structure', 2),
(10, 'Computer Network', 2),
(11, 'PHP', 3),
(12, 'MySQL', 3),
(13, 'Laravel', 3),
(14, 'Bootstrap', 3),
(15, 'jQuery', 3),
(16, 'ReactJS', 4),
(17, 'NodeJS', 4),
(18, 'MongoDB', 4),
(19, 'ExpressJS', 4),
(20, 'API Development', 4),
(21, 'AI Basics', 5),
(22, 'Machine Learning', 5),
(23, 'Cloud Computing', 5),
(24, 'Cyber Security', 5),
(25, 'Software Testing', 5),
(26, 'Project Work', 6),
(27, 'Advanced Java', 6),
(28, 'Advanced PHP', 6),
(29, 'Data Analytics', 6),
(30, 'Mobile App Development', 6);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
