-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 06:20 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `email`, `username`, `password`) VALUES
(1, 'mohamed@gmail.com', 'mohamed1', 'moha12'),
(2, 'Ahmed@gmail.com', 'ahmed2', 'Ahmed12'),
(3, 'yahya@gmail.com', 'yahya3', 'yahya12');

-- --------------------------------------------------------

--
-- Table structure for table `answerfile`
--

CREATE TABLE `answerfile` (
  `answer_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `answer_file_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `Subject` int(11) NOT NULL,
  `Professor` int(11) NOT NULL,
  `Start_time` time NOT NULL,
  `Room` varchar(50) NOT NULL,
  `Day_of_week` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `Subject`, `Professor`, `Start_time`, `Room`, `Day_of_week`) VALUES
(27, 3, 2, '02:34:00', '1', 'Saturday'),
(43, 4, 2, '12:33:00', '12', 'Tuesday');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enroll_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`enrollment_id`, `student_id`, `course_id`, `enroll_date`) VALUES
(1, 20, 27, '2025-12-02 14:33:17'),
(2, 20, 43, '2025-12-02 15:07:06'),
(3, 19, 27, '2025-12-02 19:38:13'),
(4, 19, 43, '2025-12-02 19:38:16');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `grade_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `grade` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `level_id` int(11) NOT NULL,
  `level_no` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`level_id`, `level_no`) VALUES
(0, ' level 1'),
(1, 'level 1'),
(2, 'level 2'),
(3, 'level 3'),
(4, 'level 4');

-- --------------------------------------------------------

--
-- Table structure for table `professor`
--

CREATE TABLE `professor` (
  `professor_id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `degree` varchar(50) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `national_id` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `professor`
--

