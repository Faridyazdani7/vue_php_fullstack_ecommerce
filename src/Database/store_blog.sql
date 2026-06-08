-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2026 at 11:15 PM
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
-- Database: `store_blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `chapters`
--

CREATE TABLE `chapters` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `chapters`
--

INSERT INTO `chapters` (`id`, `post_id`, `title`, `description`) VALUES
(15, 8, 'فصل اول', 'آشنایی با مبانی برنامه نویسی '),
(16, 8, 'فصل دوم ', 'آشنایی با فضای کد ادیتور'),
(18, 12, 'فصل اول', 'مقدمه ای بر دنیای برنامه نویسی '),
(19, 12, 'فصل دوم ', 'چگونگی آماده سازی محیط برای کد زدن ');

-- --------------------------------------------------------

--
-- Table structure for table `chapter_details`
--

CREATE TABLE `chapter_details` (
  `id` int(11) NOT NULL,
  `chapter_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `chapter_details`
--

INSERT INTO `chapter_details` (`id`, `chapter_id`, `title`) VALUES
(35, 15, 'آشنایی با الگوریتم ها'),
(36, 15, 'رسم فلوچارت'),
(37, 15, 'داده ها و انواع داده'),
(38, 16, 'انواع افزونه ها '),
(39, 16, 'انواع دستورات در ترمینال '),
(40, 16, 'اتصال به گیت و گیت هاب'),
(42, 18, 'درس اول : آشنایی با الگوریتم ها '),
(43, 18, 'درس دوم : آشنایی با محیط کد ادیتور ها '),
(44, 18, 'درس سوم: problem solving'),
(45, 19, 'درس اول: نصب نرم افزار های مرتبط '),
(46, 19, 'درس دوم: دیباگ کردن مشکلات رایج '),
(47, 19, 'درس سوم: مقدمه ای بر فرانت اند ');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `post_image` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `price`, `title`, `description`, `post_image`, `category`) VALUES
(8, 1, 45.00, 'دوره آموزش برنامه نویسی فرانت اند ', 'این دوره مناسب برای علاقه مندان به برنامه نویسی در حوزه ی وب میباشد ', 'public/posts/1772100151_technical-support-png_309009.jpg', 'فرانت اند'),
(12, 4, 449999.00, 'دوره ی آموزش php ', 'این دوره مناسب برای علاقه مندان به برنامه نویسی و دنیای طراحی سایت میباشد ', 'public/posts/1778944856_Shopping-cart.png', 'آموزش بک اند ');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_img`) VALUES
(1, 'فرید', 'faridyazdani330@gmail.com', '$2y$10$zjQX14bBqHOfwZ8.A4K5ueTdIT/Utvix9l1COJB/BjVIxDCSAjm.6', 'public/profile/1771451939_logo.webp'),
(3, 'محمد', 'faridyazdani33@gmail.com', '$2y$10$d15MVTt9CMlKLpsV7DbE.e4CImFd04AQCpbeJOhkbq4ymg0Gu.kJi', 'public/profile/1772142182_رزین-آجر-نما-اصلی.webp'),
(4, 'Faridyazdaniam', 'faridyazdani3@gmail.com', '$2y$10$fmj7hNpyYoDLm9C4QNuLBOpyEY96PMLfFEhw4rOBDokM2pJYu/RSu', 'public/profile/1778943983_User.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chapters`
--
ALTER TABLE `chapters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `chapter_details`
--
ALTER TABLE `chapter_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chapter_id` (`chapter_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chapters`
--
ALTER TABLE `chapters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `chapter_details`
--
ALTER TABLE `chapter_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chapters`
--
ALTER TABLE `chapters`
  ADD CONSTRAINT `chapters_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`);

--
-- Constraints for table `chapter_details`
--
ALTER TABLE `chapter_details`
  ADD CONSTRAINT `chapter_details_ibfk_1` FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
