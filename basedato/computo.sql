-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 15, 2025 at 09:23 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `computo`
--

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int NOT NULL,
  `nombre` text NOT NULL,
  `correo` varchar(250) NOT NULL,
  `celular` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `correo`, `celular`) VALUES
(234, 'maria', 'mari@gmail.com', '123123'),
(2020, 'Ana Ruiz', 'ana@mail.com', '3001122334'),
(12312, 'JAVIER', 'javi@gmail.com', '827364'),
(112233, 'cristian', 'cris@gmail.com', '318234563'),
(223344, 'danna', 'da@gmial.com', '2q43534'),
(34523452, 'lolo', 'lo@gmail.com', '423534'),
(34523454, 'majo Ruiz', 'majana@mail.com', '3001127874'),
(34523455, 'liseth Ruiz', 'linna@mail.com', '30011278864'),
(34523456, 'david', 'jimenes', 'jonn@mail.com'),
(34523457, 'Juan Perez', 'juan@mail.com', '3123456789');

-- --------------------------------------------------------

--
-- Table structure for table `pc`
--

CREATE TABLE `pc` (
  `id_pc` int NOT NULL,
  `marca` varchar(200) NOT NULL,
  `Serial` int NOT NULL,
  `id_cliente` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pc`
--

INSERT INTO `pc` (`id_pc`, `marca`, `Serial`, `id_cliente`) VALUES
(1, 'acer', 0, 1),
(2, 'asus', 0, 2),
(3, 'acer', 834999, 112233),
(4, 'lenovo', 2342314, 112233),
(5, 'asus', 123123, 489495),
(6, 'hp', 123123, 489495),
(7, 'hp', 3465, 34523452);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indexes for table `pc`
--
ALTER TABLE `pc`
  ADD PRIMARY KEY (`id_pc`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34523458;

--
-- AUTO_INCREMENT for table `pc`
--
ALTER TABLE `pc`
  MODIFY `id_pc` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