INSERT INTO `professor` (`professor_id`, `fname`, `lname`, `address`, `phone`, `degree`, `gender`, `national_id`, `date_of_birth`, `department`, `username`, `password`) VALUES
(1, 'Ahmed', 'Abdallah', '', '', 'PhD', 'Male', '29801011234567', '1975-03-15', 'Computer Science', 'ahmed.abdallah', 'ahamed123'),
(2, 'Mona', 'Hussein', '', '', 'MSc', 'Female', '29505052345678', '1982-05-22', 'Information Systems', 'mona.hussein', 'mona123'),
(3, 'Khaled', 'Mostafa', '', '', 'PhD', 'Male', '29007121234567', '1970-07-12', 'Mathematics', 'khaled.mostafa', 'khaled123'),
(4, 'Sara', 'Ali', '', '', 'MSc', 'Female', '29611222345678', '1986-11-10', 'electronics', 'sara.ali', 'sara123'),
(5, 'Youssef', 'Hassan', '', '', 'PhD', 'Male', '28803011234567', '1968-03-01', 'Software engineering', 'youssef.hassan', 'youssef123'),
(6, 'Mai', 'Ramadan', '', '', 'MSc', 'Female', '29709092345678', '1987-09-09', 'information security', 'mai.ramadan', 'mai123'),
(7, 'Omar', 'Ibrahim', '', '', 'PhD', 'Male', '28904041234567', '1969-04-04', 'Human-computer interaction', 'omar.ibrahim', 'omar123'),
(8, 'Hoda', 'Ahmed', '', '', 'MSc', 'Female', '29408082345678', '1984-08-08', 'Computer network', 'hoda.ahmed', 'hoda123'),
(9, 'Mahmoud', 'Salah', '', '', 'PhD', 'Male', '29102021234567', '1971-02-21', 'Medical image processing', 'mahmoud.salah', 'mahmoud123'),
(1153349012, 'ahmed', 'allam', 'cairo', '01153349012', 'magister', 'sada', '213123', '2025-11-11', 'sw', 'abrahime@gmail.com', 'abrahime');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `question_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `professor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`question_id`, `course_id`, `question_text`, `professor_id`) VALUES
(1, 27, 'ahmed araby', 1);

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `Student_id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Age` int(11) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Level` int(50) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`Student_id`, `Name`, `Age`, `Email`, `Phone`, `Level`, `Password`) VALUES
(1, 'Mohamed', 19, 'moha1234@hmail.com', '01008519844', 1, 'moh12345'),
(2, 'Ahmed', 20, 'Aham567@gmail.com', '01288027944', 1, 'Ahm98989'),
(3, 'Mariam', 19, 'Mariam@gmail.com', '01112324574', 2, 'mari6543'),
(4, 'mikle', 20, 'mikle@gmail.com', '01120044900', 3, 'mikel654'),
(5, 'lila', 20, 'lila@gmail.com', '01001004937', 2, 'lila0949'),
(6, 'jana', 20, 'jana345@gmail.com', '01170011100', 3, 'jana1809'),
(7, 'Moayed', 19, 'moayed12@gmail.com', '01234180914', 4, 'moayed45'),
(8, 'nada', 19, 'nada234@gmail.com', '01109776655', 4, 'nada2400'),
(9, 'gady', 19, 'gady@gmail.com', '281109', 2, '$2y$10$g'),
(11, 'kareem', 19, 'kareem@gmail.com', '28179843', 2, '$2y$10$H'),
(17, 'abrahime', 0, 'abrahime@gmail.com', 'abrahime@gmail.com', 2, '$2y$10$IUseEeglaVms3GdrbESrq.3vB.iosu6Vvbkb9oi8KDVqXYC7lms92'),
(18, 'gady', 19, 'gady@hot.com', '01153349012', 2, '$2y$10$o9jFq4nD85gQAyonCPMEbO.ihj32dy/tIwlRX6JTSemHmrPOxCjSS'),
(19, 'ahmed', 19, 'Ahmed@gmail.com', '028179843', 2, '$2y$10$XCo0xiHobQi.mMTTZnZOhukG7W8EafUP2nyRnaeEv4Y/91lI2xvcC'),
(20, 'hany', 1, 'hany@gmail.com', '3987042', 2, '$2y$10$4MXTWd5wWR7gdZzLp9p6Q.WKeC5NC9JEEI9z.6EHN1n08HqzD4d2K');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `subject_code` varchar(20) NOT NULL,
  `level` int(11) NOT NULL,
  `semester` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `subject_name`, `description`, `subject_code`, `level`, `semester`) VALUES
(1, 'AI', NULL, 'AI250', 2, 2),
(2, 'Computer Science', NULL, 'CS520', 1, 1),
(3, 'Cyber security', NULL, 'CyS200', 3, 2),
(4, 'Data analysis', NULL, 'DA500', 4, 1),
(5, 'English', NULL, 'EN2330', 1, 1),
(8, 'soft skills & freelancing', NULL, 'SFFL2', 4, 2),
(13, 'mjih', 'hello', '34re', 2, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `answerfile`
--
ALTER TABLE `answerfile`
  ADD PRIMARY KEY (`answer_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `fk_course_pro` (`Professor`),
  ADD KEY `fk_course_subj` (`Subject`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `unique_enrollment` (`student_id`,`course_id`),
  ADD KEY `fk_enrollment_course` (`course_id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`grade_id`),
  ADD KEY `fk_grade_student` (`student_id`),
  ADD KEY `fk_grade_course` (`course_id`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`level_id`);

--
-- Indexes for table `professor`
--
ALTER TABLE `professor`
  ADD PRIMARY KEY (`professor_id`),
  ADD UNIQUE KEY `password` (`password`),
  ADD UNIQUE KEY `national_id` (`national_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `fk_question_course` (`course_id`),
  ADD KEY `fk_1` (`professor_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`Student_id`),
  ADD UNIQUE KEY `Password` (`Password`),
  ADD UNIQUE KEY `Phone` (`Phone`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `fk_student_level` (`Level`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`subject_id`),
  ADD UNIQUE KEY `subject_name` (`subject_name`),
  ADD UNIQUE KEY `subject_code` (`subject_code`),
  ADD KEY `fk_subject_level` (`level`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answerfile`
--
ALTER TABLE `answerfile`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `grade_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `professor`
--
ALTER TABLE `professor`
  MODIFY `professor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1153349013;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `Student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answerfile`
--
ALTER TABLE `answerfile`
  ADD CONSTRAINT `answerfile_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`question_id`),
  ADD CONSTRAINT `answerfile_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student` (`Student_id`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_course_pro` FOREIGN KEY (`Professor`) REFERENCES `professor` (`professor_id`),
  ADD CONSTRAINT `fk_course_subj` FOREIGN KEY (`Subject`) REFERENCES `subject` (`subject_id`);

--
-- Constraints for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD CONSTRAINT `fk_enrollment_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enrollment_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`Student_id`) ON DELETE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `fk_grade_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_grade_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`Student_id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `fk_1` FOREIGN KEY (`professor_id`) REFERENCES `professor` (`professor_id`),
  ADD CONSTRAINT `fk_question_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `fk_student_level` FOREIGN KEY (`Level`) REFERENCES `level` (`level_id`);

--
-- Constraints for table `subject`
--
ALTER TABLE `subject`
  ADD CONSTRAINT `fk_subject_level` FOREIGN KEY (`level`) REFERENCES `level` (`level_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
