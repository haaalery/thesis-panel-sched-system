-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2025 at 10:51 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `thesis_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `defenses`
--

CREATE TABLE `defenses` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `status` enum('pending','scheduled','complete','cancelled') NOT NULL DEFAULT 'pending',
  `scheduled_time` datetime DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `thesis_document_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `defenses`
--

INSERT INTO `defenses` (`id`, `student_id`, `title`, `status`, `scheduled_time`, `room_id`, `thesis_document_path`, `created_at`) VALUES
(2, 2, 'The Samals and the Boys', 'cancelled', '2025-11-24 05:37:00', 1, 'user_2_defense_2_691a48406f869.pdf', '2025-11-16 21:37:11'),
(4, 10, 'The Photographer', 'cancelled', '2025-11-17 01:04:00', 6, 'user_10_defense_4_691a8fa067ef1.pdf', '2025-11-17 02:59:31'),
(6, 2, 'The Pilgrims', 'complete', '2025-11-15 12:08:00', 6, NULL, '2025-11-17 03:40:19'),
(7, 14, 'The Checking', 'complete', '2025-11-26 12:15:00', 6, NULL, '2025-11-17 04:14:20'),
(8, 15, 'asdsad', 'complete', '2025-11-19 09:18:00', 6, NULL, '2025-11-18 01:17:51'),
(9, 2, 'cute', 'cancelled', '2025-11-29 17:14:00', 1, 'user_2_defense_9_692967719e880.pdf', '2025-11-28 09:12:05'),
(10, 15, 'KITT TEST', 'complete', '2025-11-30 17:16:00', 3, 'user_15_defense_10_69296867e6939.pdf', '2025-11-28 09:16:14');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_availability`
--

CREATE TABLE `faculty_availability` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty_availability`
--

