-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jan 12, 2026 at 05:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `job_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT 1,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applied_jobs`
--

CREATE TABLE `applied_jobs` (
  `applied_job_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applied_jobs`
--

INSERT INTO `applied_jobs` (`applied_job_id`, `job_id`, `user_id`, `full_name`, `email`, `address`, `qualification`, `experience_years`, `profile_pic`, `cv_path`, `applied_at`, `is_deleted`) VALUES
(1, 3, 1, 'Applicant1', 'applicant@gmail.com', 'Gulshan Iqbal Colony Qasim Bela Multan', 'bachelor', 4, '../candidates_pics/display_pic.jpg', '../candidates_resume/Asad Iqbal CV (1).pdf', '2026-01-12 14:41:24', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `city_id` int(11) NOT NULL,
  `province_id` int(11) DEFAULT NULL,
  `city_name` varchar(100) NOT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`city_id`, `province_id`, `city_name`, `is_deleted`) VALUES
(1, 1, 'Multan', 0),
(2, 1, 'Lahore', 0),
(3, 1, 'Sargodha', 0),
(4, 2, 'Hyderabad', 0),
(5, 2, 'Karachi', 0),
(6, 2, 'sindhCity', 0),
(7, 3, 'Balochistan', 0),
(8, 3, 'Chitral', 0),
(9, 3, 'Swat', 0);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_id` int(11) NOT NULL,
  `job_title` varchar(200) NOT NULL,
  `job_description` text NOT NULL,
  `job_img` varchar(255) DEFAULT NULL,
  `job_status` enum('Active','Expired') DEFAULT 'Active',
  `city_id` int(11) DEFAULT NULL,
  `job_source_id` int(11) DEFAULT NULL,
  `testing_service_id` int(11) DEFAULT NULL,
  `publish_date` date NOT NULL,
  `last_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_id`, `job_title`, `job_description`, `job_img`, `job_status`, `city_id`, `job_source_id`, `testing_service_id`, `publish_date`, `last_date`, `created_at`, `is_deleted`) VALUES
(1, 'Software Engineer', 'Robusto Solutions Company is looking for passionate Software Engineer who have experience of working with Python language\r\nand have strong knwoledge of GitHub.', 'Null', 'Active', 1, 1, 1, '2026-01-01', '2026-01-20', '2026-01-08 09:58:03', 0),
(2, 'Backend Developer', 'NetSol Company is looking for passionate Backend Developer who have experience of working with Python language\r\nand have strong knwoledge of GitHub.', 'Null', 'Active', 1, 1, 1, '2026-01-06', '2026-02-10', '2026-01-08 09:58:03', 0),
(3, 'Mechanical Engineer', 'PITB is looking for Mechanical Engineer who have proven experience of working with reputable company and strong grip on skills.', 'Null', 'Active', 2, 2, 2, '2026-01-06', '2026-01-30', '2026-01-08 10:04:44', 0),
(4, 'PHP Developer', 'Robusto Solutions is looking for highly skilled PHP Developer which have proven experience of working with softwares.', 'Null', 'Active', 2, 2, 2, '2026-01-17', '2026-02-02', '2026-01-08 10:07:51', 0),
(5, 'Python Intern', 'Robusto Solutions is looking for passionate intern in Python Development Journey who has eager to learn and grow in market.', 'Null', 'Active', 3, 3, 3, '2026-01-15', '2026-01-28', '2026-01-08 10:11:26', 0),
(6, 'Testing Developer', 'Robusto Solutions is looking for developer who can work in Testing Department.', 'Null', 'Active', 3, 3, 3, '2026-01-20', '2026-01-24', '2026-01-07 22:13:00', 0),
(7, 'Associate Developer', 'Looking for the person who wants to start his journey as Associate Software Developer in our company Robusto Solutions.', 'Null', 'Active', 4, 4, 4, '2026-01-27', '2026-01-31', '2026-01-08 03:13:59', 0),
(8, 'Electrician', 'PITB is looking for skilled Electrician for our company with experience of Two Years in market.', 'Null', 'Active', 4, 4, 4, '2026-01-29', '2026-02-26', '2026-01-07 22:17:58', 0),
(9, 'HR-Manager', 'Human Resource Department is looking for HR who has proven experience of working in company as HR.', 'Null', 'Active', 5, 5, 5, '2026-01-13', '2026-01-25', '2026-01-07 22:17:51', 0),
(10, 'Senior Backend Developer', 'A person who has experience of 5 years as Backend Developer can apply for this job.', 'Null', 'Active', 5, 5, 5, '2026-01-23', '2026-01-31', '2026-01-07 22:20:02', 0);

-- --------------------------------------------------------

--
-- Table structure for table `job_sources`
--

CREATE TABLE `job_sources` (
  `job_source_id` int(11) NOT NULL,
  `source_name` varchar(100) NOT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_sources`
--

INSERT INTO `job_sources` (`job_source_id`, `source_name`, `is_deleted`) VALUES
(1, 'Dawn News', 0),
(2, 'Dunya Express', 0),
(3, 'BBC', 0),
(4, 'Pakistan News', 0),
(5, 'World Express', 0);

-- --------------------------------------------------------

--
-- Table structure for table `job_users`
--

CREATE TABLE `job_users` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT 2,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_users`
--

INSERT INTO `job_users` (`user_id`, `role_id`, `full_name`, `email`, `password`, `is_deleted`) VALUES
(1, 2, 'Muhammad Ali', 'alicentral@gmail.com', '#ali123@', 0);

-- --------------------------------------------------------

--
-- Table structure for table `provinces`
--

CREATE TABLE `provinces` (
  `province_id` int(11) NOT NULL,
  `province_name` varchar(100) NOT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `provinces`
--

INSERT INTO `provinces` (`province_id`, `province_name`, `is_deleted`) VALUES
(1, 'Punjab', 0),
(2, 'Sindh', 0),
(3, 'KPK', 0);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `is_deleted`) VALUES
(1, 'admin', 0),
(2, 'user', 0);

-- --------------------------------------------------------

--
-- Table structure for table `testing_services`
--

CREATE TABLE `testing_services` (
  `testing_service_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testing_services`
--

INSERT INTO `testing_services` (`testing_service_id`, `service_name`, `is_deleted`) VALUES
(1, 'FCPS', 0),
(2, 'NTS', 0),
(3, 'Army', 0),
(4, 'PPSC', 0),
(5, 'CSS', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_contacts_forum`
--

CREATE TABLE `user_contacts_forum` (
  `contact_id` int(11) NOT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `contact_message` text DEFAULT NULL,
  `msg_status` varchar(100) NOT NULL DEFAULT 'Pending',
  `is_deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_contacts_forum`
--

INSERT INTO `user_contacts_forum` (`contact_id`, `contact_name`, `contact_email`, `contact_message`, `msg_status`, `is_deleted`) VALUES
(1, 'Testing Contact', 'testing123@gmail.com', 'I am testing the contact page.', 'Pending', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `applied_jobs`
--
ALTER TABLE `applied_jobs`
  ADD PRIMARY KEY (`applied_job_id`),
  ADD KEY `fk_job` (`job_id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`city_id`),
  ADD KEY `province_id` (`province_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`),
  ADD KEY `city_id` (`city_id`),
  ADD KEY `job_source_id` (`job_source_id`),
  ADD KEY `testing_service_id` (`testing_service_id`);

--
-- Indexes for table `job_sources`
--
ALTER TABLE `job_sources`
  ADD PRIMARY KEY (`job_source_id`);

--
-- Indexes for table `job_users`
--
ALTER TABLE `job_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `provinces`
--
ALTER TABLE `provinces`
  ADD PRIMARY KEY (`province_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `testing_services`
--
ALTER TABLE `testing_services`
  ADD PRIMARY KEY (`testing_service_id`);

--
-- Indexes for table `user_contacts_forum`
--
ALTER TABLE `user_contacts_forum`
  ADD PRIMARY KEY (`contact_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applied_jobs`
--
ALTER TABLE `applied_jobs`
  MODIFY `applied_job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `job_sources`
--
ALTER TABLE `job_sources`
  MODIFY `job_source_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `job_users`
--
ALTER TABLE `job_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `provinces`
--
ALTER TABLE `provinces`
  MODIFY `province_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `testing_services`
--
ALTER TABLE `testing_services`
  MODIFY `testing_service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_contacts_forum`
--
ALTER TABLE `user_contacts_forum`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);

--
-- Constraints for table `applied_jobs`
--
ALTER TABLE `applied_jobs`
  ADD CONSTRAINT `fk_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `job_users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_ibfk_1` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`province_id`) ON DELETE CASCADE;

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jobs_ibfk_2` FOREIGN KEY (`job_source_id`) REFERENCES `job_sources` (`job_source_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jobs_ibfk_3` FOREIGN KEY (`testing_service_id`) REFERENCES `testing_services` (`testing_service_id`) ON DELETE SET NULL;

--
-- Constraints for table `job_users`
--
ALTER TABLE `job_users`
  ADD CONSTRAINT `job_users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
