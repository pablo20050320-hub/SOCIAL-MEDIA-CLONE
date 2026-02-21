-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2026 at 03:41 AM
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
-- Database: `social_media_clone`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(1, 15, 8, 'kupall', '2026-02-14 04:39:53');

-- --------------------------------------------------------

--
-- Table structure for table `interactions`
--

CREATE TABLE `interactions` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('like','love','haha','wow','sad','angry','comment','share') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interactions`
--

INSERT INTO `interactions` (`id`, `post_id`, `user_id`, `type`) VALUES
(6, 26, 8, ''),
(7, 27, 9, 'love'),
(8, 28, 9, 'love'),
(9, 15, 9, ''),
(10, 28, 8, 'haha');

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` varchar(60) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `content`, `created_at`) VALUES
(5, 8, 'baby', '2026-02-14 04:40:37'),
(6, 9, 'hays', '2026-02-21 01:31:14');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `from_user_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `type` enum('like','comment','share') NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `from_user_id`, `post_id`, `type`, `is_read`, `created_at`) VALUES
(1, 8, 9, 15, '', 1, '2026-02-21 02:19:19'),
(2, 9, 8, 28, '', 1, '2026-02-21 02:29:21');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text DEFAULT NULL,
  `media_path` enum('image','video','none') DEFAULT 'none',
  `media_type` enum('image','video','none') DEFAULT 'none',
  `likes_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_reported` tinyint(1) DEFAULT 0,
  `privacy` enum('public','only_me') DEFAULT 'public',
  `is_pinned` tinyint(1) DEFAULT 0,
  `is_trashed` tinyint(1) DEFAULT 0,
  `trashed_at` datetime DEFAULT NULL,
  `feeling` varchar(50) DEFAULT NULL,
  `like_count` int(11) DEFAULT 0,
  `love_count` int(11) DEFAULT 0,
  `care_count` int(11) DEFAULT 0,
  `haha_count` int(11) DEFAULT 0,
  `wow_count` int(11) DEFAULT 0,
  `sad_count` int(11) DEFAULT 0,
  `angry_count` int(11) DEFAULT 0,
  `comments_count` int(11) DEFAULT 0,
  `shares_count` int(11) DEFAULT 0,
  `shared_post_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `media_path`, `media_type`, `likes_count`, `created_at`, `is_reported`, `privacy`, `is_pinned`, `is_trashed`, `trashed_at`, `feeling`, `like_count`, `love_count`, `care_count`, `haha_count`, `wow_count`, `sad_count`, `angry_count`, `comments_count`, `shares_count`, `shared_post_id`) VALUES
