-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2024 at 07:54 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `motor`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(2000) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','instructor') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `name`, `password`, `admin_id`, `created_at`, `role`) VALUES
('admin', 'admin', '$2y$10$v3yFzi4Xt4IlV2fhdffQy./x77535zMZZyCxhjCOwNJd0l88Io98i', 1, '2024-04-12 17:25:30', 'admin'),
('ins2@gmail.com', 'shravya', '$2y$10$rXhGfmQRXjJww01VnqwueespP24Cc45phalaohGMe.Oa2UnDCgnYm', 4, '2024-04-12 20:02:18', 'instructor'),
('inst1@gmail.com', 'keerthi', '$2y$10$DnfGp4Gm/anrbWgMa/n3/OFqNyDq91D6CIJEhOWFss1.sXh9NYuQG', 5, '2024-04-12 20:18:13', 'instructor');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `course_detail` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`, `amount`, `course_detail`) VALUES
(1, 'Two wheeler', '2500', 'bike,scooter'),
(2, 'Four wheeler', '5500', 'car');

-- --------------------------------------------------------

--
-- Table structure for table `course_time`
--

CREATE TABLE `course_time` (
  `id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `from_time` varchar(25) NOT NULL,
  `to_time` varchar(25) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `course_time`
--

INSERT INTO `course_time` (`id`, `instructor_id`, `from_time`, `to_time`, `created_at`) VALUES
(1, 5, '09:00', '10:00', '2024-04-12 20:49:44'),
(2, 5, '10:00', '11:00', '2024-04-12 20:50:03'),
(3, 5, '11:00', '12:00', '2024-04-12 20:50:16'),
(4, 4, '02:00', '03:00', '2024-04-12 20:50:34'),
(5, 4, '03:00', '04:00', '2024-04-12 20:50:49'),
(6, 4, '04:00', '05:00', '2024-04-12 20:50:59');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` enum('pending','completed','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `student_id`, `amount`, `payment_date`, `payment_method`, `payment_status`) VALUES
(1, 1, '5500', '2024-04-12', 'gpay', 'completed'),
(2, 2, '2500', '2024-04-12', 'credit', 'pending'),
(3, 3, '2500', '2024-04-13', 'credit', 'pending'),
(5, 7, '1000', '2024-05-02', 'gpay', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `course` varchar(200) NOT NULL,
  `student_id` int(11) NOT NULL,
  `registration_date` date NOT NULL DEFAULT current_timestamp(),
  `course_time_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`firstname`, `lastname`, `email`, `phone`, `address`, `dob`, `course`, `student_id`, `registration_date`, `course_time_id`) VALUES
('nidhi', 'shetty', 'nidishetty23@gmail.com', '1234567891', 'bejai', '2000-02-23', 'Four wheeler', 1, '2024-05-02', 1),
('thanishka', 'shetty', 'thanishkashetty23@gmail.com', '9945853245', 'manglore', '2003-02-23', 'Four wheeler', 2, '2024-05-02', 3),
('preksha', 'bolar', 'abc@gmail.com', '9945853245', 'bolar', '2004-04-25', 'Two wheeler', 3, '2024-05-02', 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `course_time`
--
ALTER TABLE `course_time`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `course_time`
--
ALTER TABLE `course_time`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
