-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: May 25, 2024 at 01:12 PM
-- Server version: 5.7.39
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrant_safaryan`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `image`) VALUES
(1, 'terhgrgr', 'regrtgrttg'),
(2, 'terhgrgr', 'regrtgrttg'),
(3, 'srtgftdfgrtfg', 'https//:oidshviuhed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` text,
  `image` text,
  `price` text,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `image`, `price`, `description`) VALUES
(1, 'Ferrari-250', 'https://motorwerksmarketing.com/wp-content/uploads/2018/06/1-Ferrari-250-California-2-1-e1528465437705.jpg', '1000000', 'The Ferrari 250 series is one of the most iconic and coveted lineups in automotive history, produced by the Italian manufacturer Ferrari from the late 1950s to the early 1960s. It encompasses a range of models, including GT, sports racing, and racing cars. Here\'s a brief overview of some notable models within the Ferrari 250 series:'),
(6, 'F40_Ferrari', 'https://bencustard.wordpress.com/wp-content/uploads/2017/04/f40_ferrari_20090509.jpg?w=1280', '200000', ' The Ferrari F40 is an automotive legend, renowned for its performance, raw driving experience, and iconic status. Here\'s an overview of this remarkable supercar:'),
(7, 'Ferrari-250-GTO', 'https://www.dmarge.com/wp-content/uploads/2013/11/Ferrari-250-GTO-1.jpg', '300000', ' The Ferrari 250 GTO is one of the most legendary and coveted cars ever produced. Here\'s a closer look at this iconic vehicle:'),
(8, 'Ferrari-300-GTO', 'https://static01.nyt.com/images/2023/11/16/arts/13ferrari-auction-02/13ferrari-auction-02-mediumSquareAt3X.jpg', '150000', ' Introduced in 1962, the 250 GTO was designed to compete in the FIA\'s Group 3 Grand Touring Car category. It succeeded the 250 GT SWB and was built to homologate the model for racing.'),
(9, 'F50_Ferrari', 'https://e0.pxfuel.com/wallpapers/189/877/desktop-wallpaper-and-beautiful-ferrari-car-and-old-ferrari.jpg', '230000', ' The F50\'s design, overseen by Leonardo Fioravanti at Pininfarina, is instantly recognizable. It features aggressive aerodynamics with sharp lines, large rear wing, and distinctive pop-up headlights. ');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` text NOT NULL,
  `lastname` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--


--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
