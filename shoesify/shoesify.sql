-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 15, 2024 at 03:43 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shoesify`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `address_line1` varchar(255) DEFAULT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`) VALUES
(8, 1, 'This Is Street Address', '', 'CITY', 'STATE', '999999', 'Singapore'),
(9, 1, 'This is my second address!', NULL, 'Singapore', 'SIngapore', '123123', 'Singapore'),
(10, 3, 'Anggg', NULL, 'Waaaa', 'Laaaaaa', '50000', 'Sooooo'),
(11, 1, 'Ang Mo kio', '', 'Ang mo kio 2', 'Singapore', '123123', 'Singapore');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `name`, `created_at`) VALUES
(4, 'admin', '$2y$10$87XGRzqEYyd6s6qEyFHFWOTDofGZY.x.2lJCAFK3LK89qnlJ6AFdS', 'admin@shoesify.com', 'Admin User', '2024-11-07 02:23:07');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` datetime NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`, `status`) VALUES
(1, 'Test User', 'test@example.com', 'Test Subject', 'This is a test message', '2024-11-06 21:46:03', 'new'),
(2, 'ahhben', 'pleasework@gmail.com', 'pleasework la', 'pleaseseee', '2024-11-06 21:49:43', 'new'),
(3, 'hello hello', 'pleasetry@gmail.com', 'please work ', 'i love this web app', '2024-11-06 21:50:01', 'new'),
(4, 'asdfasf', 'asfasf@gmail.com', 'sdkgjlk', 'jsdklajadklfkladjladsfbdab', '2024-11-06 21:56:30', 'new'),
(5, 'ben', 'benjamin1623@gmail.com', 'been', 'hello this', '2024-11-11 10:35:36', 'new');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Order Confirmed','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `shipping_address_id` int(11) DEFAULT NULL,
  `confirmation_token` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `order_date`, `shipping_address_id`, `confirmation_token`) VALUES
