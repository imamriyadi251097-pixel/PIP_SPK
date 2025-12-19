-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 09:14 AM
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
-- Database: `pip_saw`
--

-- --------------------------------------------------------

--
-- Table structure for table `alternative_scores`
--

CREATE TABLE `alternative_scores` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `criterion_id` int(11) DEFAULT NULL,
  `value` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alternative_scores`
--

INSERT INTO `alternative_scores` (`id`, `student_id`, `criterion_id`, `value`) VALUES
(1, 1, 1, 85),
(2, 1, 2, 90),
(3, 1, 3, 70),
(4, 1, 4, 4),
(5, 1, 5, 5),
(6, 2, 1, 75),
(7, 2, 2, 80),
(8, 2, 3, 80),
(9, 2, 4, 3),
(10, 2, 5, 7),
(11, 3, 1, 90),
(12, 3, 2, 85),
(13, 3, 3, 60),
(14, 3, 4, 5),
(15, 3, 5, 6),
(16, 4, 1, 70),
(17, 4, 2, 75),
(18, 4, 3, 75),
(19, 4, 4, 6),
(20, 4, 5, 4),
(21, 5, 1, 80),
(22, 5, 2, 85),
(23, 5, 3, 85),
(24, 5, 4, 4),
(25, 5, 5, 5),
(26, 6, 1, 95),
(27, 6, 2, 90),
(28, 6, 3, 90),
(29, 6, 4, 3),
(30, 6, 5, 4),
(31, 7, 1, 65),
(32, 7, 2, 70),
(33, 7, 3, 60),
(34, 7, 4, 5),
(35, 7, 5, 6),
(36, 8, 1, 88),
(37, 8, 2, 92),
(38, 8, 3, 75),
(39, 8, 4, 2),
(40, 8, 5, 3),
(41, 9, 1, 77),
(42, 9, 2, 80),
(43, 9, 3, 70),
(44, 9, 4, 6),
(45, 9, 5, 7),
(46, 10, 1, 82),
(47, 10, 2, 85),
(48, 10, 3, 78),
(49, 10, 4, 4),
(50, 10, 5, 5);

-- --------------------------------------------------------

--
-- Table structure for table `criteria`
--

CREATE TABLE `criteria` (
  `id` int(11) NOT NULL,
  `code` varchar(5) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `type` enum('benefit','cost') DEFAULT NULL,
  `weight` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `criteria`
--

INSERT INTO `criteria` (`id`, `code`, `name`, `type`, `weight`) VALUES
(1, 'C1', 'Nilai Rapor', 'benefit', 0.3),
(2, 'C2', 'Kehadiran', 'benefit', 0.2),
(3, 'C3', 'Prestasi Ekstrakurikuler', 'benefit', 0.2),
(4, 'C4', 'Pendapatan Orang Tua', 'cost', 0.2),
(5, 'C5', 'Jarak Rumah', 'cost', 0.1);

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `score` decimal(10,6) DEFAULT NULL,
  `ranking` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('LAYAK','TIDAK LAYAK') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_id`, `score`, `ranking`, `created_at`, `status`) VALUES