INSERT INTO `faculty_availability` (`id`, `faculty_id`, `start_time`, `end_time`) VALUES
(1, 8, '2025-11-17 13:54:00', '2025-11-17 16:58:00'),
(2, 9, '2025-11-17 15:57:00', '2025-11-17 17:56:00'),
(3, 4, '2025-11-17 13:00:00', '2025-11-17 17:00:00'),
(4, 3, '2025-11-17 15:00:00', '2025-11-17 18:00:00'),
(5, 4, '2025-11-28 06:00:00', '2025-11-28 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `panel_members`
--

CREATE TABLE `panel_members` (
  `defense_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `role` enum('advisor','panelist') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `panel_members`
--

INSERT INTO `panel_members` (`defense_id`, `faculty_id`, `role`) VALUES
(2, 3, 'panelist'),
(2, 4, 'panelist'),
(2, 5, 'panelist'),
(2, 6, 'advisor'),
(4, 5, 'advisor'),
(4, 6, 'panelist'),
(4, 8, 'panelist'),
(4, 9, 'panelist'),
(6, 3, 'panelist'),
(6, 4, 'panelist'),
(6, 5, 'panelist'),
(6, 9, 'advisor'),
(7, 3, 'panelist'),
(7, 4, 'panelist'),
(7, 5, 'panelist'),
(7, 6, 'advisor'),
(8, 3, 'panelist'),
(8, 5, 'panelist'),
(8, 6, 'panelist'),
(8, 13, 'advisor'),
(9, 3, 'panelist'),
(9, 4, 'panelist'),
(9, 5, 'panelist'),
(9, 6, 'advisor'),
(10, 4, 'advisor'),
(10, 6, 'panelist'),
(10, 8, 'panelist'),
(10, 9, 'panelist');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(191) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `capacity` int(11) DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `capacity`) VALUES
(1, 'Conference Room A', 15),
(2, 'Seminar Hall 1', 30),
(3, 'Room 305 (Projector)', 10),
(5, 'Dean\'s Office (Meeting)', 6),
(6, 'The Auditorium', 50),
(7, 'Rooftop', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` enum('student','faculty','admin') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `role`, `created_at`) VALUES
(1, 'ae202401346@wmsu.edu.ph', '$2y$10$t3empjsaLcTVmNc37g6ztOM.l6aQE26WeKUVGixG.1SlsABwR4LwS', 'Kitt Harley Sy', 'admin', '2025-11-16 21:07:27'),
(2, 'ae202401345@wmsu.edu.ph', '$2y$10$a5JDG1aw/wH4u4DRgtcsUe8bkvsewLXqGtgQPdce2zMcK7GZNqHi6', 'Axl Jay Salazar', 'student', '2025-11-16 21:15:33'),
(3, 'binimikha@wmsu.edu.ph', '$2y$10$jcmFPNBW.lF2YfASBYgnzOk0b4xdwOZ3kaZVC3RHAwpAysLs3tdl6', 'Bini Mikha', 'faculty', '2025-11-16 21:23:34'),
(4, 'biniaiah@wmsu.edu.ph', '$2y$10$BdZeN6RSJ2vIAV6ekpRUjejUzNkP9LGbx5MaEX9EqwtVMQll018Zm', 'Bini Aiah', 'faculty', '2025-11-16 21:23:59'),
(5, 'binimaloi@wmsu.edu.ph', '$2y$10$3pb6UJi2kTwpRX2H5Y3Jjen8ahQILlsJWIYb1YRLzEZTJ2qZSWyZW', 'Bini Maloi', 'faculty', '2025-11-16 21:24:24'),
(6, 'jungkook@wmsu.edu.ph', '$2y$10$UYLWPAeaf1.1QW/C9pAK5.aGvTzIEv6QtWE9HRbTRIDIL3Dp0D69a', 'Jungkook', 'faculty', '2025-11-16 21:25:49'),
(8, 'queen@wmsu.edu.ph', '$2y$10$WNJjGjUABDxAnW4TnXbFPez5A2hlC/zBknfHtXOKDCzYmnVeFSaTe', 'Queen Elizabeth', 'faculty', '2025-11-17 02:46:23'),
(9, 'king@wmsu.edu.ph', '$2y$10$LSZF6EPRwLCd.Z1HIYHoyuCY53vP/LOn3JiRdAd7WwrbJTY9SCQmW', 'King Elizabeth', 'faculty', '2025-11-17 02:53:50'),
(10, 'john@wmsu.edu.ph', '$2y$10$hAMBfFma3qMQD8Km310/Deqb5/CsOe.LZyFNyH6qsDGtdH1S9cg5i', 'John Gomisong', 'student', '2025-11-17 02:59:10'),
(12, 'duterte@gmail.com', '$2y$10$os7vIs9pXgVj//4mKwMeN.6oCiCcQZN6YKEh/w5ESyVlSpIGCY9Dq', 'Duterte', 'student', '2025-11-17 04:01:46'),
(13, 'jeydee.ballaho@wmsu.edu.ph', '$2y$10$w6I7w2LxRekxvSY5zJFgPOEY50aT6mbkpd7LJxOJikAcBCPfk1Pli', 'Sir Jeydee', 'faculty', '2025-11-17 04:11:55'),
(14, 'jaydee.ballaho@wmsu.edu.ph', '$2y$10$gNJzb/AJKTzoBSpla1bSz.CYZmyvqZxNgpGLmwpc8iT8HI5CPWKIq', 'sir jaydee', 'student', '2025-11-17 04:13:18'),
(15, 'kittharleysy@gmail.com', '$2y$10$XHydISmBzZT5bOhL627ETO91bUNcSoReM7jN/5Mh6Wr8B9EpDAzzC', 'Kitt Harley Sy', 'student', '2025-11-18 01:15:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `defenses`
--
ALTER TABLE `defenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `faculty_availability`
--
ALTER TABLE `faculty_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `panel_members`
--
ALTER TABLE `panel_members`
  ADD PRIMARY KEY (`defense_id`,`faculty_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `defenses`
--
ALTER TABLE `defenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `faculty_availability`
--
ALTER TABLE `faculty_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `defenses`
--
ALTER TABLE `defenses`
  ADD CONSTRAINT `defenses_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `defenses_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `faculty_availability`
--
ALTER TABLE `faculty_availability`
  ADD CONSTRAINT `faculty_availability_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `panel_members`
--
ALTER TABLE `panel_members`
  ADD CONSTRAINT `panel_members_ibfk_1` FOREIGN KEY (`defense_id`) REFERENCES `defenses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `panel_members_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
