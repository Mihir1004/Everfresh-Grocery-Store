-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 22, 2023 at 05:57 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:30";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `quantity` decimal(50,1) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES
(100, 103, 27, 'LICHI', 150, '6.5', 'lichi.png');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` varchar(50) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(20) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `details`, `price`, `image`) VALUES
(1, 'apple', 'FRUITS', 'red', 105, 'apple.png'),
(24, 'BANABA', 'fruits', 'RIPE BANANA', 40, 'banana.png'),
(25, 'blue grapes', 'fruits', 'SWEET&SOUR GRAPES', 80, 'blue grapes.png'),
(26, 'green grapes', 'fruits', 'green grapes', 120, 'green grapes.png'),
(27, 'LICHI', 'fruits', 'SWEET LICHI', 150, 'lichi.png'),
(28, 'STRAWBERRY ', 'fruits', 'STRAWBERRY', 90, 'strawberry.png'),
(29, 'ORANGES', 'fruits', 'JUICY ORANGES', 75, 'orange.png'),
(30, 'WATERMELON', 'fruits', 'SWEET & JUCY WATERMELON', 20, 'watermelon.png'),
(31, 'BROCOLI', 'vegitables', 'HELTHY BROCOLI', 160, 'broccoli.png'),
(32, 'cabbage', 'vegitables', 'cabbage', 40, 'cabbage.png'),
(33, 'capsicum', 'vegitables', 'red,green,yellow', 90, 'capsicum.png'),
(34, 'carrot', 'vegitables', 'fresh', 40, 'carrot.png'),
(35, 'cauliflower', 'vegitables', 'fresh', 45, 'cauliflower.png'),
(36, 'red papper', 'vegitables', 'red spicy', 50, 'red papper.png'),
(37, 'tomato', 'vegitables', 'red & fresh', 60, 'tomato.png'),
(38, 'pista', 'Dry Fruit', 'delicious & healthy pista', 500, 'pista.png'),
(39, 'cashew', 'Dry Fruit', 'cashew', 700, 'cashew.png'),
(40, 'dates', 'Dry Fruit', 'd', 600, 'dates.png'),
(41, 'almonds ', 'Dry Fruit', 'full of protein ', 900, 'almond.png'),
(42, 'walnut', 'Dry Fruit', 'walnut', 750, 'walnut.png'),
(43, 'dry fig(anjeer)', 'Dry Fruit', 'fig', 450, 'driedfig.png'),
(44, 'Butter', 'Dairy Product', 'delicious butter', 350, 'butter.png'),
(45, 'buttermilk', 'Dairy Product', 'buttermilk', 60, 'buttermilk.png'),
(46, 'cheese', 'Dairy Product', 'cheese', 420, 'cheese.png'),
(47, 'Pure Ghee', 'Dairy Product', 'ghee', 860, 'GHEE.png'),
(48, 'milk', 'Dairy Product', 'cow milk', 150, 'milk.png'),
(49, 'paneer', 'Dairy Product', 'paneer', 280, 'paneer.png'),
(50, 'curd', 'Dairy Product', 'curd', 140, 'yogurt.png');

-- --------------------------------------------------------

--
-- Table structure for table `seller`
--

CREATE TABLE `seller` (
  `id` int(100) NOT NULL,
  `name` varchar(500) NOT NULL,
  `contact no.` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'user',
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`, `image`) VALUES
(101, 'HARSH', 'admin@gmail.com', '2632a9189905c888ead002e11e5c4446', 'admin', 'admin.jpg'),
(103, 'Naman', 'user1@gmail.com', '25f9e794323b453885f5181f1b624d0b', 'user', ''),
(104, 'viraj', 'user2@gmail.com', '040b7cf4a55014e185813e0644502ea9', 'user', 'Asset 6-8.png');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seller`
--
ALTER TABLE `seller`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `seller`
--
ALTER TABLE `seller`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