(6, 1, 129.99, 'Pending', '2024-11-08 14:51:20', 8, NULL),
(7, 1, 229.99, 'Pending', '2024-11-08 16:47:09', 8, NULL),
(8, 1, 129.99, 'Pending', '2024-11-08 16:53:29', 8, 'd2c5c63943fa90d0ec8dbdbac86e22a1d40beae275e9f4499b0616538168866f'),
(9, 1, 169.99, 'Pending', '2024-11-08 16:57:37', 8, '602dc07c6affa50b0fdc2d5d8d9219fcea9dba852771579f8fc84bdc80b94c27'),
(10, 1, 129.99, 'Pending', '2024-11-08 16:59:52', 8, 'b2dcbf979e4ca2ad9961250df5f18da47237b145ffd06c2cd38c1473feaaadc0'),
(11, 1, 189.99, 'Order Confirmed', '2024-11-08 17:00:57', 8, '63ed9b3811259b7f45be172d2794e05e7d0fc6598bee847224dc8860f5a80d80'),
(12, 1, 129.99, 'Order Confirmed', '2024-11-08 17:05:06', 8, '7e93da935c2910170422e5f7b0c6a238e93fd89b43a1e9e7b981c2da64c2d0b7'),
(13, 1, 199.99, 'Pending', '2024-11-08 17:12:00', 8, '4553f3f78a52e06520d6b9da83bce6d1bc5556e542be0e34406a17253c8b6426'),
(20, 1, 399.98, 'Pending', '2024-11-09 07:42:52', 8, '44d13b3d716a0da9197a262e40aa26e1383bb094915ab38fde9a448ed1b8d7e6'),
(21, 1, 399.98, 'Pending', '2024-11-09 07:44:58', 8, '887e4a649dbd895a3ece89c37ee8b4626c27407df835a95a6651885a560b9d7c'),
(22, 1, 199.99, 'Order Confirmed', '2024-11-09 07:51:06', 8, '8296bd12c5c5f6d7543a8e8782b184ffea947d562281890d1964b2c2a4d947cd'),
(23, 1, 199.99, 'Cancelled', '2024-11-09 07:55:50', 8, 'a18aeec553bf5b4e2c5670674424cea879719f30f0fba6ce8d557d1b9b5bc5bf'),
(24, 1, 429.98, 'Shipped', '2024-11-09 18:01:04', 8, 'ed53fc525c9f09cae9f89f7d5eb78407a8bf9b020910f9bbc65f7dba3504e444'),
(25, 1, 399.98, 'Pending', '2024-11-10 08:33:31', 9, '75e730f78bef5dae47b19ce20a899c2db7d5850266eaa29321021c8b00565323'),
(26, 1, 259.98, 'Pending', '2024-11-10 09:09:35', 9, '3a7a3d70070e2832d81cb41eb74e2833ff3d5086c92e50f1e9521b90dc0a5c1a'),
(27, 1, 229.99, 'Pending', '2024-11-10 09:17:08', 9, '4d81d0ba22a17afb2a2fd1ba85f976787f2b32e94eb5f017e1ccbca95784c88b'),
(28, 1, 129.99, 'Pending', '2024-11-10 09:21:27', 9, '6142f1eda6c3155000340f31b38c2358ca709ef53da2374e5e31badb28bcced0'),
(29, 3, 769.96, 'Order Confirmed', '2024-11-10 15:02:18', 10, '63469f6f1e3fb274304d5e9a034827633a94634a10662063d1584fda70c896a9'),
(30, 3, 2299.90, 'Order Confirmed', '2024-11-10 15:04:32', 10, '90a4cfbea75f0608361f861ba8fd5d2420ac9eb3eb9760b7cf9353bc1e5bf508'),
(31, 3, 519.96, 'Pending', '2024-11-10 15:08:11', 10, '0634d26cd0c5c2b7f88b99d4273146657f36bc2f45e38f862a6d58cc4137d1cc'),
(32, 1, 999.95, 'Order Confirmed', '2024-11-10 15:14:50', 9, '08bef15999e639b6cb5f12354a1d5bae3c8db249e094b678823c20011a3242c6'),
(33, 1, 199.99, 'Order Confirmed', '2024-11-10 15:18:21', 9, '4b6a282d7e79086e8ddd5aadc5bc2b47771ada6d017e418b8ed3a75e105efb4b'),
(34, 1, 199.99, 'Pending', '2024-11-10 15:20:35', 9, 'de50ee7954f3d8d53c26b8811b5e99cdb8362261366a55af9fe52b253c177886'),
(35, 1, 399.98, 'Pending', '2024-11-10 15:21:14', 9, 'cf03682ee54be3816eab80ade2e487a28b9feae780e3c2658773fdb0dea7cadb'),
(36, 1, 0.00, 'Order Confirmed', '2024-11-10 15:21:18', 9, '0053eb53724523702a121562b853ef711dda9c8f76c4ad398629feef8475f4cc'),
(37, 1, 949.95, 'Order Confirmed', '2024-11-10 15:25:19', 9, '8f9fdeb7af69a3e42b5b50a1c4916d9f0a4d7304076c25b89e36e2352d819c74'),
(38, 1, 199.99, 'Order Confirmed', '2024-11-10 18:02:42', 9, '0fd6a65a98f969cb9c75bc76deee5b84ca9c18aa45200920d0c4672e6bd5a3fc'),
(39, 1, 969.93, 'Delivered', '2024-11-11 02:33:35', 11, '88f70098d5767c946b5e7825a4449250da604305568c9f48d9f21317a957cc31'),
(40, 1, 479.97, 'Shipped', '2024-11-11 02:58:57', 8, 'b424319a16ad0994b48b03e36735947d00730c87058f76d1088c2468e8afd5f3'),
(41, 1, 569.97, 'Order Confirmed', '2024-11-12 12:36:37', 11, '7dfc5e8964de26722dbd4264113ff1a5ac103480c090c104615e3c6e2adc2764'),
(42, 1, 579.97, 'Pending', '2024-11-15 07:10:47', 11, '83b2eb8f822597f5e1ff1a137c411fbc90b7a08063497945cd0da3c6351a8843');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `size`, `quantity`, `price`) VALUES
(9, 6, 24, 38, 1, 129.99),
(10, 7, 3, 40, 1, 229.99),
(11, 8, 16, 38, 1, 129.99),
(12, 9, 28, 38, 1, 169.99),
(13, 10, 34, 38, 1, 129.99),
(14, 11, 19, 38, 2, 189.99),
(15, 12, 24, 38, 1, 129.99),
(16, 13, 13, 40, 1, 199.99),
(24, 20, 11, 40, 1, 199.99),
(25, 20, 11, 41, 1, 199.99),
(26, 21, 6, 40, 1, 199.99),
(27, 21, 6, 41, 1, 199.99),
(28, 22, 11, 40, 1, 199.99),
(29, 23, 1, 40, 1, 199.99),
(30, 24, 3, 40, 1, 229.99),
(31, 24, 11, 40, 1, 199.99),
(32, 25, 11, 41, 2, 199.99),
(33, 26, 24, 38, 1, 129.99),
(34, 26, 24, 40, 1, 129.99),
(35, 27, 9, 41, 1, 229.99),
(36, 28, 24, 38, 1, 129.99),
(37, 29, 1, 41, 1, 199.99),
(38, 29, 33, 39, 3, 189.99),
(39, 30, 2, 40, 9, 229.99),
(40, 30, 2, 42, 1, 229.99),
(41, 31, 15, 38, 4, 129.99),
(42, 32, 1, 41, 1, 199.99),
(43, 32, 1, 40, 4, 199.99),
(44, 33, 1, 40, 1, 199.99),
(45, 34, 1, 41, 1, 199.99),
(46, 35, 6, 40, 1, 199.99),
(47, 35, 6, 46, 1, 199.99),
(48, 37, 23, 39, 5, 189.99),
(49, 38, 6, 41, 1, 199.99),
(50, 39, 26, 39, 3, 149.99),
(51, 39, 24, 39, 3, 129.99),
(52, 40, 7, 41, 2, 159.99),
(53, 41, 4, 42, 3, 189.99),
(54, 42, 11, 41, 1, 199.99),
(55, 42, 19, 38, 1, 189.99),
(56, 42, 4, 42, 1, 189.99);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_group_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `gender` enum('Men','Women','Unisex') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_group_id`, `product_name`, `color`, `gender`, `description`, `price`, `created_at`) VALUES
(1, 1, 'Chelsea Boots', 'Grey', 'Men', 'Chelsea Boots in Grey color', 199.99, '2024-11-04 18:46:04'),
(2, 2, 'Oxford Wingtip Life', 'Black', 'Men', 'Oxford Wingtip Life in Black color', 229.99, '2024-11-04 18:46:04'),
(3, 3, 'Derby Longwing', 'Black', 'Men', 'Derby Longwing in Black color', 229.99, '2024-11-04 18:46:04'),
(4, 4, 'Oxford Captoe Life', 'Brown', 'Men', 'Oxford Captoe Life in Brown color', 189.99, '2024-11-04 18:46:04'),
(5, 5, 'Oxford Blucher', 'Black', 'Men', 'Oxford Blucher in Black color', 189.99, '2024-11-04 18:46:04'),
(6, 1, 'Chelsea Boots', 'Black', 'Men', 'Chelsea Boots in Black color', 199.99, '2024-11-04 18:46:04'),
(7, 6, 'Loafers Penny', 'Black', 'Men', 'Loafers Penny in Black color', 159.99, '2024-11-04 18:46:04'),
(8, 7, 'Chukka Captoe', 'Brown', 'Men', 'Chukka Captoe in Brown color', 199.99, '2024-11-04 18:46:04'),
(9, 2, 'Oxford Wingtip Life', 'Grey', 'Men', 'Oxford Wingtip Life in Grey color', 229.99, '2024-11-04 18:46:04'),
(10, 8, 'Derby Wingtip', 'Wine Red', 'Men', 'Derby Wingtip in Wine Red color', 169.99, '2024-11-04 18:46:04'),
(11, 1, 'Chelsea Boots', 'Tan', 'Men', 'Chelsea Boots in Tan color', 199.99, '2024-11-04 18:46:04'),
(12, 2, 'Oxford Wingtip Life', 'Brown', 'Men', 'Oxford Wingtip Life in Brown color', 229.99, '2024-11-04 18:46:04'),
(13, 7, 'Chukka Captoe', 'Tan', 'Men', 'Chukka Captoe in Tan color', 199.99, '2024-11-04 18:46:04'),
(14, 9, 'Loafers Slippers Life', 'Black', 'Men', 'Loafers Slippers Life in Black color', 159.99, '2024-11-04 18:46:04'),
(15, 10, 'Billy Short', 'Black', 'Women', 'Billy Short in Black color', 129.99, '2024-11-04 18:46:04'),
(16, 11, 'Sienna Ballet', 'Brown', 'Women', 'Sienna Ballet in Brown color', 129.99, '2024-11-04 18:46:04'),
(17, 12, 'Veronica Bootie', 'Tan', 'Women', 'Veronica Bootie in Tan color', 189.99, '2024-11-04 18:46:04'),
(18, 13, 'Kenzie Venetian', 'Black', 'Women', 'Kenzie Venetian in Black color', 159.99, '2024-11-04 18:46:04'),
(19, 14, 'Terri Zip Ankle Bootie', 'Grey', 'Women', 'Terri Zip Ankle Bootie in Grey color', 189.99, '2024-11-04 18:46:04'),
(20, 12, 'Veronica Bootie', 'Black', 'Women', 'Veronica Bootie in Black color', 189.99, '2024-11-04 18:46:04'),
(21, 15, 'Elyssa Oxford', 'Silver', 'Women', 'Elyssa Oxford in Silver color', 179.99, '2024-11-04 18:46:04'),
(22, 15, 'Elyssa Oxford', 'Black', 'Women', 'Elyssa Oxford in Black color', 169.99, '2024-11-04 18:46:04'),
(23, 14, 'Terri Zip Ankle Bootie', 'Brown', 'Women', 'Terri Zip Ankle Bootie in Brown color', 189.99, '2024-11-04 18:46:04'),
(24, 11, 'Sienna Ballet', 'Black', 'Women', 'Sienna Ballet in Black color', 129.99, '2024-11-04 18:46:04'),
(25, 16, 'Ray Mule', 'Black', 'Women', 'Ray Mule in Black color', 149.99, '2024-11-04 18:46:04'),
(26, 10, 'Terri Penny', 'Brown', 'Women', '', 149.99, '2024-11-04 18:46:04'),
(27, 10, 'Billy Short', 'Brown', 'Women', 'Billy Short in Brown color', 129.99, '2024-11-04 18:46:04'),
(28, 15, 'Elyssa Oxford', 'Brown', 'Women', 'Elyssa Oxford in Brown color', 169.99, '2024-11-04 18:46:04'),
(29, 16, 'Ray Mule', 'Brown', 'Women', 'Ray Mule in Brown color', 149.99, '2024-11-04 18:46:04'),
(30, 18, 'Kelly Cvo Oxford', 'Grey', 'Women', 'Kelly Cvo Oxford in Grey color', 169.99, '2024-11-04 18:46:04'),
(31, 17, 'Terri Penny', 'Black', 'Women', 'Terri Penny in Black color', 149.99, '2024-11-04 18:46:04'),
(32, 18, 'Kelly Cvo Oxford', 'Black', 'Women', 'Kelly Cvo Oxford in Black color', 169.99, '2024-11-04 18:46:04'),
(33, 14, 'Terri Zip Ankle Bootie', 'Black', 'Women', 'Terri Zip Ankle Bootie in Black color', 189.99, '2024-11-04 18:46:04'),
(34, 11, 'Sienna Ballet', 'Red', 'Women', 'Sienna Ballet in Red color', 129.99, '2024-11-04 18:46:04'),
(35, 12, 'Veronica Bootie', 'Brown', 'Women', 'Veronica Bootie in Brown color', 189.99, '2024-11-04 18:46:04');

-- --------------------------------------------------------

--
-- Table structure for table `product_groups`
--

CREATE TABLE `product_groups` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_groups`
--

