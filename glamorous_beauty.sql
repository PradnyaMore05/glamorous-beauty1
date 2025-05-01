-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2025 at 08:21 PM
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
-- Database: `glamorous_beauty`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `service` varchar(100) NOT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `number`, `email`, `date`, `time`, `service`, `message`) VALUES
(1, 'Sanjyoti Falake', '8010681252', 'falakesanjyoti@gmail.com', '2025-04-15', '01:30:00', 'Clean Nail Art', 'so , please send me message after confirmation of appointment '),
(2, 'Pradnya More', '9970831266', 'sa@gmail.com', '2025-04-09', '02:35:00', 'Hair Styling', 'hello'),
(3, 'Siddhi Labade', '8605985441', 'siddhi@gmail.com', '2025-04-11', '10:00:00', 'Hair Styling', 'i want style my hair'),
(4, 'prachi', '1234567890', 'abc@gmail.com', '2025-04-08', '15:33:00', 'Clean Nail Art', 'hello');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service`, `price`) VALUES
(1, 'wax', 300);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `address`, `password`, `profile_pic`) VALUES
(1, 'sanika', 'sp@gmail.com', '3452162787', 'pppp', '$2y$10$QNqgyrot.mBbMaYAtd6mnuaGR9NIWXUzf9Ky.QP4oM/ayV9Dn/Bsy', 'IMG_67f9c129c638d9.56538658.jpg'),
(2, 'prachi', 'sd@gmail.com', '1234321562', NULL, '$2y$10$tzVyuTbKjtg3xz8eDKSIDubYxUQh2dafVPpcVR93ZVL9BmICybv9O', 'IMG_67fe7c4c7a8cc9.37073805.jpg'),
(3, 'gayu', 'gl@gmail.com', '4536753433', 'Laxminagar', '$2y$10$Q3WRXssh7nIULCnl9BE//.4kMqJQ0U/oBGxz7HlvKKlGLptJDKTDe', 'IMG_680e058b8d3ed8.06587852.jpeg'),
(4, 'Riya', 'rr@gmail.com', '2343567890', NULL, '$2y$10$EBOTKSzX4UZ32Y.LI2kwauI76mw89455kpqrTPobhU2v5L9vBpZQ2', 'IMG_68122f240e3635.50072878.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
