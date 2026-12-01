-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 12, 2026 at 08:14 AM
-- Server version: 8.0.26
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlinefood`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'rupali', 'rupali123');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_cs_0900_ai_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Pizza', 'Different types of delicious pizzas', '2026-09-28 11:48:06'),
(2, 'Burger', 'Fresh and tasty burgers', '2026-09-28 11:49:53'),
(3, 'cakes', 'Delicious Chinese food items', '2026-09-28 11:51:40'),
(6, 'South Indian', 'south indian cuisine features vibrant vegetarian and non-vegetarian dishes loaded with fresh coconut,curry leaves,mustard seeds, and tangy tamarind.', '2026-10-09 08:27:43'),
(7, 'Noodles', 'burger is testy', '2026-10-15 09:42:06'),
(8, 'Fast Food', 'Delicious fast food prepared with fresh ingredients.', '2026-10-29 06:41:25');

-- --------------------------------------------------------

--
-- Table structure for table `contact us`
--

DROP TABLE IF EXISTS `contact us`;
CREATE TABLE IF NOT EXISTS `contact us` (
  `contact_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `contact_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`contact_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact us`
--

INSERT INTO `contact us` (`contact_id`, `name`, `email`, `message`, `contact_date`) VALUES
(1, 'rupali', 'rupali@gmail.com', 'I wnat to know about your food menu.', '2026-09-30 10:39:15'),
(2, 'priya', 'priya@gmail.com', 'Please tell me about the delivery time.', '2026-09-30 10:42:15'),
(3, 'Aman', 'aman@gmail.com', 'I have a question about my order.', '2026-09-30 10:44:38'),
(4, 'Neha', 'neha@gmail.com', 'Please provide information about payment options.', '2026-09-30 10:47:44'),
(5, 'yogita sharma', 'yogita@email.com', 'I have not received my order yet. Please help me .', '2026-10-09 09:48:13'),
(6, 'neha rathore', 'neharathore@email.com', 'Hello Online Food Team!\r\n\r\nI am a regular visitor of your website. I would like to know about your latest food items, special discounts, and delivery services. I hope you will continue to improve your services and provide customers with a wonderful food ordering experience.\r\n\r\nThank you for your support!', '2026-10-09 10:00:15');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
CREATE TABLE IF NOT EXISTS `customer` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `contact` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `contact`, `email`, `address`, `created_at`, `password`) VALUES
(1, 'Rupali', '9876543210', 'rupali@gmail.com', 'Bhopal,Madhya Pradesh', '2026-09-28 11:58:16', '123'),
(2, 'Neha', '9876543211', 'neha@gmail.com', 'Indore,Madhya Pradesh', '2026-09-28 11:59:51', '456'),
(3, 'Priya', '9876543212', 'priya@gmail.com', 'Jabalpur,Madhya Pradesh', '2026-09-28 12:01:37', '789'),
(4, 'Anjali', '9876543213', 'anjali@gmail.com', 'Ujjain, Madhya Pradesh', '2026-09-28 12:03:24', '987'),
(9, 'rani', '9876789654', 'rani@email.com', 'shanti colony ujjain m.p', '2026-10-06 08:47:06', '$2y$10$sdK8BzVpQOKnMgz7z/BAk.clb9ZEMLNrYRabRcUB0/QJLqboHE2ZO'),
(10, 'sonu', '9843215164', 'sonu@email.com', 'new road ujjain', '2026-10-06 11:15:50', '$2y$10$IPWGB/ZIr5KpGW7iQNTUsulJmXjFuSUYg2ZjobpZyjr9Fnkv1lBRa'),
(11, 'nesha', '9867543432', 'nesha@gmail.com', 'shanti colony ujjain m.p', '2026-10-06 11:34:06', '$2y$10$1u1c5evRAzVu4sHVQoBeHO.i4ESlYXi..kU/5gdCD87/JjDj0bEvm'),
(12, 'ram', '7654323456', 'ram@email.com', 'sai colony ujjain', '2026-10-06 11:37:51', '$2y$10$zN2vZfLUAmK.oHybAR3cM.tcg8gts45XswN1eA8u.bdaxdr5UHdKq'),
(13, 'seeta', '7685432123', 'seeta@email.com', 'ram colony', '2026-10-07 11:06:28', '$2y$10$yN2cS6to8vrK0Ko8XAb0ruQpnP0UO2pdoE9kK6zJ4FM5VnS4jg4aO'),
(14, 'divya', '4356542311', 'divya@email.com', 'green city ujjain m.p.\r\n\r\n', '2026-10-07 11:45:57', '$2y$10$7CDFCsr2tc8A8wwwdvR8E.lns2JYtgrj9nve7f1FBXdBMNf65GLPe'),
(15, 'ritu ', '3423456787', 'ritu@email.com', 'vicram colony ujjain m.p.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '2026-10-08 11:46:12', '$2y$10$KWamq.A6XKEj7/G30qMQVefCY6K98SlRk9Yklmhikdr4K74TTAjny'),
(16, 'riya', '9876543212', 'riya@email.com', 'jai singh pura ujjain m.p.', '2026-10-14 12:00:40', '$2y$10$ag0ERCw.eZf87UcNpsxe/eIZUehlXxw6EFxActd0fqaryy50ORb9O'),
(17, 'nisha', '4352167879', 'nisha@email.com', 'capital building ujjain m.p.', '2026-10-15 08:55:27', '$2y$10$UkqxIKDdDpnaazvTGQ5d4eBvX/eQe4HiDmN4rTQNEF2PEvNp1/iLS'),
(18, 'simran', '9876543212', 'simran@email.com', 'ujjain m.p.', '2026-10-15 09:49:07', '$2y$10$Wo2fvU0g5OezbZhhN1jXdOeMVY6TaYe.2/G0BEh04QTeEcLbFgGre'),
(19, 'Rohan', '6789054321', 'rohan@email.com', 'Indore M.P.', '2026-10-15 12:20:57', '$2y$10$dDFMiVEbwWqr6H.9uWrIAuvacph.uXpz3nNJ6f77KnhfUyXHDcoE.');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `order_date` date NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(20) CHARACTER SET armscii8 COLLATE armscii8_general_ci NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_id`, `quantity`, `order_date`, `price`, `total_amount`, `status`) VALUES
(1, 1, 1, 2, '2026-09-30', '120.00', '240.00', 'Delivered'),
(2, 2, 2, 1, '2026-09-30', '250.00', '250.00', 'Delivered'),
(3, 3, 3, 3, '2026-09-30', '100.00', '300.00', 'Delivered'),
(4, 4, 4, 1, '2026-09-30', '350.00', '350.00', 'Delivered'),
(5, 12, 4, 2, '2026-10-06', '180.00', '360.00', 'Delivered'),
(6, 13, 3, 3, '2026-10-07', '150.00', '450.00', 'Delivered'),
(7, 14, 3, 5, '2026-10-07', '150.00', '750.00', 'Delivered'),
(8, 15, 7, 1, '2026-10-08', '400.00', '400.00', 'Delivered'),
(9, 15, 7, 5, '2026-10-08', '400.00', '2000.00', 'Delivered'),
(10, 16, 8, 3, '2026-10-14', '350.00', '1050.00', 'Delivered'),
(11, 16, 8, 1, '2026-10-14', '350.00', '350.00', 'Delivered'),
(12, 16, 4, 4, '2026-10-14', '180.00', '720.00', 'Delivered'),
(13, 16, 4, 1, '2026-10-14', '180.00', '180.00', 'Delivered'),
(14, 17, 2, 2, '2026-10-15', '120.00', '240.00', 'Delivered'),
(15, 17, 2, 2, '2026-10-15', '120.00', '240.00', 'Delivered'),
(16, 17, 3, 5, '2026-10-15', '150.00', '750.00', 'Delivered'),
(17, 18, 7, 6, '2026-10-15', '400.00', '2400.00', 'Delivered'),
(18, 17, 7, 1, '2026-10-15', '400.00', '400.00', 'Delivered'),
(19, 19, 2, 1, '2026-10-15', '120.00', '120.00', 'Delivered'),
(20, 19, 8, 1, '2026-10-17', '350.00', '350.00', 'Delivered'),
(21, 17, 7, 1, '2026-10-24', '400.00', '400.00', 'Delivered'),
(22, 20, 8, 4, '2026-10-28', '350.00', '1400.00', 'Delivered'),
(23, 17, 2, 1, '2026-10-31', '120.00', '120.00', 'Delivered'),
(24, 17, 2, 1, '2026-10-31', '120.00', '120.00', 'Delivered'),
(25, 17, 4, 1, '2026-10-31', '180.00', '180.00', 'Delivered'),
(26, 17, 3, 1, '2026-10-31', '150.00', '150.00', 'Delivered'),
(27, 17, 3, 1, '2026-10-31', '150.00', '150.00', 'Delivered'),
(28, 17, 4, 1, '2026-10-31', '180.00', '180.00', 'Delivered'),
(29, 17, 4, 1, '2026-10-31', '180.00', '180.00', 'Delivered');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `category_id` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `stock` int DEFAULT '0',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `quality` varchar(50) NOT NULL,
  `manufacture_date` date DEFAULT NULL,
  `expired_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `restaurants_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `price`, `stock`, `description`, `quality`, `manufacture_date`, `expired_date`, `created_at`, `image`, `restaurants_id`) VALUES