(1, 8, 0.944561, 1, '2025-12-17 13:31:20', 'LAYAK'),
(2, 6, 0.903986, 2, '2025-12-17 13:31:20', 'LAYAK'),
(3, 5, 0.786303, 3, '2025-12-17 13:31:20', 'LAYAK'),
(4, 1, 0.779629, 4, '2025-12-17 13:31:20', 'LAYAK'),
(5, 10, 0.777063, 5, '2025-12-17 13:31:20', 'LAYAK'),
(6, 2, 0.764723, 6, '2025-12-17 13:31:20', 'LAYAK'),
(7, 3, 0.732326, 7, '2025-12-17 13:31:20', 'LAYAK'),
(8, 4, 0.692429, 8, '2025-12-17 13:31:20', 'LAYAK'),
(9, 9, 0.682150, 9, '2025-12-17 13:31:20', 'LAYAK'),
(10, 7, 0.620770, 10, '2025-12-17 13:31:20', 'LAYAK'),
(11, 11, 0.000000, 11, '2025-12-17 13:31:20', 'LAYAK'),
(12, 12, 0.000000, 12, '2025-12-17 13:31:20', 'LAYAK'),
(13, 13, 0.000000, 13, '2025-12-17 13:31:20', 'LAYAK'),
(14, 14, 0.000000, 14, '2025-12-17 13:31:20', 'LAYAK'),
(15, 15, 0.000000, 15, '2025-12-17 13:31:20', 'LAYAK'),
(16, 16, 0.000000, 16, '2025-12-17 13:31:20', 'LAYAK'),
(17, 17, 0.000000, 17, '2025-12-17 13:31:20', 'LAYAK'),
(18, 18, 0.000000, 18, '2025-12-17 13:31:20', 'LAYAK'),
(19, 19, 0.000000, 19, '2025-12-17 13:31:20', 'LAYAK'),
(20, 20, 0.000000, 20, '2025-12-17 13:31:20', 'LAYAK');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `name` varchar(150) DEFAULT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `nisn`, `name`, `gender`, `kelas`, `alamat`) VALUES
(1, '001', 'Ahmad Fauzi', 'L', '6A', 'Jl. Merdeka No.1'),
(2, '002', 'Siti Aminah', 'P', '6B', 'Jl. Merdeka No.2'),
(3, '003', 'Budi Santoso', 'L', '6A', 'Jl. Merdeka No.3'),
(4, '004', 'Rina Handayani', 'P', '6C', 'Jl. Merdeka No.4'),
(5, '005', 'Tono Susilo', 'L', '6B', 'Jl. Merdeka No.5'),
(6, '006', 'Dewi Lestari', 'P', '6A', 'Jl. Merdeka No.6'),
(7, '007', 'Agus Salim', 'L', '6C', 'Jl. Merdeka No.7'),
(8, '008', 'Maya Putri', 'P', '6B', 'Jl. Merdeka No.8'),
(9, '009', 'Fajar Hidayat', 'L', '6A', 'Jl. Merdeka No.9'),
(10, '010', 'Lina Sari', 'P', '6C', 'Jl. Merdeka No.10'),
(11, '011', 'Rizky Adi', 'L', '6B', 'Jl. Merdeka No.11'),
(12, '012', 'Nina Marlina', 'P', '6A', 'Jl. Merdeka No.12'),
(13, '013', 'Hendra Wijaya', 'L', '6C', 'Jl. Merdeka No.13'),
(14, '014', 'Intan Permata', 'P', '6B', 'Jl. Merdeka No.14'),
(15, '015', 'Bayu Pratama', 'L', '6A', 'Jl. Merdeka No.15'),
(16, '016', 'Fitri Amalia', 'P', '6C', 'Jl. Merdeka No.16'),
(17, '017', 'Doni Saputra', 'L', '6B', 'Jl. Merdeka No.17'),
(18, '018', 'Ria Anggraini', 'P', '6A', 'Jl. Merdeka No.18'),
(19, '019', 'Eko Nugroho', 'L', '6C', 'Jl. Merdeka No.19'),
(20, '020', 'Vina Oktaviani', 'P', '6B', 'Jl. Merdeka No.20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','operator') DEFAULT 'admin',
  `photo` varchar(255) DEFAULT '/images/default-profile.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `name`, `email`, `password`, `role`, `photo`) VALUES
(2, 'Admin', 'Admin Aja', 'admin123@gmail.com', '$2y$10$0JQTRWLcFqXZ7FhD3eJi.e/0Am1GDMf3nGp2MOuYBMQtepot/HM7W', 'admin', 'uploads/profile/1765808592_47674113fbf7e0a5fbea.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alternative_scores`
--
ALTER TABLE `alternative_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `criterion_id` (`criterion_id`);

--
-- Indexes for table `criteria`
--
ALTER TABLE `criteria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alternative_scores`
--
ALTER TABLE `alternative_scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `criteria`
--
ALTER TABLE `criteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alternative_scores`
--
ALTER TABLE `alternative_scores`
  ADD CONSTRAINT `alternative_scores_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `alternative_scores_ibfk_2` FOREIGN KEY (`criterion_id`) REFERENCES `criteria` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