(4, 8, 'Happy Valentines ', '', 'none', 0, '2026-02-14 03:11:15', 0, 'public', 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(9, 8, '', '', 'none', 0, '2026-02-14 03:34:06', 0, 'only_me', 0, 1, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(10, 8, '', '', 'image', 0, '2026-02-14 03:40:34', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(11, 8, '', '', 'image', 0, '2026-02-14 03:40:50', 0, 'public', 0, 1, NULL, 'Happy 😊', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(12, 8, 'iloveyou', '', 'none', 0, '2026-02-14 04:02:56', 0, 'public', 0, 0, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(13, 8, '', '', 'image', 0, '2026-02-14 04:03:07', 0, 'public', 0, 0, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(14, 8, 'with kuya', '', 'image', 0, '2026-02-14 04:20:12', 0, 'public', 0, 0, NULL, 'Happy 😊', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(15, 8, 'with kuya', '', 'image', 0, '2026-02-14 04:39:34', 0, 'public', 0, 0, NULL, '', 0, 0, 1, 0, 0, 0, 0, 1, 0, NULL),
(16, 8, '', '', 'none', 0, '2026-02-14 04:41:58', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(17, 8, '', '', 'none', 0, '2026-02-14 04:41:59', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(18, 8, '', '', 'none', 0, '2026-02-14 04:42:00', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(19, 8, '', '', 'none', 0, '2026-02-14 04:42:00', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(20, 8, '', '', 'none', 0, '2026-02-14 04:42:01', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(21, 8, '', '', 'none', 0, '2026-02-14 04:42:01', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(22, 8, '', '', 'none', 0, '2026-02-14 04:42:01', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(23, 8, '', '', 'none', 0, '2026-02-14 04:42:03', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(24, 8, '', '', 'image', 0, '2026-02-14 04:44:31', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(25, 8, '', '', 'image', 0, '2026-02-14 04:56:03', 0, 'public', 0, 1, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL),
(26, 8, '', '', 'image', 0, '2026-02-14 05:03:13', 0, 'public', 0, 1, NULL, '', 0, 0, 1, 0, 0, 0, 0, 0, 0, NULL),
(27, 9, '', '', 'image', 0, '2026-02-21 01:30:30', 0, 'public', 0, 0, NULL, '', 0, 0, 1, 0, 0, 0, 0, 0, 0, NULL),
(28, 9, 'kain na', '', 'image', 0, '2026-02-21 02:19:01', 0, 'public', 0, 0, NULL, '😊 Happy', 0, 1, 0, 1, 0, 0, 0, 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `student_no` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','faculty','admin') NOT NULL,
  `profile_photo` varchar(255) DEFAULT 'uploads/profiles/default.png',
  `bio` text DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `is_approved` tinyint(1) DEFAULT 0,
  `verification_code` varchar(10) DEFAULT NULL,
  `code_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_suspended` tinyint(1) DEFAULT 0,
  `cover_photo` varchar(255) DEFAULT 'uploads/profiles/default_cover.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `student_no`, `email`, `password`, `role`, `profile_photo`, `bio`, `is_verified`, `is_approved`, `verification_code`, `code_expiry`, `created_at`, `is_suspended`, `cover_photo`) VALUES
(7, 'Admin Root', NULL, 'admin@gmail.com', '$2y$10$HzaQiFR4wYtdVL2j0jO.Z.f6CvygTEj2YHZ9RuEGnGEBpMzwvn.Pi', 'admin', 'uploads/profiles/default.png', NULL, 1, 0, NULL, NULL, '2026-02-13 13:22:13', 0, 'uploads/covers/default.png'),
(8, 'Justin Paul T. Go', '120', 'justingo006@gmail.com', '$2y$10$JKuCYTMk8rWfZ45euJWE3eg6YLvR1PGZIdYLIt7huea8DwiGrXTrW', 'student', 'uploads/profiles/profile_8_1771038618.jpg', NULL, 1, 1, NULL, '2026-02-14 10:56:59', '2026-02-14 02:46:59', 0, 'uploads/covers/default.png'),
(9, 'Mark Rufort C. Suycano', '500', 'pablo20050320@gmail.com', '$2y$10$1eJnujRrg4r9uCzydePwxeVxfHJ6LROflLrvGDYqW3pX5STtHU.Oe', 'faculty', 'uploads/profiles/profile_9_1771640223.jpg', NULL, 1, 1, NULL, '2026-02-14 13:37:04', '2026-02-14 05:27:05', 0, 'uploads/profiles/default_cover.png'),
(10, 'sadasdasdas', '1555', 'jfjasdjjasdjas@gmail.com', '$2y$10$L2oUXz5r048TxdRW8UXZt.IMpxsf7uxX0mlNcKk3tdHBDcX2cLchq', 'student', 'uploads/profiles/default.png', NULL, 0, 0, '665956', '2026-02-16 08:53:37', '2026-02-16 00:43:37', 0, 'uploads/profiles/default_cover.png'),
(11, 'justin', '213', 'sadsadsadsadasasjdkja@gmail.com', '$2y$10$oKvHGhOLldBzMyz/Uce5T.tMi1982R8kxPOH3Q0eknswHxSamXQEq', 'student', 'uploads/profiles/default.png', NULL, 0, 0, '433511', '2026-02-21 09:37:27', '2026-02-21 01:27:27', 0, 'uploads/profiles/default_cover.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `interactions`
--
ALTER TABLE `interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_no` (`student_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `interactions`
--
ALTER TABLE `interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interactions`
--
ALTER TABLE `interactions`
  ADD CONSTRAINT `interactions_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
