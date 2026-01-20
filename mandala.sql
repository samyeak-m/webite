-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2025 at 11:56 AM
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
-- Database: `mandala`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `about_id` int(11) NOT NULL,
  `Aboutus` text DEFAULT NULL,
  `about_image` varchar(255) DEFAULT NULL,
  `Proprieter_name` varchar(100) DEFAULT NULL,
  `Proprieter_message` text DEFAULT NULL,
  `Proprieter_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`about_id`, `Aboutus`, `about_image`, `Proprieter_name`, `Proprieter_message`, `Proprieter_image`) VALUES
(1, 'Starting from a modest beginning, Mandala System is already a trusted name for software development, IT service and solution in diverse areas of computing. Mandala System Pvt. Ltd. has emerged as one of the leading software development company.\r\n\r\nOur interest in Information Technology spans a wide range of activities including system integration, software development, technology adaptation, facilities management and training to turnkey project implementation as well as a wide range of services to support the customers.\r\n\r\nMandala System Pvt. Ltd. software development center is located in Baggi Khana Marg, Putalisadak in the vicinity of Katmandu, which is well known for its software development focus.\r\n\r\nMandala System offices are equipped with state-of–art workstations, with LAN and WAN connectivity. As information sharing makes one powerful today, Mandala System provides e-mail and Internet facilities to all associates as enabling technologies for a virtually paperless environment.', '/static/img/AboutUs/mandalalogo_20251223_094107.png', 'Biplav Man Singh', 'Mandala System Pvt. Ltd. is one of the leaders in the areas of software development and IT consulting. It is established to complement the information technology solutions and business transformation methodologies. It has more than five years experience in software development under client /server and component based environment. Within a short span of time it has established itself as one of the leading vendors in the software development field.', '/static/img/AboutUs/biplavmansingh_20251223_094107.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', 'UjZEVFdEd2luMmR2QzFHajAxT3F0UT09');

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `client_id` int(11) NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `display` text NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`client_id`, `client_name`, `image`, `display`) VALUES
(1, 'Buddha Air Pvt.Ltd.', '/static/img/Client/buddhaair_20251226_115651.jpg', '1'),
(2, 'Kumari Securities', '/static/img/Client/kumari_20251226_115729.png', '1'),
(3, 'Surya Nepal (P) Limited', '/static/img/Client/surya_20251226_120222.png', '1'),
(4, 'Kourtier Courier', '/static/img/Client/kourtier_20251226_120222.png', '1'),
(5, 'NMB Bank', '/static/img/Client/nmb_20251226_120222.png', '1'),
(6, 'Nepal Finance and Saving Company Limited', '/static/img/Client/nfl-logo-name-jpg-100px_20251226_120223.jpg', '1'),
(7, 'Nepal Stock House', '/static/img/Client/nsl_20251226_120223.png', '1'),
(8, 'KIST Bank', '/static/img/Client/kist_20251226_120223.jpg', '1');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `company_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `company_number` varchar(50) NOT NULL,
  `company_phone` varchar(20) NOT NULL,
  `company_address` varchar(255) NOT NULL,
  `company_email` varchar(100) NOT NULL,
  `company_map` text DEFAULT NULL,
  `company_logo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`company_id`, `company_name`, `company_number`, `company_phone`, `company_address`, `company_email`, `company_map`, `company_logo`) VALUES
(1, 'Mandala System Pvt. Ltd', '9841619196', '014783228', 'Naxal, kathmandu', 'info@mandalasystem.com.np', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3532.149355187322!2d85.3246369!3d27.7126745!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19b194915659%3A0x4c398522bdaeb3fb!2sNepal%20Certifying%20Company!5e0!3m2!1sen!2snp!4v1766479446363!5m2!1sen!2snp\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '/static/img/Company/mandalalogo_20251223_094054.png');

-- --------------------------------------------------------

--
-- Table structure for table `imageslider`
--

CREATE TABLE `imageslider` (
  `slider_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `display` tinyint(1) NOT NULL DEFAULT 1,
  `type` enum('mobile','desktop') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `imageslider`
--