(1, 'Margherita Pizza', 1, '250.00', 20, 'Fresh Cheese and tomato pizza', 'Fresh', '2026-09-03', '2026-10-03', '2026-09-28 12:26:24', 'margherita pizza.jpg', 1),
(2, 'Veg Burger', 2, '120.00', 23, 'Fresh vegetable burger', 'Fresh', '2026-09-30', '2026-10-03', '2026-09-28 12:16:26', 'veg burger.jpg', 2),
(3, 'Veg Noodles', 7, '150.00', 20, 'Delicious vegetable noodles', 'Fresh', '2026-09-30', '2026-10-03', '2026-09-28 12:26:24', 'veg noodles.jpg', 3),
(4, 'Chocolate Cake', 3, '180.00', 30, 'Soft chocolate cake', 'Premium', '2026-09-30', '2026-10-03', '2026-09-28 11:58:16', 'product_8d9971dffa6d0166.jpg', 4);

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

DROP TABLE IF EXISTS `restaurants`;
CREATE TABLE IF NOT EXISTS `restaurants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `name`, `phone`, `email`, `address`, `image`, `created_at`) VALUES
(1, 'Food Corner', '9876543210', 'foodcorner@gmail.com', 'Bhopal', 'food corner.jpg', '2026-09-28 12:26:24'),
(2, 'Burger House', '9876543211', 'burgerhouse@gmail.com', 'Indore', 'burger house.jpg', '2026-09-28 12:28:18'),
(3, 'Chinese Restaurant', '9876543212', 'chineserestaurant@gmail.com', 'Jabalpur', 'chinese.jpg', '2026-09-28 12:30:05'),
(4, 'Sweet Bakery', '9876543213', 'sweetbakery@gmail.com', 'Ujjain', 'restaurant_933f43823683520f.jpg', '2026-09-28 12:31:50');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
