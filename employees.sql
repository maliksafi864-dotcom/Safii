-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 07, 2026 at 04:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rujiiin`
--

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `salary` decimal(10,2) NOT NULL,
  `department` varchar(50) NOT NULL,
  `hire_date` date NOT NULL,
  `birth_date` date NOT NULL,
  `city` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `email`, `phone`, `salary`, `department`, `hire_date`, `birth_date`, `city`) VALUES
(1, 'Abby Rosales', 'abby@gmail.com', '123-456-7890', 50000.00, 'Sales', '2020-01-15', '2006-06-30', 'Davao City'),
(2, 'Isiah Lausa', 'isiah@gmail.com', '987-654-3210', 60000.00, 'Marketing', '2019-03-22', '2006-05-08', 'Davao City'),
(3, 'John Jinayon', 'john@gmail.com', '555-123-4567', 75000.50, 'IT', '2021-06-10', '0000-00-00', 'Panabo City'),
(4, 'Kent Escosalan', 'kent@gmail.com', '444-555-6666', 45000.00, 'HR', '2022-02-05', '2005-12-18', 'Tagum City'),
(5, 'Jeian Amagan', 'jeian@gmail.com', '777-888-9999', 80000.00, 'Management', '2018-09-30', '2004-01-05', 'Panabo City'),
(6, 'Bea Janson', 'bea@gmail.com', '111-222-3333', 52000.00, 'Sales', '2021-08-14', '2005-05-04', 'Davao City'),
(7, 'Cherry Quiamson', 'cherry@gmail.com', '999-888-7777', 68000.25, 'IT', '2020-09-20', '2006-06-25', 'Panabo City'),
(8, 'Sam Pareno', 'sam@gmail.com', '333-444-5555', 59000.00, 'Marketing', '2022-03-10', '2005-12-20', 'Davao City');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
