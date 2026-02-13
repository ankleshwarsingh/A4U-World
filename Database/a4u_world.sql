-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2024 at 08:50 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `a4u_world`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `sr_no` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`sr_no`, `username`, `password`, `created_at`) VALUES
(5, 'admin', '$2y$10$J/OzmTetsRc3l.fHOa91We6yaUT5jr.jKMym43wBp8Wi71Yeynfq2', '2024-12-16 17:37:47');

-- --------------------------------------------------------

--
-- Table structure for table `brand_queries`
--

CREATE TABLE `brand_queries` (
  `id` int(11) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `phoneNumber` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `budget` varchar(255) NOT NULL,
  `companyName` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `brand_queries`
--

INSERT INTO `brand_queries` (`id`, `firstName`, `lastName`, `phoneNumber`, `email`, `budget`, `companyName`, `message`, `submission_date`, `status`) VALUES
(1, 'Ankleshwar', 'Singh', '6387092485', 'ankleshwarsingh485@gmail.com', '50000', 'Singh Event Planner', 'I want to promote my business', '2024-12-15 22:27:46', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `contact_form`
--

CREATE TABLE `contact_form` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `budget` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact_form`
--

INSERT INTO `contact_form` (`id`, `first_name`, `last_name`, `phone_number`, `email`, `budget`, `company_name`, `message`, `created_at`, `status`) VALUES
(1, 'Ankleshwar', 'Singh', '6387092485', 'ankleshwarsingh485@gmail.com', '50000', 'Singh Tent House', 'contact me please', '2024-12-16 14:41:59', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `influencer_form`
--

CREATE TABLE `influencer_form` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `youtube` varchar(255) NOT NULL,
  `subscribers` int(11) NOT NULL,
  `instagram` varchar(255) NOT NULL,
  `insta_followers` int(11) NOT NULL,
  `facebook` varchar(255) NOT NULL,
  `fb_followers` int(11) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `influencer_form`
--

INSERT INTO `influencer_form` (`id`, `name`, `email`, `phone`, `youtube`, `subscribers`, `instagram`, `insta_followers`, `facebook`, `fb_followers`, `genre`, `message`, `created_at`, `status`) VALUES
(1, 'Ankleshwar Singh', 'ankleshwarsingh485@gmail.com', '6387092485', 'https://www.youtube.com/@hackusingtechshorts', 20000000, '10000', 100000, 'https://www.instagram.com/ankleshwar_.singh/', 5463, 'Tech', '0', '2024-12-16 14:34:22', 'unread'),
(2, 'Ankleshwar Singh', 'ankleshwarsingh485@gmail.com', '6387092485', 'https://www.youtube.com/@hackusingtechshorts', 20000000, '2345446', 100000, 'https://www.instagram.com/ankleshwar_.singh/', 5463, 'Tech', '0', '2024-12-16 14:35:42', 'read');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`sr_no`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `brand_queries`
--
ALTER TABLE `brand_queries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_form`
--
ALTER TABLE `contact_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `influencer_form`
--
ALTER TABLE `influencer_form`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `brand_queries`
--
ALTER TABLE `brand_queries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_form`
--
ALTER TABLE `contact_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `influencer_form`
--
ALTER TABLE `influencer_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
