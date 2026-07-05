-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 01, 2026 at 02:19 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `acadify_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `adviser_assignment_tbl`
--

CREATE TABLE `adviser_assignment_tbl` (
  `adviser_assignment_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `school_year` varchar(20) NOT NULL,
  `term` varchar(20) NOT NULL DEFAULT 'Whole Year',
  `assigned_date` datetime DEFAULT current_timestamp(),
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcement_tbl`
--

CREATE TABLE `announcement_tbl` (
  `announcement_id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `audience` enum('All','Administrators','Teachers','Parents','Students') DEFAULT 'All',
  `status` enum('Draft','Published') DEFAULT 'Published',
  `attachment_path` varchar(255) DEFAULT NULL,
  `attachment_name` varchar(255) DEFAULT NULL,
  `posted_by` int(11) DEFAULT NULL,
  `posted_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement_tbl`
--

INSERT INTO `announcement_tbl` (`announcement_id`, `title`, `message`, `audience`, `status`, `attachment_path`, `attachment_name`, `posted_by`, `posted_date`) VALUES
(1, 'Welcome', 'Welcome to Acadify System!', 'All', 'Published', NULL, NULL, 1, '2026-03-17 17:08:54'),
(2, 'Walang pasok', 'adads', 'All', 'Published', NULL, NULL, 10, '2026-04-11 14:17:16'),
(3, 'Anime', 'one peace', 'All', 'Published', NULL, NULL, 10, '2026-04-11 14:25:52'),
(4, 'Hello', 'Kamusta', 'All', 'Published', NULL, NULL, 10, '2026-04-11 14:44:29'),
(5, 'Malamig', 'Mag Kumot', 'All', 'Published', 'writable/uploads/announcements/20260411071001_1000_F_673786758_oRDkpVdJfe7c2JVN1BvqGx6WdaqKg2O8.jpg', '1000_F_673786758_oRDkpVdJfe7c2JVN1BvqGx6WdaqKg2O8.jpg', 10, '2026-04-11 15:10:01'),
(6, 'Papasa kaya?', 'Sana!!!!', 'All', 'Published', 'writable/uploads/announcements/20260411075603_car.gif', 'car.gif', 10, '2026-04-11 15:56:03'),
(7, 'Para Sa Guro', 'Pumunta Kayong Lahat!!!', 'Teachers', 'Published', 'writable/uploads/announcements/20260411075656_edit.jpg', 'edit.jpg', 10, '2026-04-11 15:56:56'),
(8, 'Na Isctack Pa!', 'Aray mhooo', 'Students', 'Published', NULL, NULL, 10, '2026-04-11 18:03:07'),
(9, 'Osian', 'Ligo', 'Teachers', 'Published', 'writable/uploads/announcements/20260411101544_0b7927979308fa35d1bbd315767e9078.png', '0b7927979308fa35d1bbd315767e9078.png', 10, '2026-04-11 18:15:44');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_tbl`
--

CREATE TABLE `attendance_tbl` (
  `attendance_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `schedule_id` int(11) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `status` enum('Present','Absent','Late','Excused') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_tbl`
--

INSERT INTO `attendance_tbl` (`attendance_id`, `student_id`, `schedule_id`, `attendance_date`, `status`) VALUES
(1, 1, NULL, '2026-06-10', 'Present'),
(2, 4, NULL, '2026-04-10', 'Present'),
(3, 5, NULL, '2026-04-10', 'Present'),
(4, 10, NULL, '2026-04-10', 'Present'),
(5, 11, NULL, '2026-04-10', 'Present'),
(6, 4, NULL, '2026-04-11', 'Present'),
(7, 5, NULL, '2026-04-11', 'Absent'),
(8, 10, NULL, '2026-04-11', 'Present'),
(9, 11, NULL, '2026-04-11', 'Late');

-- --------------------------------------------------------

--
-- Table structure for table `books_reservation_tbl`
--

CREATE TABLE `books_reservation_tbl` (
  `reservation_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `reservation_date` date DEFAULT NULL,
  `status` enum('Pending','Approved','Released') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books_reservation_tbl`
--

INSERT INTO `books_reservation_tbl` (`reservation_id`, `student_id`, `reservation_date`, `status`) VALUES
(1, 1, '2026-06-05', 'Approved'),
(2, 13, '2026-04-11', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `books_tbl`
--

CREATE TABLE `books_tbl` (
  `book_id` int(11) NOT NULL,
  `book_title` varchar(150) DEFAULT NULL,
  `category` enum('Major','Minor') DEFAULT NULL,
  `grade_level_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books_tbl`
--

INSERT INTO `books_tbl` (`book_id`, `book_title`, `category`, `grade_level_id`, `price`, `stock`) VALUES
(1, 'Math Book Grade 1', 'Major', 1, 150.00, 50),
(2, 'Tech', 'Major', 2, 300.00, 15),
(3, 'tagalog', 'Major', 3, 400.00, 6);

-- --------------------------------------------------------

--
-- Table structure for table `books_transaction_history_tbl`
--

CREATE TABLE `books_transaction_history_tbl` (
  `transaction_id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `performed_by` int(11) DEFAULT NULL,
  `action_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books_transaction_history_tbl`
--

INSERT INTO `books_transaction_history_tbl` (`transaction_id`, `reservation_id`, `action`, `performed_by`, `action_date`) VALUES
(1, 1, 'Approved Reservation', 1, '2026-03-17 17:08:54'),
(2, 1, 'Reservation approved.', 1, '2026-04-10 15:14:19');

-- --------------------------------------------------------

--
-- Table structure for table `book_reservation_items_tbl`
--

