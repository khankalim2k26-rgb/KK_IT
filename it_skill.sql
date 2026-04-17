-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2026 at 10:44 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `it_skill`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'kktuition13@gmail.com', 'kktuition@143', '2026-04-03 19:54:37', '2026-04-03 19:54:37');

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `roll_number` varchar(10) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `session_name` varchar(255) NOT NULL,
  `qr_token_used` varchar(255) DEFAULT NULL,
  `qr_data` text DEFAULT NULL,
  `attendance_date` date NOT NULL,
  `attendance_time` time NOT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `student_id`, `roll_number`, `session_id`, `session_name`, `qr_token_used`, `qr_data`, `attendance_date`, `attendance_time`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 3, '100001', NULL, 'Data Analytics Mastery', NULL, '{\"source\":\"live_class_join\",\"class_name\":\"Data Analytics Mastery\",\"joined_at\":\"2026-04-10T18:55:19.049Z\"}', '2026-04-10', '18:55:19', NULL, '2026-04-10 13:25:19', '2026-04-10 13:25:19');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_name` varchar(255) NOT NULL,
  `instructor` varchar(255) NOT NULL,
  `instructor_title` varchar(255) NOT NULL,
  `time_schedule` varchar(255) NOT NULL,
  `days` varchar(255) NOT NULL,
  `badge_text` varchar(255) DEFAULT NULL,
  `seats_status` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `instructor`, `instructor_title`, `time_schedule`, `days`, `badge_text`, `seats_status`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Full Stack Development', 'santanu Roy', 'Senior Developer @ Meta', '6:00 PM', 'Mon/Wed/Fri', '🔥 Trending Course', 'Limited seats', '<i class=\"fas fa-laptop-code text-purple-400 text-3xl\"></i>', 1, '2026-03-31 19:32:12', '2026-04-08 14:11:03'),
(2, 'Data Analytics Mastery', 'Lead Data Scientist', 'Lead Data Scientist', '7:30 PM', 'Tue/Thu', 'Data Science Live', 'All Seats Fillup', '<i class=\"fas fa-chart-line text-green-400 text-3xl\"></i>', 1, '2026-03-31 19:32:12', '2026-04-08 14:08:54'),
(3, 'React + Next.js Bootcamp', 'Senior Frontend Architect', 'Senior Frontend Architect', '5:30 PM', 'Daily Workshop', 'Frontend  development', 'Limited seats', '<i class=\"fab fa-react text-cyan-400 text-3xl\"></i>', 1, '2026-03-31 19:32:12', '2026-04-08 14:08:00'),
(4, 'AI Development', 'Tamoghana', 'Senior AI developer', '5:30 PM', 'Mon/Sun', 'Frontend  development', 'Limited seats', '<i class=\"fas fa-robot text-blue-500 text-2xl\"></i>', 1, '2026-04-06 13:39:41', '2026-04-08 14:06:10');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `technologies` varchar(500) NOT NULL COMMENT 'Comma separated technologies',
  `icon` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `description`, `technologies`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Web Development', 'HTML/CSS, Tailwind, React, Next.js, Full Stack MERN, Git & Deployment', 'React.js, TypeScript, Tailwind, Node.js', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(2, 'Backend Development', 'Node.js, Express, Java Spring Boot, Django, Laravel, REST API, Microservices', 'Node.js, Express, Spring Boot, Laravel', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(3, 'Database Management', 'MySQL, PostgreSQL, MongoDB, Firebase, Data Modeling, Oracle', 'MySQL, PostgreSQL, MongoDB, Redis', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(4, 'Data Analytics & BI', 'Advanced Excel, Python (Pandas), Power BI, Tableau, Business Intelligence', 'Python, Pandas, Power BI, Tableau', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(5, 'AI & Machine Learning', 'Python for AI, Deep Learning, NLP, Computer Vision, Gen AI', 'Python, TensorFlow, PyTorch, Scikit-learn', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(6, 'Cyber Security', 'Ethical Hacking, Network Security, Pen Testing, Security Auditing', 'Kali Linux, Wireshark, Metasploit', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(7, 'Cloud & DevOps', 'AWS, Azure, Docker, Kubernetes, CI/CD, Jenkins, GCP', 'AWS, Docker, Kubernetes, Jenkins', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(8, 'Mobile App Development', 'Android, iOS, React Native, Flutter, App Deployment', 'React Native, Flutter, Kotlin, Swift', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(9, 'Game Development', 'Unity (C#), Unreal Engine, 2D/3D, AR/VR basics', 'Unity, C#, Unreal Engine', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(10, 'UI/UX & Graphic', 'Figma, Adobe XD, Prototyping, UX Research, Illustrator', 'Figma, Adobe XD, Illustrator', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(11, 'Software Engineering', 'C/C++, Java, Python, OOP, DSA, System Design', 'Java, Python, C++, DSA', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(12, 'Blockchain & Web3', 'Ethereum, Solidity, Smart Contracts, DApps, Web3.js', 'Solidity, Web3.js, Ethereum', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(14, 'Digital Marketing', 'SEO, Google Ads, Social Media, Email Marketing, Analytics', 'SEO, Google Analytics, Social Media', '', 1, '2026-03-31 19:47:19', '2026-03-31 19:47:19'),
(15, 'Career & Job Prep', 'Resume Building, Mock Interviews, LinkedIn, Aptitude, Freelancing', 'Interview Prep, Resume, LinkedIn', '<i class=\"fas fa-briefcase\"></i>', 1, '2026-03-31 19:47:19', '2026-04-08 14:27:24'),
(16, 'AI Development', 'Learn Best practices', 'Python', '<i class=\"fas fa-brain text-purple-400 text-3xl\"></i>', 1, '2026-04-06 14:00:51', '2026-04-08 14:23:32');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `roll_number` varchar(10) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `state` varchar(100) NOT NULL,
  `qr_token` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `roll_number`, `profile_image`, `name`, `email`, `phone`, `password`, `state`, `qr_token`, `is_active`, `created_at`, `updated_at`) VALUES
(3, '100001', '', 'Santanu Ghosh', 'santanur926@gmail.com', NULL, '$2y$10$7Yhij3drmhEX9psKXrtDxeE6JpOWSlAMi.kBnbJYdE68sXyYeF6FO', 'WEST BENGAL', NULL, 1, '2026-03-31 13:38:24', '2026-03-31 13:38:24'),
(4, '100002', '', 'Tamu Da', 'tam@rgmail.com', NULL, '$2y$10$IUx0RHWMU/FJezxWeLrIyuMYYLzo8HBp87VVNzyW5lrGvOJXsVukC', 'West Bengal', NULL, 1, '2026-04-02 03:09:08', '2026-04-02 03:09:08'),
(5, '100003', '', 'sagar Das', 'sagar@gmail.com', NULL, '$2y$10$jVELgD6KYaMNjidZg5AzrOen8gG6wda7NDXCQxWSs8fHv3h3fNP6G', 'WEST BENGAL', NULL, 1, '2026-04-08 04:19:25', '2026-04-08 04:19:25'),
(6, '100004', '', 'sagar Das', 'abc@gmail.com', NULL, '$2y$10$tuIPmI10V3GCGKZTtmGLHOclZv./T5hl2nF5i0C8c62gdZMtWwt7.', 'WEST BENGAL', NULL, 1, '2026-04-08 04:26:16', '2026-04-08 04:26:16'),
(7, '100005', '', 'Sukanta Saha', 'sukanta@gmail.com', NULL, '$2y$10$2GffTwrtVGngXy65/KX9i.0g9GbHUQmtz/sc890YEXu8p4Ytm2qMy', 'WEST BENGAL', NULL, 1, '2026-04-08 05:03:22', '2026-04-08 05:03:22'),
(8, '100006', NULL, 'sunanda Das', 'sunanda@gmail.com', NULL, '$2y$10$V3H0bHuwh2zVv5r6GdtHLu0iH9XuDQUTCtbtgxKbLihY0P1uuiKUS', 'WEST BENGAL', '6553a7765ace6b71bea9a1c0ac7de684e924d638b2ecc492f23776641960a89a', 1, '2026-04-10 13:14:21', '2026-04-10 13:14:21'),
(9, '100007', NULL, 'Barsha Manna', 'barsha@gmail.com', NULL, '$2y$10$fQ2J9y02BR2AC9rVWZltqe9JorYGo8.BWDVDMH438B35pLIASNHRW', 'WEST BENGAL', NULL, 1, '2026-04-10 13:19:08', '2026-04-10 13:19:08'),
(10, '100008', 'uploads/students/1775850297_student_ghibli.jpg', 'shreyan DAs', 'hgugui@gmail.com', '9876543214', '$2y$10$GbhOnpx6nOQRcdvntVudm.H/VdWbiF3Eih1pqitD4ymMy6ZrTpc5W', 'WEST BENGAL', NULL, 1, '2026-04-10 14:14:57', '2026-04-10 14:14:57'),
(11, '100009', 'uploads/students/1775851499_student_IMG-20240925-WA0002.jpg', 'yhfyjgug', 'srd@gmail.com', '6789056432', '$2y$10$XPlNz1Bdwr9wfmtsqtA3regq8mp2cDBRurzNd47Bk4mlCHUJhAkRq', 'WEST BENGAL', NULL, 1, '2026-04-10 14:34:59', '2026-04-10 14:34:59');

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `state` varchar(255) NOT NULL,
  `aadhar_number` varchar(20) DEFAULT NULL,
  `aadhar_image` varchar(255) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `pan_image` varchar(255) DEFAULT NULL,
  `kyc_status` enum('pending','verified','rejected') DEFAULT 'pending',
  `bank_name` varchar(255) DEFAULT NULL,
  `account_holder_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `confirm_account_number` varchar(50) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `upi_id` varchar(100) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`id`, `name`, `email`, `phone`, `specialization`, `experience`, `bio`, `state`, `aadhar_number`, `aadhar_image`, `pan_number`, `pan_image`, `kyc_status`, `bank_name`, `account_holder_name`, `account_number`, `confirm_account_number`, `ifsc_code`, `upi_id`, `profile_image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SANTANU ROY', 'santanur926@gmail.com', '08436695357', 'Web developer', '1year', 'Special in web developer', '', '9890808098', NULL, '979uihi8y', NULL, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-09 14:51:03', '2026-04-09 14:51:03'),
(2, 'SANTANU ROY', 'sukanta@gmail.com', '72394932433', 'Web developer', '1year', 'dsfvjbsd', '', '9890808098', NULL, '979uihi8y', NULL, 'pending', 'bjsdbasjdc', 'jbasdujbaskjdb', '82359238423984', '82359238423984', '2945u9rr23', 'nwidfjweifwed', NULL, 1, '2026-04-09 14:52:32', '2026-04-09 14:52:32'),
(3, 'SANTANU ROY', 'sun@gmail.com', '7879878979777', 'Web developer', '1year', 'hgbuighuikhuik', 'WEST BENGAL', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/trainers/1775766828_profile_IMG-20240925-WA0007.jpg', 1, '2026-04-09 15:03:48', '2026-04-10 14:51:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_roll_number` (`roll_number`),
  ADD KEY `idx_attendance_date` (`attendance_date`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll_number` (`roll_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
