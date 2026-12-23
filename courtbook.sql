-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 04:45 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `courtbook`
--

-- --------------------------------------------------------

--
-- Table structure for table `courts`
--

CREATE TABLE `courts` (
  `court_id` varchar(10) NOT NULL,
  `court_name` varchar(100) NOT NULL,
  `court_type` varchar(50) NOT NULL,
  `normal_rate` decimal(8,2) NOT NULL,
  `peak_rate` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courts`
--

INSERT INTO `courts` (`court_id`, `court_name`, `court_type`, `normal_rate`, `peak_rate`) VALUES
('C01', 'Badminton A', 'Badminton', 10.00, 15.00),
('C02', 'Badminton B', 'Badminton', 12.00, 18.00),
('C03', 'Futsal A', 'Futsal', 30.00, 40.00),
('C04', 'Basketball A', 'Basketball', 20.00, 25.00),
('C05', 'Tennis A', 'Tennis', 15.00, 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `email` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`email`, `full_name`, `password_hash`) VALUES
('ahmad@example.com', 'Ahmad bin Hassan', '$2y$12$BqD8zUbdHL8oFrzuyR2Ijug5FvdyfAodJGaAIaLLBITNCg.7Tgj9m'),
('ali@example.com', 'Ali bin Abu', '$2y$12$H3FZ5AOJ9i6s4iYS5bGlBeq0xN2/rtskGgKGLLRKFuxxo.huEdz7K'),
('siti@example.com', 'Siti binti Ahmad', '$2y$12$KOcuomj/2lz/zeG3xkJK/eULHAvEk/mmYjWVwGx22.IwsYcNcbPuK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courts`
--
ALTER TABLE `courts`
  ADD PRIMARY KEY (`court_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
