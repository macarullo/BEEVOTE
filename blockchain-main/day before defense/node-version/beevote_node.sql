-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 16, 2026 at 09:18 AM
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
-- Database: `beevote_node`
--

-- --------------------------------------------------------

--
-- Table structure for table `blockchain_blocks`
--

CREATE TABLE `blockchain_blocks` (
  `id` int(11) NOT NULL,
  `prev_hash` varchar(64) NOT NULL,
  `block_hash` varchar(64) NOT NULL,
  `voter_hash` varchar(64) NOT NULL,
  `election_id` int(11) DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `consensus_count` int(11) DEFAULT 0,
  `is_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `election_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `partylist` varchar(255) DEFAULT NULL,
  `platform` text DEFAULT NULL,
  `course` varchar(255) DEFAULT NULL,
  `college` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `election_id`, `name`, `position`, `partylist`, `platform`, `course`, `college`, `photo_path`, `display_order`, `created_at`, `updated_at`) VALUES
(3, 3, 'John Paul Caigas', 'President', 'PANEL', 'transparency', 'BSIT 3B', '', NULL, NULL, '2026-05-16 06:58:10', '2026-05-16 06:58:10'),
(4, 2, 'John Paul Caigas', 'swim', 'PANEL', 'Time is gold', 'BSIT 3B', 'COMPUTER STUDIES', NULL, 1, '2026-05-16 06:58:49', '2026-05-16 06:58:49');

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('draft','active','completed','archived') DEFAULT 'draft',
  `type` enum('regular','pageant') DEFAULT 'regular',
  `college` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`id`, `title`, `description`, `status`, `type`, `college`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '2026 SSC election', 'Turn over', 'draft', 'regular', NULL, 2, '2026-05-16 06:06:08', '2026-05-16 06:06:08'),
