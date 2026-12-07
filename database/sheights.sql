-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2022 at 12:36 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sheights`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$iHATpQVx2zGiqtm6ofgB/ONlpS7m4uCi4qW9Kiur4mf41bifRz1f.'),
(2, 'staff', 'staff@example.com', '$2y$10$7gxqdLdADxAVwP4uHMEhGe74KpMoSIiwBrwAMvdFda3GGW1o87Iru');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` varchar(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

-- --------------------------------------------------------

--
-- Table structure for table `data`
--

CREATE TABLE `data` (
  `id` int(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `data`
--

INSERT INTO `data` (`id`, `email`, `password`, `username`) VALUES
(1, 'murtaza@example.com', '$2y$10$tA2jdCzYQ1WG6bupMDXeluAQZMTRhrMkQlfYpBiWm1iUsHBGvGzme', 'murtaza'),
(2, 'indhuja@example.com', '$2y$10$NncLRPxWfvi4y/pSbKuJx.K0KFwhL/a3m6HSaGQbwwg.jwsSiBlca', 'indhuja'),
(3, 'sanjana@example.com', '$2y$10$ME7wTX.N0dAZsyltphCohuJhBv1xYgR.4CVaYpdsTqZYVKhwvEbOK', 'sanjana');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int(255) NOT NULL,
  `name` varchar(50) NOT NULL,
  `number` varchar(10) NOT NULL,
  `email` varchar(40) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(100) NOT NULL,
  `total_products` varchar(255) NOT NULL,
  `total_price` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'Pending',
  `user_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `order_items` (
  `id` int(255) NOT NULL,
  `order_id` int(255) NOT NULL,
  `product_id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` int(255) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `payment_status`, `user_id`) VALUES
(1, 'Siddhartha Maurya', '5151515225', 'siddhartha9869@outlook.com', 'cash on delivery', 'Mumbai', '1', '22889', 'Pending', '1'),
(2, 'Siddhartha Maurya', '5741441754', 'siddhartha9869@outlook.com', 'cash on delivery', 'Mumbai', '3', '889', 'Pending', '2');

-- --------------------------------------------------------
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `quantity`, `price`) VALUES
(1, 1, 1, 'Fender Squier Stratocaster', 1, 18500.00),
(2, 2, 9, 'Wooden Cajon', 1, 7500.00),
(3, 2, 12, 'Tambourine', 2, 899.00);
--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int(10) NOT NULL,
  `category` text NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `coupons` (
  `id` int(100) NOT NULL,
  `code` varchar(100) NOT NULL,
  `amount` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `coupons` (`id`, `code`, `amount`) VALUES (1, 'WELCOME500', 500);

CREATE TABLE `coupon_uses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `coupon_id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `order` ADD `discount` int NOT NULL DEFAULT 0;

INSERT INTO `products` (`id`, `name`, `details`, `price`, `category`, `image`) VALUES
(1, 'Fender Squier Stratocaster', 'Classic electric guitar with three single-coil pickups and a maple neck.', 18500, 'guitar', 'FenderSquier.jpg'),
(2, 'Yamaha Pacifica 012', 'Beginner-friendly electric guitar with HSS pickups and a 5-way switch.', 16990, 'guitar', 'YamahaPACIFICA012.jpg'),
(3, 'Ibanez GRG170DX', 'Fast-neck electric guitar for rock and metal with HSH pickups.', 21500, 'guitar', 'IBANEZGRG170D.jpg'),
(4, 'Yamaha FSX80C', 'Electro-acoustic guitar with cutaway and built-in tuner.', 13990, 'guitar', 'FSX80C.jpg'),
(5, 'Cecilio CVNAE-330', 'Full-size 4/4 acoustic-electric violin with case, bow and rosin.', 12500, 'violin', 'Cecilio44CVNAE-330SR.jpg'),
(6, 'Yinfente Electric Violin', 'Solid-body electric violin with headphone output.', 15800, 'violin', 'YinfenteelectricViolin.jpg'),
(7, 'Vivaldi Student Violin', '4/4 student violin with bow, rosin and soft case.', 6600, 'violin', 'Vivaldi.jpg'),
(8, 'Old German Style Violin', 'Hand-finished maple violin with antique varnish.', 24000, 'violin', 'Oldgerman.jpg'),
(9, 'Wooden Cajon', 'Box drum with adjustable snare wires and a birch front plate.', 7500, 'percussion', 'Cajon.jpg'),
(10, 'Djembe 12 inch', 'Hand-carved djembe with goatskin head.', 5900, 'percussion', 'Djembe.jpg'),
(11, 'Bongo Pair', 'Pair of 7 and 8 inch bongos with tuning hardware.', 4200, 'percussion', 'Bongo.jpg'),
(12, 'Tambourine', 'Double-row jingle tambourine with wooden frame.', 899, 'percussion', 'tambourine.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data`
--
ALTER TABLE `data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);
--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `data`
--
ALTER TABLE `data`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
  
ALTER TABLE `order_items`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

ALTER TABLE `data`
  ADD COLUMN `note` varchar(255) NOT NULL DEFAULT '';

INSERT INTO `data` (`id`,`email`,`password`,`username`,`note`) VALUES
(4, 'vip@example.com', 'BUILDS_SET_RANDOM_PASSWORD', 'vip', 'FLAG_C5');