INSERT INTO `imageslider` (`slider_id`, `image_url`, `display`, `type`) VALUES
(1, '/static/img/Slider/mela_20251221_093423.jpeg', 0, 'desktop'),
(2, '/static/img/Slider/it_20251221_093423.jpg', 0, 'desktop'),
(3, '/static/img/Slider/finance_20251221_093423.jpg', 0, 'desktop'),
(4, '/static/img/Slider/bank_20251225_084306.png', 0, 'desktop'),
(5, '/static/img/Slider/it_20251225_084306.jpg', 0, 'desktop'),
(6, '/static/img/Slider/finance_20251225_084306.jpg', 0, 'desktop'),
(7, '/static/img/Slider/bank_20251225_084321.png', 0, 'mobile'),
(8, '/static/img/Slider/it_20251225_084321.jpg', 0, 'mobile'),
(9, '/static/img/Slider/finance_20251225_084321.jpg', 0, 'mobile'),
(10, '/static/img/Slider/stock_20251229_095029.jpg', 0, 'mobile'),
(11, '/static/img/Slider/freepik__the-style-is-candid-image-photography-with-natural__34071_20251229_103019.png', 0, 'mobile'),
(12, '/static/img/Slider/Untitleddesign_20251229_105356.png', 1, 'mobile'),
(13, '/static/img/Slider/4_20251229_110901.png', 1, 'mobile'),
(14, '/static/img/Slider/5_20251229_110901.png', 1, 'mobile'),
(15, '/static/img/Slider/1_20251229_113045.png', 1, 'desktop'),
(16, '/static/img/Slider/4_20251229_113045.png', 1, 'desktop'),
(17, '/static/img/Slider/5_20251229_113045.png', 1, 'desktop');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `product_description` text DEFAULT NULL,
  `product_image` varchar(500) DEFAULT NULL,
  `display` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `product_description`, `product_image`, `display`) VALUES
(1, 'Share Management System', 'A Share Management System (also known as a Shareholder Registry or Equity Management System) is a platform used by companies, cooperative banks, and registrars to track and manage the ownership of the company\'s equity.', '/static/img/Product/stock_20251228_082152.jpg', 1),
(2, 'Pharmaceuticals Management System', 'A Pharmaceuticals Management System (PMS) is a specialized software solution designed to automate the complex workflows of a pharmacy or drug distribution center. Unlike a general retail system, a PMS must handle strict regulatory requirements (like HIPAA or FDA standards), manage life-sensitive inventory, and ensure patient safety through precision.', '/static/img/Product/Pharmacy-Management-Software-1-1_20251228_082152.png', 1),
(3, 'Airlines Web Reservation System', 'An Airlines Web Reservation System is a complex, multi-layered platform designed to manage the entire lifecycle of a flight booking—from the moment a user searches for a destination to the point they board the aircraft.  It acts as a digital bridge between the airline\'s internal database (inventory) and the global marketplace (customers and travel agents).', '/static/img/Product/airplane_20251228_082152.jpg', 1),
(4, 'Account & Budget Control System', 'An Account & Budget Control System (ABCS) is a framework and software solution that integrates accounting with budgeting, allowing organizations to set financial plans, track spending in real-time, compare actuals vs. budgets, identify variances, and trigger automated actions to ensure financial health, prevent overspending, and improve resource management through features like availability checks, workflows, reporting, and variance analysis, essential for both public sector (like Nepal\'s MoHP) and private businesses.', '/static/img/Product/account_20251228_092108.jpg', 1),
(5, 'Assets Management System', 'An asset management system (AMS) is a combination of strategy, processes, and software used by organizations to track, monitor, and optimize their valuable items throughout their entire lifecycle.', '/static/img/Product/assetm_20251228_092108.png', 1),
(6, 'dsds', 'dsdsd', '/static/img/Product/nmb_20251228_085231.png', 0),
(7, 'dsads', 'dsdsd', '/static/img/Product/kourtier_20251228_085231.png', 0),
(8, 'sdwqwe', 'erwwr', '/static/img/Product/kumari_20251228_085231.png', 0),
(9, 'qwer', 'adssa', '/static/img/Product/kist_20251228_085231.jpg', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`about_id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`client_id`),
  ADD UNIQUE KEY `client_name` (`client_name`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `imageslider`
--
ALTER TABLE `imageslider`
  ADD PRIMARY KEY (`slider_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_name` (`product_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `about_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `imageslider`
--
ALTER TABLE `imageslider`
  MODIFY `slider_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