CREATE TABLE `book_reservation_items_tbl` (
  `item_id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_reservation_items_tbl`
--

INSERT INTO `book_reservation_items_tbl` (`item_id`, `reservation_id`, `book_id`, `quantity`) VALUES
(1, 1, 1, 2),
(2, 2, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_requirement_uploads`
--

CREATE TABLE `enrollment_requirement_uploads` (
  `upload_id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `requirement_code` enum('birth_certificate','municipal_birth_certificate','sf10','sf9','diploma','good_moral','form_138','for_grade1_ecd','for_grade1_sf9','for_grade1_sf10','for_grade1_diploma','for_grade1_birth_certificate','others') NOT NULL,
  `stored_file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_tbl`
--

CREATE TABLE `enrollment_tbl` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `grade_level_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `enrollment_status` enum('Pending','Approved','Rejected') DEFAULT NULL,
  `enrollment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_tbl`
--

INSERT INTO `enrollment_tbl` (`enrollment_id`, `student_id`, `school_year`, `grade_level_id`, `section_id`, `enrollment_status`, `enrollment_date`) VALUES
(1, 1, '2026-2027', 1, 1, 'Approved', '2026-06-01'),
(2, 2, '2026-2027', 1, 1, 'Approved', '2026-03-17'),
(3, 3, '2026-2027', 1, 1, 'Approved', '2026-03-17'),
(4, 4, '2026-2027', 1, 1, 'Approved', '2026-03-18'),
(5, 5, '2026-2027', 1, 1, 'Approved', '2026-03-18'),
(6, 6, '2026-2027', 1, 1, 'Approved', '2026-03-18'),
(7, 7, '2026-2027', 2, 2, 'Approved', '2026-03-19'),
(8, 8, '2026-2027', 1, 1, 'Approved', '2026-03-20'),
(9, 9, '2026-2027', 1, 1, 'Approved', '2026-03-30'),
(10, 10, '2026-2027', 1, 1, 'Approved', '2026-04-03'),
(11, 11, '2026-2027', 1, 1, 'Approved', '2026-04-03'),
(13, 13, '2026-2027', 2, 2, 'Approved', '2026-04-10'),
(14, 14, '2026-2027', 3, 3, 'Approved', '2026-04-11'),
(15, 15, '2026-2027', 2, 2, 'Approved', '2026-04-11'),
(16, 16, '2026-2027', 3, 3, 'Approved', '2026-04-11'),
(17, 17, '2026-2027', 2, 2, 'Approved', '2026-04-11');

-- --------------------------------------------------------

--
-- Table structure for table `grade_level_tbl`
--

CREATE TABLE `grade_level_tbl` (
  `grade_level_id` int(11) NOT NULL,
  `grade_name` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grade_level_tbl`
--

INSERT INTO `grade_level_tbl` (`grade_level_id`, `grade_name`) VALUES
(1, 'Grade 1'),
(2, 'Grade 2'),
(3, 'Grade 3'),
(4, 'Grade 4'),
(5, 'Grade 5'),
(6, 'Grade 6'),
(7, 'Grade 7'),
(9, 'Grade 8'),
(10, 'Grade 9'),
(11, 'Grade 10'),
(12, 'Grade 11'),
(13, 'Grade 12'),
(14, 'Kinder');

-- --------------------------------------------------------

--
-- Table structure for table `graduates_tbl`
--

CREATE TABLE `graduates_tbl` (
  `graduate_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `graduation_date` date DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `honors` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `graduates_tbl`
--

INSERT INTO `graduates_tbl` (`graduate_id`, `student_id`, `graduation_date`, `school_year`, `honors`) VALUES
(1, 6, '2026-03-31', '2026-2027', NULL),
(2, 3, '2026-04-02', '2026-2027', NULL),
(3, 9, '2026-04-10', '2026-2027', NULL),
(4, 16, '2026-04-11', '2026-2027', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `guardians_tbl`
--

CREATE TABLE `guardians_tbl` (
  `guardian_id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `mname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `guardian_type` enum('Father','Mother','Guardian') NOT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-03-20-000001', 'App\\Database\\Migrations\\CreateParentStudentMapTable', 'default', 'App', 1774017729, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reports_tbl`
--

CREATE TABLE `reports_tbl` (
  `report_id` int(11) NOT NULL,
  `grade_level_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `month` varchar(20) DEFAULT NULL,
  `total_present` int(11) DEFAULT NULL,
  `total_absent` int(11) DEFAULT NULL,
  `generated_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports_tbl`
--

INSERT INTO `reports_tbl` (`report_id`, `grade_level_id`, `section_id`, `month`, `total_present`, `total_absent`, `generated_date`) VALUES
(1, 1, 1, 'June', 20, 2, '2026-06-30');

-- --------------------------------------------------------

--
-- Table structure for table `rooms_tbl`
--

CREATE TABLE `rooms_tbl` (
  `room_id` int(11) NOT NULL,
  `room_name` varchar(50) NOT NULL,
  `building` varchar(100) DEFAULT NULL,
  `floor` varchar(20) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `status` enum('Available','Occupied','Maintenance') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms_tbl`
--

INSERT INTO `rooms_tbl` (`room_id`, `room_name`, `building`, `floor`, `capacity`, `status`) VALUES
(1, 'Room 101', 'Main Building', '1st Floor', 40, 'Available'),
(2, 'Room 102', 'Main Building', '1st Floor', 35, 'Available'),
(3, 'Lab 1', 'Science Building', '2nd Floor', 25, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_tbl`
--

CREATE TABLE `schedule_tbl` (
  `schedule_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `day_pattern` enum('MWF','TTH') DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule_tbl`
--

INSERT INTO `schedule_tbl` (`schedule_id`, `teacher_id`, `subject_id`, `section_id`, `room_id`, `day_pattern`, `start_time`, `end_time`, `status`) VALUES
(1, 1, 1, 1, NULL, 'MWF', '08:00:00', '09:00:00', 'Active'),
(2, 2, 3, 1, NULL, 'MWF', '14:22:00', '17:00:00', 'Active'),
(3, 3, 4, 3, NULL, 'MWF', '09:00:00', '12:00:00', 'Active'),
(4, 3, 5, 3, NULL, 'TTH', '02:53:00', '18:54:00', 'Active'),
(5, 2, 2, 4, 3, 'MWF', '07:30:00', '08:30:00', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `section_tbl`
--

CREATE TABLE `section_tbl` (
  `section_id` int(11) NOT NULL,
  `section_name` varchar(50) DEFAULT NULL,
  `grade_level_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `section_tbl`
--

INSERT INTO `section_tbl` (`section_id`, `section_name`, `grade_level_id`, `room_id`) VALUES
(1, 'Section c', 1, NULL),
(2, 'Section B', 2, NULL),
(3, 'Section A', 3, NULL),
(4, 'Section A', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students_card_tbl`
--

CREATE TABLE `students_card_tbl` (
  `card_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `generated_date` date DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students_card_tbl`
--

INSERT INTO `students_card_tbl` (`card_id`, `student_id`, `school_year`, `generated_date`, `file_path`) VALUES
(1, 1, '2026-2027', '2026-06-15', 'cards/student1.png');

-- --------------------------------------------------------

--
-- Table structure for table `students_grade_tbl`
--

CREATE TABLE `students_grade_tbl` (
  `grade_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `quarter` enum('1st','2nd','3rd','4th') DEFAULT NULL,
  `grade` decimal(5,2) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students_grade_tbl`
--

INSERT INTO `students_grade_tbl` (`grade_id`, `student_id`, `subject_id`, `quarter`, `grade`, `teacher_id`) VALUES
(1, 1, 1, '1st', 90.50, 1),
(2, 4, 3, '1st', 88.00, 2),
(3, 5, 3, '1st', 88.00, 2),
(4, 10, 3, '1st', 88.00, 2),
(5, 11, 3, '1st', 88.00, 2);

-- --------------------------------------------------------

--
-- Table structure for table `students_profile_tbl`
--

CREATE TABLE `students_profile_tbl` (
  `profile_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `student_type` enum('New','Old') DEFAULT NULL,
  `lrn` varchar(20) DEFAULT NULL,
  `nickname` varchar(50) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `birth_place` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `last_school_attended` varchar(150) DEFAULT NULL,
  `last_school_year` varchar(20) DEFAULT NULL,
  `general_average` decimal(5,2) DEFAULT NULL,
  `grade_level_to_enroll` int(11) DEFAULT NULL,
  `four_ps_member` enum('Yes','No') DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `enrollment_date` date DEFAULT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `father_occupation` varchar(100) DEFAULT NULL,
  `father_contact` varchar(20) DEFAULT NULL,
  `mother_name` varchar(100) DEFAULT NULL,
  `mother_occupation` varchar(100) DEFAULT NULL,
  `mother_contact` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students_profile_tbl`
--

INSERT INTO `students_profile_tbl` (`profile_id`, `student_id`, `student_type`, `lrn`, `nickname`, `birth_date`, `birth_place`, `gender`, `religion`, `address`, `last_school_attended`, `last_school_year`, `general_average`, `grade_level_to_enroll`, `four_ps_member`, `photo`, `enrollment_date`, `father_name`, `father_occupation`, `father_contact`, `mother_name`, `mother_occupation`, `mother_contact`) VALUES
(1, 1, 'New', '123456789012', NULL, '2015-05-10', NULL, 'Female', NULL, 'Calapan City', NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-01', NULL, NULL, NULL, NULL, NULL, NULL),
(2, 2, NULL, '123', 'asd', '2026-03-18', '123', 'Male', '123', '123', '123', '', 12.00, 1, 'Yes', NULL, '2026-03-17', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 3, NULL, '123', 'asd', '2026-03-19', '123', 'Male', '123', '123', '123', '0000-000', 12.00, 1, 'Yes', NULL, '2026-03-17', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 4, NULL, '123', 'asdf', '2026-03-18', 'qwe', 'Male', 'asd', 'asd', '123', '0000-000', 12.00, 1, 'Yes', 'writable/uploads/students/1773846523_ba1f5e84fd1f36b86dad.jpg', '2026-03-18', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 5, NULL, '123', 'asdf', '2026-03-17', 'qwe', 'Male', '', '123', '123', '0000-000', 12.00, 1, 'No', 'writable/uploads/students/1773846733_13734412f983cb09aadc.jpg', '2026-03-18', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 6, NULL, '121345', 'joy', '2005-03-11', 'qwe', 'Female', '', '123', '123', '0000-000', 12.00, 1, 'No', 'writable/uploads/students/1773848895_d6dbd990f0f7193b595a.jpg', '2026-03-31', NULL, NULL, NULL, NULL, NULL, NULL),
(7, 7, NULL, '121345', 'joy', '2026-03-09', 'qwe', 'Male', 'Catholic', 'Balite', '123', '0000-000', 12.00, 2, 'Yes', 'writable/uploads/students/1773903015_97ac511539b67a6ad9fd.jpg', '2026-03-19', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 8, NULL, '123456789', 'Lito', '2002-11-15', 'Calamba', 'Male', 'Catholic', 'Balite', 'CCC', '0000-0000', 73.00, 1, 'Yes', 'writable/uploads/students/1774022251_078417e67f476a5700ea.jpg', '2026-03-20', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 9, NULL, '121345', 'pedro', '2004-12-22', 'Calamba', 'Male', 'Catholic', 'Balite', 'CCC', '', 73.00, 1, 'Yes', 'writable/uploads/students/1774886272_edcadbade312c7131f66.jpg', '2026-03-30', NULL, NULL, NULL, NULL, NULL, NULL),
(10, 10, '', '123', 'Happy', '2026-03-10', 'Calamba', 'Female', 'Catholic', 'Salong', 'asdf', '0000-000', 12.00, 1, 'Yes', 'writable/uploads/students/1775197570_3a7321324c2f8661233e.jpg', '2026-04-03', NULL, NULL, NULL, NULL, NULL, NULL),
(11, 11, NULL, '123', 'asdf', '2026-03-10', 'Calamba', 'Male', 'Catholic', 'Salong', 'asdf', '0000-000', 12.00, 1, 'No', 'writable/uploads/students/1775203970_cd1bb17287fe1e40d89e.jpg', '2026-04-03', NULL, NULL, NULL, NULL, NULL, NULL),
(13, 13, NULL, '123', 'asdf', '2026-03-10', 'Calamba', 'Male', 'Catholic', 'Salong', 'asdf', '0000-000', 12.00, 2, 'Yes', 'writable/uploads/students/1775817264_376ce2f6f5f066566487.jpeg', '2026-04-10', NULL, NULL, NULL, NULL, NULL, NULL),
(14, 14, '', '0123456', 'pot', '2005-11-12', 'Sa bagong pulo', 'Female', 'Catholic', 'Calapan', 'Kalawang', '2002-2016', 87.00, 3, 'Yes', 'writable/uploads/students/1775887634_9aa65e7ca8bdd2b542d0.jpeg', '2026-04-11', NULL, NULL, NULL, NULL, NULL, NULL),
(15, 15, NULL, '0123456', 'kim', '2005-11-12', 'Sa bagong pulo', 'Female', 'Catholic', 'Calapan', 'Kalawang', '2024-2025', 78.00, 2, 'Yes', 'writable/uploads/students/1775891155_54e44c1f952671dc01a5.jpg', '2026-04-11', NULL, NULL, NULL, NULL, NULL, NULL),
(16, 16, NULL, '0123456', 'kim', '2005-11-12', 'Sa bagong pulo', 'Male', 'Catholic', 'Calapan', 'Bulalo', '2024-2025', 78.00, 3, 'Yes', 'writable/uploads/students/1775898688_16a76dfbe94744ed8d9a.jpeg', '2026-04-11', NULL, NULL, NULL, NULL, NULL, NULL),
(17, 17, NULL, '0123456', 'kim', '2005-11-12', 'Sa bagong pulo', 'Male', 'Catholic', 'Calapan', 'Bulalo', '2024-2025', 78.00, 2, NULL, 'writable/uploads/students/1775905575_fde6763325be11953524.jpg', '2026-04-11', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students_tbl`
--

CREATE TABLE `students_tbl` (
  `student_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_no` varchar(30) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `mid_name` varchar(255) NOT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `status` enum('Active','Inactive','Graduated') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students_tbl`
--

INSERT INTO `students_tbl` (`student_id`, `user_id`, `student_no`, `first_name`, `mid_name`, `last_name`, `status`) VALUES
(1, 4, '2026-001', 'Maria', 'Lopez', 'Santos', 'Active'),
(3, NULL, '2026-003', 'Irish', 'Joy', 'Caro', 'Graduated'),
(4, 6, '2026-004', 'Mizon', 'Kyle', 'Daryl', 'Active'),
(5, 7, '2026-005', 'Mizon', 'Kyle', 'Daryl', 'Active'),
(6, 8, '2026-006', 'Irish', 'A', 'Caro', 'Graduated'),
(7, 9, '2026-007', 'Mizon', 'Kyle', 'Daryl', 'Active'),
(9, 13, '2026-009', 'juan', 'dela', 'cruz', 'Graduated'),
(10, 15, '2026-010', 'Rhaingine Gail', 'Lapira', 'Junio', 'Active'),
(11, 16, '2026-011', 'Miguel', 'Dareen', 'Sanches', 'Active'),
(13, 18, '2026-013', 'SanMiguel', 'Dareen', 'Sanches', 'Active'),
(14, 19, '2026-014', 'Jhon', 'echon', 'espiritu', 'Active'),
(15, 20, '2026-015', 'KimKim', 'Carla', 'Sanieres', 'Active'),
(16, 21, '2026-016', 'Carlo', 'Carla', 'Sitaw', 'Graduated'),
(17, 24, '2026-017', 'Abao', 'Carla', 'Sitaw', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `student_credentials_tbl`
--

CREATE TABLE `student_credentials_tbl` (
  `credential_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `birth_certificate` tinyint(1) DEFAULT 0,
  `municipal_birth_certificate` tinyint(1) DEFAULT 0,
  `sf10` tinyint(1) DEFAULT 0,
  `sf9` tinyint(1) DEFAULT 0,
  `diploma` tinyint(1) DEFAULT 0,
  `good_moral` tinyint(1) DEFAULT 0,
  `form_138` tinyint(1) DEFAULT 0,
  `for_grade1_ecd` tinyint(1) DEFAULT 0,
  `for_grade1_sf9` tinyint(1) DEFAULT 0,
  `for_grade1_sf10` tinyint(1) DEFAULT 0,
  `for_grade1_diploma` tinyint(1) DEFAULT 0,
  `for_grade1_birth_certificate` tinyint(1) DEFAULT 0,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_credentials_tbl`
--

INSERT INTO `student_credentials_tbl` (`credential_id`, `student_id`, `birth_certificate`, `municipal_birth_certificate`, `sf10`, `sf9`, `diploma`, `good_moral`, `form_138`, `for_grade1_ecd`, `for_grade1_sf9`, `for_grade1_sf10`, `for_grade1_diploma`, `for_grade1_birth_certificate`, `remarks`) VALUES
(1, 1, 1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, NULL),
(2, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, ''),
(3, 3, 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, ''),
(4, 4, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, ''),
(5, 5, 1, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, ''),
(6, 6, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 'qqwe'),
(7, 7, 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, ''),
(8, 8, 1, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, ''),
(9, 9, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, ''),
(10, 10, 1, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 0, ''),
(11, 11, 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, ''),
(13, 13, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, ''),
(14, 14, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, ''),
(15, 15, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, ''),
(16, 16, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, ''),
(17, 17, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `student_schedule_tbl`
--

CREATE TABLE `student_schedule_tbl` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `adviser_assignment_id` int(11) NOT NULL,
  `enrollment_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects_tbl`
--

CREATE TABLE `subjects_tbl` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) DEFAULT NULL,
  `grade_level_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects_tbl`
--

INSERT INTO `subjects_tbl` (`subject_id`, `subject_name`, `grade_level_id`) VALUES
(1, 'Mathematics', 1),
(2, 'English', 1),
(3, 'Programming', 3),
(4, 'Mapeh', 3),
(5, 'Math', 1);

-- --------------------------------------------------------

--
-- Table structure for table `teachers_tbl`
--

CREATE TABLE `teachers_tbl` (
  `teacher_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers_tbl`
--

INSERT INTO `teachers_tbl` (`teacher_id`, `user_id`, `first_name`, `last_name`, `contact_number`, `email`, `status`) VALUES
(1, 2, 'Juan', 'Dela Cruz', '09123456789', 'juan@email.com', 'Active'),
(2, 14, 'madam123', '', NULL, NULL, 'Active'),
(3, 23, 'Maritis', 'Manalo', '0988899765', '2026-014@acadify.edu.ph', 'Active'),
(4, 26, 'irish', 'caro', '', 'caro@gmail.com', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_attendance_submission_history_tbl`
--

CREATE TABLE `teacher_attendance_submission_history_tbl` (
  `history_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(10) UNSIGNED NOT NULL,
  `schedule_id` int(10) UNSIGNED NOT NULL,
  `attendance_date` date NOT NULL,
  `status` varchar(30) NOT NULL,
  `action` varchar(80) NOT NULL,
  `actor_name` varchar(120) NOT NULL DEFAULT 'Teacher',
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_attendance_submission_history_tbl`
--

INSERT INTO `teacher_attendance_submission_history_tbl` (`history_id`, `teacher_id`, `schedule_id`, `attendance_date`, `status`, `action`, `actor_name`, `remarks`, `created_at`) VALUES
(1, 2, 2, '2026-04-10', 'Submitted', 'Submitted Attendance', 'Teacher', NULL, '2026-04-11 06:13:58'),
(2, 2, 2, '2026-04-10', 'Approved', 'Approved Attendance', 'admin123', NULL, '2026-04-11 06:14:40'),
(3, 2, 2, '2026-04-11', 'Submitted', 'Submitted Attendance', 'Teacher', NULL, '2026-04-11 09:21:08');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_attendance_submission_tbl`
--

CREATE TABLE `teacher_attendance_submission_tbl` (
  `submission_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(10) UNSIGNED NOT NULL,
  `schedule_id` int(10) UNSIGNED NOT NULL,
  `attendance_date` date NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Draft',
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_attendance_submission_tbl`
--

INSERT INTO `teacher_attendance_submission_tbl` (`submission_id`, `teacher_id`, `schedule_id`, `attendance_date`, `status`, `updated_at`) VALUES
(1, 2, 2, '2026-04-10', 'Submitted', '2026-04-11 06:14:40'),
(2, 2, 2, '2026-04-11', 'Submitted', '2026-04-11 09:21:08');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_grade_submission_history_tbl`
--

CREATE TABLE `teacher_grade_submission_history_tbl` (
  `history_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(10) UNSIGNED NOT NULL,
  `schedule_id` int(10) UNSIGNED NOT NULL,
  `quarter` varchar(20) NOT NULL,
  `status` varchar(30) NOT NULL,
  `action` varchar(60) NOT NULL,
  `actor_name` varchar(120) NOT NULL DEFAULT 'Teacher',
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_grade_submission_tbl`
--

CREATE TABLE `teacher_grade_submission_tbl` (
  `submission_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(10) UNSIGNED NOT NULL,
  `schedule_id` int(10) UNSIGNED NOT NULL,
  `quarter` varchar(20) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Draft',
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_grade_submission_tbl`
--

INSERT INTO `teacher_grade_submission_tbl` (`submission_id`, `teacher_id`, `schedule_id`, `quarter`, `status`, `updated_at`) VALUES
(1, 2, 7, 'Q1', 'Submitted', '2026-04-10 22:27:40');

-- --------------------------------------------------------

--
-- Table structure for table `users_tbl`
--

CREATE TABLE `users_tbl` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Administrator','Teacher','Parent','Student') NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_tbl`
--

INSERT INTO `users_tbl` (`user_id`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'admin1', '$2y$12$b89R5vE5R7MVulSi.uj9KuvvoSyVVvR.wTgcdMri5fu4kEccvIiyG', 'Administrator', 'Active', '2026-03-17 09:08:53'),
(2, 'teacher1', 'teach123', 'Teacher', 'Active', '2026-03-17 09:08:53'),
(3, 'parent1', 'parent123', 'Parent', 'Active', '2026-03-17 09:08:53'),
(4, 'student1', 'stud123', 'Student', 'Active', '2026-03-17 09:08:53'),
(5, 'kyle123', '$2y$10$rY15kHDudKEFsOAdMyZU/OIDgiVH07EXOK/ratbGfKb68s5rZc7m6', 'Student', 'Active', '2026-03-18 13:49:33'),
(6, '2026-004@acadify.edu.ph', '123456789', 'Student', 'Active', '2026-03-18 15:08:43'),
(7, '2026-005@acadify.edu.ph', '$2y$10$q9kqDrCFL7FA1oSWof3gZO.xGAz7bDv7IrA57Gv4vIMIMH6sfkwn6', 'Student', 'Active', '2026-03-18 15:12:13'),
(8, '2026-006@acadify.edu.ph', '$2y$10$KSOfo5091MGwFboy0ApTwu9h8p5Y7.8xn4RVHfiw.u..tmPI/QlEC', 'Student', 'Active', '2026-03-18 15:48:15'),
(9, '2026-007@acadify.edu.ph', '$2y$10$ZlqeTFkpzZ3eP2X4q1gttuyZMj8lUv78rOw1Z8Hwa3ubzGT2IugVa', 'Student', 'Active', '2026-03-19 06:50:15'),
(10, 'admin123', '$2y$10$xdkEVdXcXpT2Oe1n2bhDuOQzU1UIOmwli4GE/2p7N9OXmwPp6zvJ6', 'Administrator', 'Active', '2026-03-20 13:21:50'),
(11, 'irish1', '$2y$10$n.w42sfRwqSSmPxx1otkEOv6Ega25m4GMMxygQC1tQUOhCm2PVy4u', 'Student', 'Active', '2026-03-20 13:26:52'),
(12, '2026-008@acadify.edu.ph', '$2y$10$7nYwp9b0AmUP5mVKwQbIi.o9XhSTgd6NDRJLRJrXa9UXIoPNuIriO', 'Student', 'Active', '2026-03-20 15:57:31'),
(13, '2026-009@acadify.edu.ph', '$2y$10$z3TVN4JuxEUbdRGFqO66OOC0JD2y4pLJPFEZPpd2tXqGAxLYNbbnq', 'Student', 'Active', '2026-03-30 15:57:52'),
(14, 'madam123', '$2y$12$cfQ64sHo95mDwBsboDH.1.bl4b/QSFOdcwUoSYO8xICtT9z7lds6e', 'Teacher', 'Active', '2026-04-03 01:48:21'),
(15, '2026-010@acadify.edu.ph', '$2y$12$QNiBBM5tUKpcYqKoUrLSbePBqpzG/pW2L53vYZFHzccqNroAhgeWK', 'Student', 'Active', '2026-04-03 06:26:11'),
(16, '2026-011@acadify.edu.ph', '$2y$12$wY0qBHDxhD4IMOAcQBH93u6gzK9GjvUmvbJShwFtUmqYQ2QfFbJKq', 'Student', 'Active', '2026-04-03 08:12:51'),
(18, '2026-013@acadify.edu.ph', '$2y$12$/w7IARieU6R4ueajROzm1uIxil.O40JQSyXi87BWskN99I4aU5d8a', 'Student', 'Active', '2026-04-10 10:34:25'),
(19, '2026-014@acadify.edu.ph', '$2y$12$HhQsWvKxmXZmdPO6b2fk5uv2CIK0NFPLqaXzrH4bC92ptQg3mPJCe', 'Student', 'Active', '2026-04-11 06:07:14'),
(20, '2026-015@acadify.edu.ph', '$2y$12$z5XRZcbvVT.0tjF2un695OlXviXQERY7GN1phmlImng7hi8eZdhpi', 'Student', 'Active', '2026-04-11 07:05:55'),
(21, '2026-016@acadify.edu.ph', '$2y$12$hwgH5gwjbcbfKg0WR2nbnOxFRKkEeOScRjRQ6.yfLjUa9Zbe6nF5a', 'Student', 'Active', '2026-04-11 09:11:29'),
(22, 'mother123', '$2y$12$iMbKf88QSFYepdWx/ZuiH.QX.nDsSSt0c3aJi85bJkSLwoDBMMNXa', 'Parent', 'Active', '2026-04-11 09:44:26'),
(23, 'teacher123', '$2y$12$/I5DIj1h6cOvDx0EtT5sZOnWlKMBGBjBDi/EHM5ISn7lzom7Bi5vW', 'Teacher', 'Active', '2026-04-11 09:50:16'),
(24, '2026-017@acadify.edu.ph', '$2y$12$ki/yop0qMVGraSymC4m8nOGNzut92s48Nm6OpJ35h9X12MCIX98Wy', 'Student', 'Active', '2026-04-11 11:06:16'),
(26, 'irishcaro123', '$2y$10$8pdUm9fpLwZe6nem.Vd4hugAky335h6O8vHRtapPnpVXGI9XxWBxu', 'Teacher', 'Active', '2026-06-04 07:40:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adviser_assignment_tbl`
--
ALTER TABLE `adviser_assignment_tbl`
  ADD PRIMARY KEY (`adviser_assignment_id`),
  ADD UNIQUE KEY `uq_section_sy` (`section_id`,`school_year`),
  ADD KEY `fk_assignment_teacher` (`teacher_id`);

--
-- Indexes for table `announcement_tbl`
--
ALTER TABLE `announcement_tbl`
  ADD PRIMARY KEY (`announcement_id`),
  ADD KEY `posted_by` (`posted_by`);

--
-- Indexes for table `attendance_tbl`
--
ALTER TABLE `attendance_tbl`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `attendance_tbl_ibfk_schedule` (`schedule_id`);

--
-- Indexes for table `books_reservation_tbl`
--
ALTER TABLE `books_reservation_tbl`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `books_tbl`
--
ALTER TABLE `books_tbl`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `grade_level_id` (`grade_level_id`);

--
-- Indexes for table `books_transaction_history_tbl`
--
ALTER TABLE `books_transaction_history_tbl`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `performed_by` (`performed_by`);

--
-- Indexes for table `book_reservation_items_tbl`
--
ALTER TABLE `book_reservation_items_tbl`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `enrollment_requirement_uploads`
--
ALTER TABLE `enrollment_requirement_uploads`
  ADD PRIMARY KEY (`upload_id`),
  ADD KEY `idx_eru_enrollment` (`enrollment_id`),
  ADD KEY `idx_eru_requirement` (`requirement_code`),
  ADD KEY `fk_eru_uploaded_by` (`uploaded_by`);

--
-- Indexes for table `enrollment_tbl`
--
ALTER TABLE `enrollment_tbl`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `grade_level_tbl`
--
ALTER TABLE `grade_level_tbl`
  ADD PRIMARY KEY (`grade_level_id`);

--
-- Indexes for table `graduates_tbl`
--
ALTER TABLE `graduates_tbl`
  ADD PRIMARY KEY (`graduate_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `guardians_tbl`
--
ALTER TABLE `guardians_tbl`
  ADD PRIMARY KEY (`guardian_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `users_tbl_fk` (`users_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports_tbl`
--
ALTER TABLE `reports_tbl`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `grade_level_id` (`grade_level_id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `rooms_tbl`
--
ALTER TABLE `rooms_tbl`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `schedule_tbl`
--
ALTER TABLE `schedule_tbl`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `section_id` (`section_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `section_tbl`
--
ALTER TABLE `section_tbl`
  ADD PRIMARY KEY (`section_id`),
  ADD KEY `grade_level_id` (`grade_level_id`),
  ADD KEY `fk_section_room` (`room_id`);

--
-- Indexes for table `students_card_tbl`
--
ALTER TABLE `students_card_tbl`
  ADD PRIMARY KEY (`card_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students_grade_tbl`
--
ALTER TABLE `students_grade_tbl`
  ADD PRIMARY KEY (`grade_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `students_profile_tbl`
--
ALTER TABLE `students_profile_tbl`
  ADD PRIMARY KEY (`profile_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students_tbl`
--
ALTER TABLE `students_tbl`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `student_credentials_tbl`
--
ALTER TABLE `student_credentials_tbl`
  ADD PRIMARY KEY (`credential_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `student_schedule_tbl`
--
ALTER TABLE `student_schedule_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fk_adviser` (`adviser_assignment_id`),
  ADD KEY `fk_student_schedule_enrollment` (`enrollment_id`);

--
-- Indexes for table `subjects_tbl`
--
ALTER TABLE `subjects_tbl`
  ADD PRIMARY KEY (`subject_id`),
  ADD KEY `grade_level_id` (`grade_level_id`);

--
-- Indexes for table `teachers_tbl`
--
ALTER TABLE `teachers_tbl`
  ADD PRIMARY KEY (`teacher_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `teacher_attendance_submission_history_tbl`
--
ALTER TABLE `teacher_attendance_submission_history_tbl`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `idx_teacher_schedule_date` (`teacher_id`,`schedule_id`,`attendance_date`);

--
-- Indexes for table `teacher_attendance_submission_tbl`
--
ALTER TABLE `teacher_attendance_submission_tbl`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `idx_teacher_schedule_date` (`teacher_id`,`schedule_id`,`attendance_date`);

--
-- Indexes for table `teacher_grade_submission_history_tbl`
--
ALTER TABLE `teacher_grade_submission_history_tbl`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `idx_teacher_schedule_quarter` (`teacher_id`,`schedule_id`,`quarter`);

--
-- Indexes for table `teacher_grade_submission_tbl`
--
ALTER TABLE `teacher_grade_submission_tbl`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `idx_teacher_schedule_quarter` (`teacher_id`,`schedule_id`,`quarter`);

--
-- Indexes for table `users_tbl`
--
ALTER TABLE `users_tbl`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adviser_assignment_tbl`
--
ALTER TABLE `adviser_assignment_tbl`
  MODIFY `adviser_assignment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `announcement_tbl`
--
ALTER TABLE `announcement_tbl`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `attendance_tbl`
--
ALTER TABLE `attendance_tbl`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `books_reservation_tbl`
--
ALTER TABLE `books_reservation_tbl`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `books_tbl`
--
ALTER TABLE `books_tbl`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `books_transaction_history_tbl`
--
ALTER TABLE `books_transaction_history_tbl`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `book_reservation_items_tbl`
--
ALTER TABLE `book_reservation_items_tbl`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enrollment_requirement_uploads`
--
ALTER TABLE `enrollment_requirement_uploads`
  MODIFY `upload_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enrollment_tbl`
--
ALTER TABLE `enrollment_tbl`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `grade_level_tbl`
--
ALTER TABLE `grade_level_tbl`
  MODIFY `grade_level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `graduates_tbl`
--
ALTER TABLE `graduates_tbl`
  MODIFY `graduate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `guardians_tbl`
--
ALTER TABLE `guardians_tbl`
  MODIFY `guardian_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reports_tbl`
--
ALTER TABLE `reports_tbl`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rooms_tbl`
--
ALTER TABLE `rooms_tbl`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `schedule_tbl`
--
ALTER TABLE `schedule_tbl`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `section_tbl`
--
ALTER TABLE `section_tbl`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students_card_tbl`
--
ALTER TABLE `students_card_tbl`
  MODIFY `card_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students_grade_tbl`
--
ALTER TABLE `students_grade_tbl`
  MODIFY `grade_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students_profile_tbl`
--
ALTER TABLE `students_profile_tbl`
  MODIFY `profile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `students_tbl`
--
ALTER TABLE `students_tbl`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `student_credentials_tbl`
--
ALTER TABLE `student_credentials_tbl`
  MODIFY `credential_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `student_schedule_tbl`
--
ALTER TABLE `student_schedule_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects_tbl`
--
ALTER TABLE `subjects_tbl`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `teachers_tbl`
--
ALTER TABLE `teachers_tbl`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teacher_attendance_submission_history_tbl`
--
ALTER TABLE `teacher_attendance_submission_history_tbl`
  MODIFY `history_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teacher_attendance_submission_tbl`
--
ALTER TABLE `teacher_attendance_submission_tbl`
  MODIFY `submission_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teacher_grade_submission_history_tbl`
--
ALTER TABLE `teacher_grade_submission_history_tbl`
  MODIFY `history_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_grade_submission_tbl`
--
ALTER TABLE `teacher_grade_submission_tbl`
  MODIFY `submission_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users_tbl`
--
ALTER TABLE `users_tbl`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adviser_assignment_tbl`
--
ALTER TABLE `adviser_assignment_tbl`
  ADD CONSTRAINT `fk_assignment_section` FOREIGN KEY (`section_id`) REFERENCES `section_tbl` (`section_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_assignment_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers_tbl` (`teacher_id`) ON UPDATE CASCADE;

--
-- Constraints for table `announcement_tbl`
--
ALTER TABLE `announcement_tbl`
  ADD CONSTRAINT `announcement_tbl_ibfk_1` FOREIGN KEY (`posted_by`) REFERENCES `users_tbl` (`user_id`);

--
-- Constraints for table `attendance_tbl`
--
ALTER TABLE `attendance_tbl`
  ADD CONSTRAINT `attendance_tbl_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students_tbl` (`student_id`),
  ADD CONSTRAINT `attendance_tbl_ibfk_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `schedule_tbl` (`schedule_id`) ON DELETE CASCADE;

--
-- Constraints for table `books_reservation_tbl`
--
ALTER TABLE `books_reservation_tbl`
  ADD CONSTRAINT `books_reservation_tbl_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students_tbl` (`student_id`);

--
-- Constraints for table `books_tbl`
--
ALTER TABLE `books_tbl`
  ADD CONSTRAINT `books_tbl_ibfk_1` FOREIGN KEY (`grade_level_id`) REFERENCES `grade_level_tbl` (`grade_level_id`);

--
-- Constraints for table `books_transaction_history_tbl`
--
ALTER TABLE `books_transaction_history_tbl`
  ADD CONSTRAINT `books_transaction_history_tbl_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `books_reservation_tbl` (`reservation_id`),
  ADD CONSTRAINT `books_transaction_history_tbl_ibfk_2` FOREIGN KEY (`performed_by`) REFERENCES `users_tbl` (`user_id`);

--
-- Constraints for table `book_reservation_items_tbl`
--
ALTER TABLE `book_reservation_items_tbl`
  ADD CONSTRAINT `book_reservation_items_tbl_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `books_reservation_tbl` (`reservation_id`),
  ADD CONSTRAINT `book_reservation_items_tbl_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books_tbl` (`book_id`);

--
-- Constraints for table `enrollment_requirement_uploads`
--
ALTER TABLE `enrollment_requirement_uploads`
  ADD CONSTRAINT `fk_eru_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_tbl` (`enrollment_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_eru_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users_tbl` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `graduates_tbl`
--
ALTER TABLE `graduates_tbl`
  ADD CONSTRAINT `graduates_tbl_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students_tbl` (`student_id`);

--
-- Constraints for table `guardians_tbl`
--
ALTER TABLE `guardians_tbl`
  ADD CONSTRAINT `guardians_tbl_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students_tbl` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_tbl_fk` FOREIGN KEY (`users_id`) REFERENCES `users_tbl` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `schedule_tbl`
--
ALTER TABLE `schedule_tbl`
  ADD CONSTRAINT `fk_schedule_section` FOREIGN KEY (`section_id`) REFERENCES `section_tbl` (`section_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_schedule_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects_tbl` (`subject_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_schedule_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers_tbl` (`teacher_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `schedule_tbl_ibfk_room` FOREIGN KEY (`room_id`) REFERENCES `rooms_tbl` (`room_id`) ON DELETE SET NULL;

--
-- Constraints for table `section_tbl`
--
ALTER TABLE `section_tbl`
  ADD CONSTRAINT `fk_section_grade` FOREIGN KEY (`grade_level_id`) REFERENCES `grade_level_tbl` (`grade_level_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_section_room` FOREIGN KEY (`room_id`) REFERENCES `rooms_tbl` (`room_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `students_tbl`
--
ALTER TABLE `students_tbl`
  ADD CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users_tbl` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `student_schedule_tbl`
--
ALTER TABLE `student_schedule_tbl`
  ADD CONSTRAINT `fk_adviser` FOREIGN KEY (`adviser_assignment_id`) REFERENCES `adviser_assignment_tbl` (`adviser_assignment_id`),
  ADD CONSTRAINT `fk_student_schedule_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_tbl` (`enrollment_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `student_schedule_tbl_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students_tbl` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects_tbl`
--
ALTER TABLE `subjects_tbl`
  ADD CONSTRAINT `fk_subject_grade` FOREIGN KEY (`grade_level_id`) REFERENCES `grade_level_tbl` (`grade_level_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `teachers_tbl`
--
ALTER TABLE `teachers_tbl`
  ADD CONSTRAINT `fk_teachers_user` FOREIGN KEY (`user_id`) REFERENCES `users_tbl` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