INSERT INTO `product_groups` (`id`, `name`) VALUES
(1, 'Chelsea Boots'),
(2, 'Oxford Wingtip Life'),
(3, 'Derby Longwing'),
(4, 'Oxford Captoe Life'),
(5, 'Oxford Blucher'),
(6, 'Loafers Penny'),
(7, 'Chukka Captoe'),
(8, 'Derby Wingtip'),
(9, 'Loafers Slippers Life'),
(10, 'Billy Short'),
(11, 'Sienna Ballet'),
(12, 'Veronica Bootie'),
(13, 'Kenzie Venetian'),
(14, 'Terri Zip Ankle Bootie'),
(15, 'Elyssa Oxford'),
(16, 'Ray Mule'),
(17, 'Terri Penny'),
(18, 'Kelly Cvo Oxford');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `angle` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `angle`) VALUES
(1, 1, './assets/img/men/chelsea_boots-grey-angle4.jpg', '4'),
(2, 2, './assets/img/men/oxford_wingtip_life-black.jpg', 'main'),
(3, 2, './assets/img/men/oxford_wingtip_life-black-angle4.jpg', '4'),
(4, 3, './assets/img/men/derby_longwing-black-angle1.jpg', '1'),
(5, 3, './assets/img/men/derby_longwing-black-angle3.jpg', '3'),
(6, 4, './assets/img/men/oxford_captoe_life-brown.jpg', 'main'),
(7, 5, './assets/img/men/oxford_blucher-black-angle4.jpg', '4'),
(8, 3, './assets/img/men/derby_longwing-black-angle2.jpg', '2'),
(9, 6, './assets/img/men/chelsea_boots-black-angle1.jpg', '1'),
(10, 1, './assets/img/men/chelsea_boots-grey-angle2.jpg', '2'),
(11, 2, './assets/img/men/oxford_wingtip_life-black-angle3.jpg', '3'),
(12, 2, './assets/img/men/oxford_wingtip_life-black-angle2.jpg', '2'),
(13, 5, './assets/img/men/oxford_blucher-black-angle1.jpg', '1'),
(14, 1, './assets/img/men/chelsea_boots-grey-angle3.jpg', '3'),
(15, 6, './assets/img/men/chelsea_boots-black-angle2.jpg', '2'),
(16, 1, './assets/img/men/chelsea_boots-grey-angle1.jpg', '1'),
(17, 5, './assets/img/men/oxford_blucher-black-angle3.jpg', '3'),
(18, 2, './assets/img/men/oxford_wingtip_life-black-angle1.jpg', '1'),
(19, 5, './assets/img/men/oxford_blucher-black-angle2.jpg', '2'),
(20, 3, './assets/img/men/derby_longwing-black-angle4.jpg', '4'),
(21, 6, './assets/img/men/chelsea_boots-black-angle3.jpg', '3'),
(22, 4, './assets/img/men/oxford_captoe_life-brown-angle1.jpg', '1'),
(23, 7, './assets/img/men/loafers_penny-black.jpg', 'main'),
(24, 1, './assets/img/men/chelsea_boots-grey.jpg', 'main'),
(25, 8, './assets/img/men/chukka_captoe-brown-angle4.jpg', '4'),
(26, 4, './assets/img/men/oxford_captoe_life-brown-angle3.jpg', '3'),
(27, 4, './assets/img/men/oxford_captoe_life-brown-angle2.jpg', '2'),
(28, 7, './assets/img/men/loafers_penny-black-angle4.jpg', '4'),
(29, 8, './assets/img/men/chukka_captoe-brown-angle1.jpg', '1'),
(30, 7, './assets/img/men/loafers_penny-black-angle1.jpg', '1'),
(31, 8, './assets/img/men/chukka_captoe-brown-angle2.jpg', '2'),
(32, 7, './assets/img/men/loafers_penny-black-angle3.jpg', '3'),
(33, 7, './assets/img/men/loafers_penny-black-angle2.jpg', '2'),
(34, 8, './assets/img/men/chukka_captoe-brown-angle3.jpg', '3'),
(35, 9, './assets/img/men/oxford_wingtip_life-grey.jpg', 'main'),
(36, 3, './assets/img/men/derby_longwing-black.jpg', 'main'),
(37, 6, './assets/img/men/chelsea_boots-black.jpg', 'main'),
(38, 10, './assets/img/men/derby_wingtip-wine_red.jpg', 'main'),
(39, 11, './assets/img/men/chelsea_boots-tan.jpg', 'main'),
(40, 12, './assets/img/men/oxford_wingtip_life-brown.jpg', 'main'),
(41, 11, './assets/img/men/chelsea_boots-tan-angle1.jpg', '1'),
(42, 9, './assets/img/men/oxford_wingtip_life-grey-angle3.jpg', '3'),
(43, 10, './assets/img/men/derby_wingtip-wine_red-angle6.jpg', '6'),
(44, 9, './assets/img/men/oxford_wingtip_life-grey-angle2.jpg', '2'),
(45, 8, './assets/img/men/chukka_captoe-brown.jpg', 'main'),
(46, 13, './assets/img/men/chukka_captoe-tan-angle4.jpg', '4'),
(47, 11, './assets/img/men/chelsea_boots-tan-angle2.jpg', '2'),
(48, 10, './assets/img/men/derby_wingtip-wine_red-angle5.jpg', '5'),
(49, 10, './assets/img/men/derby_wingtip-wine_red-angle4.jpg', '4'),
(50, 13, './assets/img/men/chukka_captoe-tan.jpg', 'main'),
(51, 12, './assets/img/men/oxford_wingtip_life-brown-angle4.jpg', '4'),
(52, 9, './assets/img/men/oxford_wingtip_life-grey-angle1.jpg', '1'),
(53, 14, './assets/img/men/loafers_slippers_life-black.jpg', 'main'),
(54, 11, './assets/img/men/chelsea_boots-tan-angle3.jpg', '3'),
(55, 13, './assets/img/men/chukka_captoe-tan-angle1.jpg', '1'),
(56, 14, './assets/img/men/loafers_slippers_life-black-angle2.jpg', '2'),
(57, 10, './assets/img/men/derby_wingtip-wine_red-angle1.jpg', '1'),
(58, 14, './assets/img/men/loafers_slippers_life-black-angle3.jpg', '3'),
(59, 12, './assets/img/men/oxford_wingtip_life-brown-angle1.jpg', '1'),
(60, 9, './assets/img/men/oxford_wingtip_life-grey-angle4.jpg', '4'),
(61, 11, './assets/img/men/chelsea_boots-tan-angle4.jpg', '4'),
(62, 13, './assets/img/men/chukka_captoe-tan-angle2.jpg', '2'),
(63, 12, './assets/img/men/oxford_wingtip_life-brown-angle3.jpg', '3'),
(64, 14, './assets/img/men/loafers_slippers_life-black-angle1.jpg', '1'),
(65, 10, './assets/img/men/derby_wingtip-wine_red-angle3.jpg', '3'),
(66, 10, './assets/img/men/derby_wingtip-wine_red-angle2.jpg', '2'),
(67, 5, './assets/img/men/oxford_blucher-black.jpg', 'main'),
(68, 12, './assets/img/men/oxford_wingtip_life-brown-angle2.jpg', '2'),
(69, 13, './assets/img/men/chukka_captoe-tan-angle3.jpg', '3'),
(70, 15, './assets/img/female/billy_short-black.jpg', 'main'),
(71, 16, './assets/img/female/sienna_ballet-brown-angle1.jpg', '1'),
(72, 17, './assets/img/female/veronica_bootie-tan-angle3.jpg', '3'),
(73, 18, './assets/img/female/kenzie_venetian-black-angle3.jpg', '3'),
(74, 19, './assets/img/female/terri_zip_ankle_bootie-grey.jpg', 'main'),
(75, 18, './assets/img/female/kenzie_venetian-black-angle2.jpg', '2'),
(76, 20, './assets/img/female/veronica_bootie-black-angle4.jpg', '4'),
(77, 17, './assets/img/female/veronica_bootie-tan-angle2.jpg', '2'),
(78, 16, './assets/img/female/sienna_ballet-brown-angle2.jpg', '2'),
(79, 21, './assets/img/female/elyssa_oxford-silver-angle4.jpg', '4'),
(80, 22, './assets/img/female/elyssa_oxford-black-angle4.jpg', '4'),
(81, 18, './assets/img/female/kenzie_venetian-black-angle1.jpg', '1'),
(82, 21, './assets/img/female/elyssa_oxford-silver.jpg', 'main'),
(83, 17, './assets/img/female/veronica_bootie-tan-angle1.jpg', '1'),
(84, 16, './assets/img/female/sienna_ballet-brown-angle3.jpg', '3'),
(85, 20, './assets/img/female/veronica_bootie-black-angle3.jpg', '3'),
(86, 23, './assets/img/female/terri_zip_ankle_bootie-brown.jpg', 'main'),
(87, 22, './assets/img/female/elyssa_oxford-black-angle1.jpg', '1'),
(88, 21, './assets/img/female/elyssa_oxford-silver-angle1.jpg', '1'),
(89, 18, './assets/img/female/kenzie_venetian-black-angle4.jpg', '4'),
(90, 17, './assets/img/female/veronica_bootie-tan-angle4.jpg', '4'),
(91, 20, './assets/img/female/veronica_bootie-black-angle2.jpg', '2'),
(92, 16, './assets/img/female/sienna_ballet-brown-angle4.jpg', '4'),
(93, 24, './assets/img/female/sienna_ballet-black.jpg', 'main'),
(94, 21, './assets/img/female/elyssa_oxford-silver-angle3.jpg', '3'),
(95, 22, './assets/img/female/elyssa_oxford-black-angle3.jpg', '3'),
(96, 17, './assets/img/female/veronica_bootie-tan.jpg', 'main'),
(97, 21, './assets/img/female/elyssa_oxford-silver-angle2.jpg', '2'),
(98, 22, './assets/img/female/elyssa_oxford-black-angle2.jpg', '2'),
(99, 20, './assets/img/female/veronica_bootie-black-angle1.jpg', '1'),
(100, 25, './assets/img/female/ray_mule-black.jpg', 'main'),
(101, 26, './assets/img/female/terri_penny-brown-angle2.jpg', '2'),
(102, 23, './assets/img/female/terri_zip_ankle_bootie-brown-angle3.jpg', '3'),
(103, 27, './assets/img/female/billy_short-brown-angle2.jpg', '2'),
(104, 19, './assets/img/female/terri_zip_ankle_bootie-grey-angle1.jpg', '1'),
(105, 20, './assets/img/female/veronica_bootie-black.jpg', 'main'),
(106, 27, './assets/img/female/billy_short-brown-angle3.jpg', '3'),
(107, 23, './assets/img/female/terri_zip_ankle_bootie-brown-angle2.jpg', '2'),
(108, 26, './assets/img/female/terri_penny-brown-angle3.jpg', '3'),
(109, 26, './assets/img/female/terri_penny-brown-angle1.jpg', '1'),
(110, 28, './assets/img/female/elyssa_oxford-brown.jpg', 'main'),
(111, 18, './assets/img/female/kenzie_venetian-black.jpg', 'main'),
(112, 29, './assets/img/female/ray_mule-brown-angle4.jpg', '4'),
(113, 27, './assets/img/female/billy_short-brown-angle1.jpg', '1'),
(114, 19, './assets/img/female/terri_zip_ankle_bootie-grey-angle2.jpg', '2'),
(115, 19, './assets/img/female/terri_zip_ankle_bootie-grey-angle3.jpg', '3'),
(116, 23, './assets/img/female/terri_zip_ankle_bootie-brown-angle1.jpg', '1'),
(117, 26, './assets/img/female/terri_penny-brown-angle4.jpg', '4'),
(118, 27, './assets/img/female/billy_short-brown-angle4.jpg', '4'),
(119, 29, './assets/img/female/ray_mule-brown-angle1.jpg', '1'),
(120, 30, './assets/img/female/kelly_cvo_oxford-grey.jpg', 'main'),
(121, 23, './assets/img/female/terri_zip_ankle_bootie-brown-angle4.jpg', '4'),
(122, 29, './assets/img/female/ray_mule-brown-angle2.jpg', '2'),
(123, 19, './assets/img/female/terri_zip_ankle_bootie-grey-angle4.jpg', '4'),
(124, 29, './assets/img/female/ray_mule-brown-angle3.jpg', '3'),
(125, 31, './assets/img/female/terri_penny-black-angle1.jpg', '1'),
(126, 15, './assets/img/female/billy_short-black-angle1.jpg', '1'),
(127, 25, './assets/img/female/ray_mule-black-angle4.jpg', '4'),
(128, 16, './assets/img/female/sienna_ballet-brown.jpg', 'main'),
(129, 32, './assets/img/female/kelly_cvo_oxford-black-angle4.jpg', '4'),
(130, 29, './assets/img/female/ray_mule-brown.jpg', 'main'),
(131, 33, './assets/img/female/terri_zip_ankle_bootie-black-angle1.jpg', '1'),
(132, 31, './assets/img/female/terri_penny-black-angle2.jpg', '2'),
(133, 15, './assets/img/female/billy_short-black-angle2.jpg', '2'),
(134, 33, './assets/img/female/terri_zip_ankle_bootie-black-angle3.jpg', '3'),
(135, 33, './assets/img/female/terri_zip_ankle_bootie-black-angle2.jpg', '2'),
(136, 15, './assets/img/female/billy_short-black-angle3.jpg', '3'),
(137, 33, './assets/img/female/terri_zip_ankle_bootie-black.jpg', 'main'),
(138, 31, './assets/img/female/terri_penny-black-angle3.jpg', '3'),
(139, 32, './assets/img/female/kelly_cvo_oxford-black.jpg', 'main'),
(140, 25, './assets/img/female/ray_mule-black-angle2.jpg', '2'),
(141, 32, './assets/img/female/kelly_cvo_oxford-black-angle2.jpg', '2'),
(142, 32, './assets/img/female/kelly_cvo_oxford-black-angle3.jpg', '3'),
(143, 25, './assets/img/female/ray_mule-black-angle3.jpg', '3'),
(144, 31, './assets/img/female/terri_penny-black-angle4.jpg', '4'),
(145, 27, './assets/img/female/billy_short-brown.jpg', 'main'),
(146, 25, './assets/img/female/ray_mule-black-angle1.jpg', '1'),
(147, 15, './assets/img/female/billy_short-black-angle4.jpg', '4'),
(148, 32, './assets/img/female/kelly_cvo_oxford-black-angle1.jpg', '1'),
(149, 33, './assets/img/female/terri_zip_ankle_bootie-black-angle4.jpg', '4'),
(150, 24, './assets/img/female/sienna_ballet-black-angle2.jpg', '2'),
(151, 34, './assets/img/female/sienna_ballet-red-angle3.jpg', '3'),
(152, 30, './assets/img/female/kelly_cvo_oxford-grey-angle3.jpg', '3'),
(153, 30, './assets/img/female/kelly_cvo_oxford-grey-angle2.jpg', '2'),
(154, 28, './assets/img/female/elyssa_oxford-brown-angle4.jpg', '4'),
(155, 34, './assets/img/female/sienna_ballet-red-angle2.jpg', '2'),
(156, 24, './assets/img/female/sienna_ballet-black-angle3.jpg', '3'),
(157, 24, './assets/img/female/sienna_ballet-black-angle1.jpg', '1'),
(158, 31, './assets/img/female/terri_penny-black.jpg', 'main'),
(159, 34, './assets/img/female/sienna_ballet-red.jpg', 'main'),
(160, 30, './assets/img/female/kelly_cvo_oxford-grey-angle1.jpg', '1'),
(161, 35, './assets/img/female/veronica_bootie-brown-angle4.jpg', '4'),
(162, 34, './assets/img/female/sienna_ballet-red-angle1.jpg', '1'),
(163, 24, './assets/img/female/sienna_ballet-black-angle4.jpg', '4'),
(164, 28, './assets/img/female/elyssa_oxford-brown-angle3.jpg', '3'),
(165, 22, './assets/img/female/elyssa_oxford-black.jpg', 'main'),
(166, 28, './assets/img/female/elyssa_oxford-brown-angle2.jpg', '2'),
(167, 30, './assets/img/female/kelly_cvo_oxford-grey-angle4.jpg', '4'),
(168, 34, './assets/img/female/sienna_ballet-red-angle4.jpg', '4'),
(169, 35, './assets/img/female/veronica_bootie-brown-angle1.jpg', '1'),
(170, 35, './assets/img/female/veronica_bootie-brown-angle3.jpg', '3'),
(171, 28, './assets/img/female/elyssa_oxford-brown-angle1.jpg', '1'),
(172, 35, './assets/img/female/veronica_bootie-brown-angle2.jpg', '2'),
(173, 35, './assets/img/female/veronica_bootie-brown.jpg', 'main'),
(175, 26, 'assets/img/female/terri_penny-brown.jpg', 'main');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