(2, 'Miss Intrams', 'Siklab', 'active', 'pageant', NULL, 2, '2026-05-16 06:37:39', '2026-05-16 06:59:07'),
(3, 'CCS ELECTION', 'tqwe', 'active', '', NULL, 2, '2026-05-16 06:57:13', '2026-05-16 06:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `pageant_criteria`
--

CREATE TABLE `pageant_criteria` (
  `id` int(11) NOT NULL,
  `election_id` int(11) DEFAULT NULL,
  `segment_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `weight` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pageant_scores`
--

CREATE TABLE `pageant_scores` (
  `id` int(11) NOT NULL,
  `election_id` int(11) DEFAULT NULL,
  `candidate_id` int(11) DEFAULT NULL,
  `judge_id` int(11) DEFAULT NULL,
  `criteria_id` int(11) DEFAULT NULL,
  `score` decimal(5,2) NOT NULL,
  `is_locked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pageant_segments`
--

CREATE TABLE `pageant_segments` (
  `id` int(11) NOT NULL,
  `election_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `weight` decimal(5,2) DEFAULT 0.00,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `severity` enum('info','warning','error','critical') DEFAULT 'info',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_logs`
--

INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `severity`, `ip_address`, `created_at`) VALUES
(1, 1, 'ROLE_ASSIGNMENT', 'User comelec@my.cspc.edu.ph role changed to voter by Admin ID: 1', 'warning', NULL, '2026-05-16 05:50:55'),
(2, 1, 'ROLE_ASSIGNMENT', 'User comelec@my.cspc.edu.ph role changed to comelec by Admin ID: 1', 'warning', NULL, '2026-05-16 05:51:00'),
(3, 1, 'ROLE_ASSIGNMENT', 'User comelec@my.cspc.edu.ph role changed to voter by Admin ID: 1', 'warning', NULL, '2026-05-16 06:30:32'),
(4, 1, 'ROLE_ASSIGNMENT', 'User comelec@my.cspc.edu.ph role changed to comelec by Admin ID: 1', 'warning', NULL, '2026-05-16 06:30:45'),
(5, 3, 'vote_cast', 'Vote cast in election #3', 'info', NULL, '2026-05-16 06:59:46'),
(6, 3, 'vote_cast', 'Vote cast in election #2', 'info', NULL, '2026-05-16 06:59:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('voter','comelec','admin','judge') DEFAULT 'voter',
  `status` enum('pending','active','suspended') DEFAULT 'active',
  `auth_method` enum('email','google','both') DEFAULT 'email',
  `google_id` varchar(255) DEFAULT NULL,
  `voter_hash` varchar(64) DEFAULT NULL,
  `college` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `auth_method`, `google_id`, `voter_hash`, `college`, `created_at`, `updated_at`) VALUES
(1, 'System Admin', 'admin@my.cspc.edu.ph', '$2b$12$5UWXRBW0TaJHHLTAq2dIKupfHRx.ces6FsYX/FP0.H8hYHCXKzgRi', 'admin', 'active', 'email', NULL, '496be450840a96601171c9d8e2dbf051cca5ad9e2ce7b8e802db0575209a94da', NULL, '2026-05-16 05:48:18', '2026-05-16 05:48:18'),
(2, 'COMELEC Official', 'comelec@my.cspc.edu.ph', '$2b$12$t3YSd1cm6bKFKlSReTQn6.htRd8IKVU4rPBQ/dLoiWoffsvNZKrv.', 'comelec', 'active', 'email', NULL, '3b472d9471bd8a40b7a7012a91ecf4e1243c90a8621d036564a3951969ff2bad', NULL, '2026-05-16 05:48:18', '2026-05-16 06:30:45'),
(3, 'Test Voter', 'voter@my.cspc.edu.ph', '$2b$12$wYdK0Pzp2aSooEmDcL7hE.Q/qkjDl0Uk79Ec3xRF9IBQzfv2We/2y', 'voter', 'active', 'email', NULL, 'e03ac2342bd5044a2e6a56ada7fe0e9f6ffef20f79339a677a45529266b003ec', NULL, '2026-05-16 05:48:18', '2026-05-16 05:48:18');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `election_id` int(11) DEFAULT NULL,
  `voter_id` int(11) DEFAULT NULL,
  `candidate_id` int(11) DEFAULT NULL,
  `voter_hash` varchar(64) NOT NULL,
  `candidate_position` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `election_id`, `voter_id`, `candidate_id`, `voter_hash`, `candidate_position`, `created_at`) VALUES
(1, 3, 3, 3, 'e03ac2342bd5044a2e6a56ada7fe0e9f6ffef20f79339a677a45529266b003ec', 'President', '2026-05-16 06:59:46'),
(2, 2, 3, 4, 'e03ac2342bd5044a2e6a56ada7fe0e9f6ffef20f79339a677a45529266b003ec', 'swim', '2026-05-16 06:59:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blockchain_blocks`
--
ALTER TABLE `blockchain_blocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `election_id` (`election_id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `election_id` (`election_id`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `pageant_criteria`
--
ALTER TABLE `pageant_criteria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `election_id` (`election_id`),
  ADD KEY `segment_id` (`segment_id`);

--
-- Indexes for table `pageant_scores`
--
ALTER TABLE `pageant_scores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_score` (`candidate_id`,`judge_id`,`criteria_id`),
  ADD KEY `election_id` (`election_id`),
  ADD KEY `judge_id` (`judge_id`),
  ADD KEY `criteria_id` (`criteria_id`);

--
-- Indexes for table `pageant_segments`
--
ALTER TABLE `pageant_segments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `election_id` (`election_id`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `google_id` (`google_id`),
  ADD UNIQUE KEY `voter_hash` (`voter_hash`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `election_id` (`election_id`),
  ADD KEY `voter_id` (`voter_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blockchain_blocks`
--
ALTER TABLE `blockchain_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pageant_criteria`
--
ALTER TABLE `pageant_criteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pageant_scores`
--
ALTER TABLE `pageant_scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pageant_segments`
--
ALTER TABLE `pageant_segments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blockchain_blocks`
--
ALTER TABLE `blockchain_blocks`
  ADD CONSTRAINT `blockchain_blocks_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `elections`
--
ALTER TABLE `elections`
  ADD CONSTRAINT `elections_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pageant_criteria`
--
ALTER TABLE `pageant_criteria`
  ADD CONSTRAINT `pageant_criteria_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pageant_criteria_ibfk_2` FOREIGN KEY (`segment_id`) REFERENCES `pageant_segments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pageant_scores`
--
ALTER TABLE `pageant_scores`
  ADD CONSTRAINT `pageant_scores_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pageant_scores_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pageant_scores_ibfk_3` FOREIGN KEY (`judge_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pageant_scores_ibfk_4` FOREIGN KEY (`criteria_id`) REFERENCES `pageant_criteria` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pageant_segments`
--
ALTER TABLE `pageant_segments`
  ADD CONSTRAINT `pageant_segments_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD CONSTRAINT `system_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`voter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_3` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
