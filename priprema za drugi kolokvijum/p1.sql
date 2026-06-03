-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2026 at 09:47 AM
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
-- Database: `p1`
--

-- --------------------------------------------------------

--
-- Table structure for table `racunari`
--

CREATE TABLE `racunari` (
  `id` int(11) NOT NULL,
  `model` varchar(25) NOT NULL,
  `proizvodjac` varchar(25) NOT NULL,
  `cena` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `racunari`
--

INSERT INTO `racunari` (`id`, `model`, `proizvodjac`, `cena`) VALUES
(1, 'd23', 'Microsoft', 800),
(2, '128k', 'Apple', 1700),
(3, 'qwerty', 'qwerty', 12345),
(4, 'qwerty', 'qwerty', 12345),
(5, 'qwertyis', 'qwertyis', 9876),
(6, 'qwertyis', 'qwertyis', 9876),
(7, 'qwertyis', 'qwertyis', 9876),
(8, 'qwertyis', 'qwertyis', 9876),
(9, 'asdf', 'asdf', 123),
(10, 'ad', 'ad', 123),
(11, 'zxc', 'zxc', 345),
(12, 'Japan', 'Toshiba', 880);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `racunari`
--
ALTER TABLE `racunari`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `racunari`
--
ALTER TABLE `racunari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