CREATE TABLE `product_sizes` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`id`, `product_id`, `size`, `stock`) VALUES
(8, 2, 40, 10),
(9, 2, 41, 10),
(10, 2, 42, 10),
(11, 2, 43, 10),
(12, 2, 44, 10),
(13, 2, 45, 10),
(14, 2, 46, 10),
(15, 3, 40, 10),
(16, 3, 41, 10),
(17, 3, 42, 10),
(18, 3, 43, 10),
(19, 3, 44, 10),
(20, 3, 45, 10),
(21, 3, 46, 10),
(22, 4, 40, 10),
(23, 4, 41, 10),
(24, 4, 42, 7),
(25, 4, 43, 10),
(26, 4, 44, 10),
(27, 4, 45, 10),
(28, 4, 46, 10),
(29, 5, 40, 10),
(30, 5, 41, 10),
(31, 5, 42, 10),
(32, 5, 43, 10),
(33, 5, 44, 10),
(34, 5, 45, 10),
(35, 5, 46, 10),
(36, 6, 40, 10),
(37, 6, 41, 9),
(38, 6, 42, 10),
(39, 6, 43, 10),
(40, 6, 44, 10),
(41, 6, 45, 10),
(42, 6, 46, 10),
(43, 7, 40, 10),
(44, 7, 41, 8),
(45, 7, 42, 10),
(46, 7, 43, 10),
(47, 7, 44, 10),
(48, 7, 45, 10),
(49, 7, 46, 10),
(50, 8, 40, 10),
(51, 8, 41, 10),
(52, 8, 42, 10),
(53, 8, 43, 10),
(54, 8, 44, 10),
(55, 8, 45, 10),
(56, 8, 46, 10),
(57, 9, 40, 10),
(58, 9, 41, 10),
(59, 9, 42, 10),
(60, 9, 43, 10),
(61, 9, 44, 10),
(62, 9, 45, 10),
(63, 9, 46, 10),
(64, 10, 40, 10),
(65, 10, 41, 10),
(66, 10, 42, 10),
(67, 10, 43, 10),
(68, 10, 44, 10),
(69, 10, 45, 10),
(70, 10, 46, 10),
(71, 11, 40, 10),
(72, 11, 41, 10),
(73, 11, 42, 10),
(74, 11, 43, 10),
(75, 11, 44, 10),
(76, 11, 45, 10),
(77, 11, 46, 10),
(78, 12, 40, 10),
(79, 12, 41, 10),
(80, 12, 42, 10),
(81, 12, 43, 10),
(82, 12, 44, 10),
(83, 12, 45, 10),
(84, 12, 46, 10),
(85, 13, 40, 10),
(86, 13, 41, 10),
(87, 13, 42, 10),
(88, 13, 43, 10),
(89, 13, 44, 10),
(90, 13, 45, 10),
(91, 13, 46, 10),
(92, 14, 40, 10),
(93, 14, 41, 10),
(94, 14, 42, 10),
(95, 14, 43, 10),
(96, 14, 44, 10),
(97, 14, 45, 10),
(98, 14, 46, 10),
(99, 15, 38, 10),
(100, 15, 39, 10),
(101, 15, 40, 10),
(102, 15, 41, 10),
(103, 15, 42, 10),
(104, 15, 43, 10),
(105, 15, 44, 10),
(106, 16, 38, 10),
(107, 16, 39, 10),
(108, 16, 40, 10),
(109, 16, 41, 10),
(110, 16, 42, 10),
(111, 16, 43, 10),
(112, 16, 44, 10),
(113, 17, 38, 10),
(114, 17, 39, 10),
(115, 17, 40, 10),
(116, 17, 41, 10),
(117, 17, 42, 10),
(118, 17, 43, 10),
(119, 17, 44, 10),
(120, 18, 38, 10),
(121, 18, 39, 10),
(122, 18, 40, 10),
(123, 18, 41, 10),
(124, 18, 42, 10),
(125, 18, 43, 10),
(126, 18, 44, 10),
(127, 19, 38, 10),
(128, 19, 39, 10),
(129, 19, 40, 10),
(130, 19, 41, 10),
(131, 19, 42, 10),
(132, 19, 43, 10),
(133, 19, 44, 10),
(134, 20, 38, 10),
(135, 20, 39, 10),
(136, 20, 40, 10),
(137, 20, 41, 10),
(138, 20, 42, 10),
(139, 20, 43, 10),
(140, 20, 44, 10),
(141, 21, 38, 10),
(142, 21, 39, 10),
(143, 21, 40, 10),
(144, 21, 41, 10),
(145, 21, 42, 10),
(146, 21, 43, 10),
(147, 21, 44, 10),
(148, 22, 38, 10),
(149, 22, 39, 10),
(150, 22, 40, 10),
(151, 22, 41, 10),
(152, 22, 42, 10),
(153, 22, 43, 10),
(154, 22, 44, 10),
(155, 23, 38, 10),
(156, 23, 39, 5),
(157, 23, 40, 10),
(158, 23, 41, 10),
(159, 23, 42, 10),
(160, 23, 43, 10),
(161, 23, 44, 10),
(162, 24, 38, 10),
(163, 24, 39, 7),
(164, 24, 40, 10),
(165, 24, 41, 10),
(166, 24, 42, 10),
(167, 24, 43, 10),
(168, 24, 44, 10),
(169, 25, 38, 10),
(170, 25, 39, 10),
(171, 25, 40, 10),
(172, 25, 41, 10),
(173, 25, 42, 10),
(174, 25, 43, 10),
(175, 25, 44, 10),
(183, 27, 38, 10),
(184, 27, 39, 10),
(185, 27, 40, 10),
(186, 27, 41, 10),
(187, 27, 42, 10),
(188, 27, 43, 10),
(189, 27, 44, 10),
(190, 28, 38, 10),
(191, 28, 39, 10),
(192, 28, 40, 10),
(193, 28, 41, 10),
(194, 28, 42, 10),
(195, 28, 43, 10),
(196, 28, 44, 10),
(197, 29, 38, 10),
(198, 29, 39, 10),
(199, 29, 40, 10),
(200, 29, 41, 10),
(201, 29, 42, 10),
(202, 29, 43, 10),
(203, 29, 44, 10),
(204, 30, 38, 10),
(205, 30, 39, 10),
(206, 30, 40, 10),
(207, 30, 41, 10),
(208, 30, 42, 10),
(209, 30, 43, 10),
(210, 30, 44, 10),
(211, 31, 38, 10),
(212, 31, 39, 10),
(213, 31, 40, 10),
(214, 31, 41, 10),
(215, 31, 42, 10),
(216, 31, 43, 10),
(217, 31, 44, 10),
(218, 32, 38, 10),
(219, 32, 39, 10),
(220, 32, 40, 10),
(221, 32, 41, 10),
(222, 32, 42, 10),
(223, 32, 43, 10),
(224, 32, 44, 10),
(225, 33, 38, 10),
(226, 33, 39, 10),
(227, 33, 40, 10),
(228, 33, 41, 10),
(229, 33, 42, 10),
(230, 33, 43, 10),
(231, 33, 44, 10),
(232, 34, 38, 10),
(233, 34, 39, 10),
(234, 34, 40, 10),
(235, 34, 41, 10),
(236, 34, 42, 10),
(237, 34, 43, 10),
(238, 34, 44, 10),
(288, 1, 40, 10),
(289, 1, 41, 10),
(290, 1, 42, 10),
(291, 1, 43, 10),
(292, 1, 44, 10),
(293, 1, 45, 10),
(294, 1, 46, 10),
(351, 26, 38, 10),
(352, 26, 39, 7),
(353, 26, 40, 10),
(354, 26, 41, 10),
(355, 26, 42, 10),
(356, 26, 43, 10),
(357, 26, 44, 10),
(421, 35, 38, 12),
(422, 35, 39, 10),
(423, 35, 40, 10),
(424, 35, 41, 10),
(425, 35, 42, 10),
(426, 35, 43, 10),
(427, 35, 44, 10);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'benjamin', 'benjamin1623@gmail.com', '$2y$10$QISGgq8o7f85zDpEpXQO2ujx57lRVJKzq/eW9b3/h5NikOlsSr4gW', '2024-11-06 08:29:44'),
(2, 'test', 'testest@gmail.com', '$2y$10$0HBXL/TslTQxGv7zsvUZC.dRY1tQIrZ1nWwiW19D3uUn0E.vKHJti', '2024-11-10 14:45:32'),
(3, 'ben_test2', 'bentest2@fakeemail.com', '$2y$10$SD6PfAzwyTG3.YE1HkWOEu1JqOacoy./jA0SVyz/mAHZXCDhqqSHK', '2024-11-10 14:52:53'),
(4, 'ben123', 'benuwu77@gmail.com', '$2y$10$Hze3ouYt/3FgN2VeGgpElOHRDBV2CKBmQwdP.gLrXyCW7G5g0XGhG', '2024-11-11 02:31:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_submitted_at` (`submitted_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `shipping_address_id` (`shipping_address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_group_id` (`product_group_id`);

--
-- Indexes for table `product_groups`
--
ALTER TABLE `product_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `product_groups`
--
ALTER TABLE `product_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `product_sizes`
--
ALTER TABLE `product_sizes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=428;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`shipping_address_id`) REFERENCES `addresses` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`product_group_id`) REFERENCES `product_groups` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD CONSTRAINT `product_sizes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
