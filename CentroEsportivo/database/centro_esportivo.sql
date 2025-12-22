-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 04:15 AM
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
-- Database: `centro_esportivo`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(250) NOT NULL,
  `admin_email` text NOT NULL,
  `admin_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$4./uJiOGco2YF4CyqZ9.Re8Es92n6zmI24JsCclg.5Ztl0XXyYFHa');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_cost` decimal(6,2) NOT NULL,
  `order_status` varchar(100) NOT NULL DEFAULT 'on_hold',
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_cost`, `order_status`, `user_id`, `order_date`) VALUES
(29, 360.00, 'pendente', 26, '2025-11-23 19:59:46'),
(30, 480.00, 'pendente', 26, '2025-11-23 21:32:10'),
(31, 120.00, 'pendente', 26, '2025-11-23 21:36:35'),
(32, 180.00, 'pendente', 26, '2025-11-24 01:48:34'),
(33, 180.00, 'pendente', 26, '2025-11-24 01:48:53'),
(34, 180.00, 'pendente', 26, '2025-11-24 02:26:11'),
(35, 180.00, 'pendente', 26, '2025-11-24 02:29:56'),
(36, 180.00, 'pendente', 26, '2025-11-24 02:32:48'),
(37, 180.00, 'pendente', 26, '2025-11-24 02:39:41'),
(38, 180.00, 'pendente', 26, '2025-11-24 02:46:14'),
(39, 180.00, 'pendente', 26, '2025-11-24 02:49:51'),
(40, 130.00, 'pendente', 26, '2025-11-24 02:51:03'),
(41, 260.00, 'pendente', 26, '2025-11-24 02:55:46'),
(42, 300.00, 'pendente', 26, '2025-11-24 03:00:51'),
(43, 450.00, 'pendente', 27, '2025-11-24 03:05:13'),
(44, 750.00, 'pendente', 26, '2025-11-24 03:11:07'),
(45, 120.00, 'pendente', 26, '2025-11-24 03:17:31'),
(46, 650.00, 'pendente', 26, '2025-11-24 03:19:54'),
(47, 240.00, 'pendente', 26, '2025-11-24 03:28:03');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `product_quantity`, `user_id`, `order_date`) VALUES
(29, 29, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 2, 26, '2025-11-23 19:59:46'),
(30, 30, '1', 'Aulas de Natação', 'natacaoCompra1.png', 120.00, 4, 26, '2025-11-23 21:32:10'),
(31, 31, '1', 'Aulas de Natação', 'natacaoCompra1.png', 120.00, 1, 26, '2025-11-23 21:36:35'),
(32, 32, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 01:48:34'),
(33, 33, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 01:48:53'),
(34, 34, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 02:26:11'),
(35, 35, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 02:29:56'),
(36, 36, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 02:32:48'),
(37, 37, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 02:39:41'),
(38, 38, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 02:46:14'),
(39, 39, '2', 'Aulas de Karatê', 'karateCompra1.png', 180.00, 1, 26, '2025-11-24 02:49:51'),
(40, 40, '3', 'Aulas de Dança', 'Aulas de Dança1.jpeg', 130.00, 1, 26, '2025-11-24 02:51:03'),
(41, 41, '3', 'Aulas de Dança', 'Aulas de Dança1.jpeg', 130.00, 2, 26, '2025-11-24 02:55:46'),
(42, 42, '4', 'Aulas de Futebol', 'futebolCompra1.png', 150.00, 2, 26, '2025-11-24 03:00:51'),
(43, 43, '4', 'Aulas de Futebol', 'futebolCompra1.png', 150.00, 3, 27, '2025-11-24 03:05:13'),
(44, 44, '4', 'Aulas de Futebol', 'futebolCompra1.png', 150.00, 5, 26, '2025-11-24 03:11:07'),
(45, 45, '1', 'Aulas de Natação', 'natacaoCompra1.png', 120.00, 1, 26, '2025-11-24 03:17:31'),
(46, 46, '3', 'Aulas de Dança', 'Aulas de Dança1.jpeg', 130.00, 5, 26, '2025-11-24 03:19:54'),
(47, 47, '1', 'Aulas de Natação', 'natacaoCompra1.png', 120.00, 2, 26, '2025-11-24 03:28:03');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_category` varchar(108) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_image2` varchar(255) DEFAULT NULL,
  `product_image3` varchar(255) DEFAULT NULL,
  `product_image4` varchar(255) DEFAULT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_special_offer` int(2) DEFAULT NULL,
  `product_color` varchar(108) DEFAULT NULL,
  `product_view` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_image2`, `product_image3`, `product_image4`, `product_price`, `product_special_offer`, `product_color`, `product_view`) VALUES
(1, 'Aulas de Natação', 'esporte_aquatico', 'Aulas de Natação e Esportes Aquáticos', 'natacaoCompra1.png', 'natacaoCompra2.png', 'natacaoCompra3.png', 'natacaoCompra4.png', 120.00, 0, 'Azul', 'swimmingCourse'),
(2, 'Aulas de Karatê', 'esporte_combate', 'aulas de karatê e artes marciais', 'karateCompra1.png', 'karateCompra2.png', 'karateCompra3.png', 'karateCompra4.png', 180.00, 0, 'Amarelo', 'karateCourse'),
(3, 'Aulas de Dança', 'esporte_danca', 'aulas de dança e movimentos corporais', 'Aulas de Dança1.jpeg', 'Aulas de Dança2.jpeg', 'Aulas de Dança3.jpeg', 'Aulas de Dança4.jpeg', 130.00, 0, 'Rosa', 'danceCourse'),
(4, 'Aulas de Futebol', 'esporte_bola', 'Aulas de Futebol ministradas pelo professor Eduardo', 'futebolCompra1.png', 'futebolCompra2.png', 'futebolCompra3.png', 'futebolCompra4.png', 150.00, 0, 'Roxo', 'soccerCourse');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `url_address` varchar(60) NOT NULL,
  `username` varchar(108) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `oauth_provider` varchar(50) DEFAULT NULL,
  `oauth_uid` varchar(255) DEFAULT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `url_address`, `username`, `email`, `password`, `oauth_provider`, `oauth_uid`, `picture`, `date`) VALUES
(26, 'VYMAtz0fk0mh', 'Tiago Casale Budin', 'casaletiago@gmail.com', '$2y$10$W//BihRAzanZY/JChJB9m.1bl7q/w/HQ.6AweJJwMHVxLS6ae4VA6', 'google', '109714079481307792277', 'https://lh3.googleusercontent.com/a/ACg8ocINzYLaZ3RpTsDp_W98sqI0DIQ31sV6KpxsICqMdRWa6uWd3n-HpA=s96-c', '2025-11-21 18:14:30'),
(27, '8UxrwLusDYm0vo3qCXbW51ewaeNtinPNrjIB22PA5', 'Sueli Aparecida Casale', 'suelicasalejau@yahoo.com.br', '$2y$10$V/FjmARqcO0kLhNl0KmiveSERUN8vaJUK7lObaI4Z417cpxCWVhh.', NULL, NULL, NULL, '2025-11-24 03:03:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `UX_Constraint` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
