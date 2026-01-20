-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2025 at 01:02 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crystal`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `about_id` int(11) NOT NULL,
  `Aboutus` varchar(500) DEFAULT NULL,
  `about_image` varchar(255) DEFAULT NULL,
  `Proprieter_name` varchar(100) DEFAULT NULL,
  `Proprieter_message` text DEFAULT NULL,
  `Proprieter_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`about_id`, `Aboutus`, `about_image`, `Proprieter_name`, `Proprieter_message`, `Proprieter_image`) VALUES
(1, 'We offer handmade dexterity such as figurines, antiques, statues, wooden crafts, paintings, native Eco-friendly gifts, vintage jewelry and many more.', '/static/img/AboutUs/logo_20250430_103826_20250506_123731.png', 'Binod B.l. Tamrakar', 'We take pride in offering authentic Nepali handmade treasures from intricate figurines, timeless antiques, and detailed statues to beautifully carved wooden crafts, soulful paintings, eco-friendly native gifts, vintage jewelry, and much more. Each piece reflects the rich culture and craftsmanship of Nepal. Thank you for supporting artisan heritage!', '/static/img/AboutUs/ownerface_20250501_123253_20250502_114527.png');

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
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `display` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`, `display`) VALUES
(1, 'Gems', 1),
(2, 'Jewellery', 1),
(3, 'Rough Stone', 1),
(4, 'Carving Stone', 1),
(8, 'Beads', 1);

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
  `company_logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`company_id`, `company_name`, `company_number`, `company_phone`, `company_address`, `company_email`, `company_map`, `company_logo`) VALUES
(1, 'Nepal Crystal Legend Links', '+977 9851035797', '+977 1 4220368', 'Kathmandu, Thamel', 'nepalcrystal@gmail.com', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.4763885707007!2d85.311098!3d27.712491000000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18fdb543fe4d%3A0xfc835919969987d!2sNepal%20Crystal%20Legend%20Links%20Himalayan%20Healing%20Stone!5e1!3m2!1sen!2snp!4v1746343473421!5m2!1sen!2snp\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '/static/img/Company/logo_20250430_103826_20250502_114618.png');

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
(1, '/static/img/Slider/cover0_20250502_123516.jpg', 1, 'desktop'),
(2, '/static/img/Slider/bb_20250502_130358.jpg', 1, 'mobile'),
(3, '/static/img/Slider/mcover1_20250502_130742.jpg', 1, 'mobile'),
(4, '/static/img/Slider/cover1_20250502_130753.jpg', 1, 'desktop');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `c_id` int(11) NOT NULL,
  `c_name` varchar(100) NOT NULL,
  `c_phone` varchar(20) NOT NULL,
  `c_email` varchar(100) NOT NULL,
  `c_password` varchar(255) NOT NULL,
  `display` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`c_id`, `c_name`, `c_phone`, `c_email`, `c_password`, `display`) VALUES
(1, 'Binod', '9860173011', 'binod44@gmail.com', 'WkJXclU1QVpVdTgrMklqTkdrNmNRUT09', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `premiumproduct`
--

CREATE TABLE `premiumproduct` (
  `pre_id` int(11) NOT NULL,
  `pre_name` varchar(150) NOT NULL,
  `pre_description` text DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `pre_image` varchar(255) DEFAULT NULL,
  `display` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `premiumproduct`
--

INSERT INTO `premiumproduct` (`pre_id`, `pre_name`, `pre_description`, `category_id`, `pre_image`, `display`) VALUES
(1, 'Lord Ganesha Crystal Carving', 'A finely carved Ganesha statue made from clear quartz. Lord Ganesha, the remover of obstacles, is widely worshipped for wisdom, prosperity, and good fortune.', 1, '[\"\\/static\\/img\\/PremiumProduct\\/LordGaneshaCrystalCarving_crystalganesh_20250506_122554_0.jpg\",\"\\/static\\/img\\/PremiumProduct\\/LordGaneshaCrystalCarving_gallery_20250506_122554_1.mp4\"]', 1),
(2, 'Lord Shiva Crystal Lingam', 'A sacred Shiva Lingam carved from amethyst, representing divine energy and cosmic consciousness. This spiritual symbol is widely used in meditation and worship.', 2, '[\"\\/static\\/img\\/PremiumProduct\\/LordShivaCrystalLingam_crystallingam_20250506_122554_0.jpg\"]', 1),
(3, 'Ganesha with Brass Detailing', 'A unique Ganesha carving in citrine with intricate brass work, enhancing its divine presence and energy of abundance.', 2, '[\"\\/static\\/img\\/PremiumProduct\\/GaneshawithBrassDetailing_GaneshaBrassCrystal_20250506_122554_0.jpg\"]', 1),
(4, 'Tara Devi Quartz Figurine', 'A masterfully crafted Tara Devi statue in clear quartz with golden brass embellishments. Tara is a Buddhist deity of compassion and protection.', 1, '[\"\\/static\\/img\\/PremiumProduct\\/TaraDeviQuartzFigurine_TaraDeviQuartz_20250506_122554_0.jpg\"]', 1),
(5, 'Amitabha Buddha Metal', 'An elegant sterling silver pendant featuring Goddess Saraswati in moonstone. She represents wisdom, art, and learning.', 1, '[\"\\/static\\/img\\/PremiumProduct\\/AmitabhaBuddhaMetal_AmitabhaBuddhaMetal_20250506_122554_0.jfif\"]', 1),
(6, 'bisnu statue', 'A powerful black onyx pendant engraved with Goddess Kali, the fierce protector and destroyer of evil energies.', 1, '[\"\\/static\\/img\\/PremiumProduct\\/bisnustatue_bisnuimage_20250506_122554_0.jpg\",\"\\/static\\/img\\/PremiumProduct\\/bisnustatue_KuberMetal_20250506_122554_1.jpg\"]', 1),
(7, 'Kuber Metal Statue', 'A majestic brass statue of Lord Kuber, the Hindu god of wealth, prosperity, and treasures. This intricately crafted piece symbolizes the abundance and wealth that Kuber brings to his devotees, making it a perfect addition to any spiritual or decorative collection.', 1, '[\"\\/static\\/img\\/PremiumProduct\\/KuberMetalStatue_KuberMetal_20250506_122554_0.jpg\"]', 1),
(8, 'Metal Guru Rinpoche Statue', 'A beautiful brass statue of Guru Rinpoche, also known as Padmasambhava, the founder of Tibetan Buddhism. This intricately detailed statue represents his wisdom, compassion, and power to transform obstacles. A perfect addition for spiritual practice or as a centerpiece in Buddhist collections.', 1, '[\"\\/static\\/img\\/PremiumProduct\\/MetalGuruRinpocheStatue_GuruRinpocheMetal_20250506_122554_0.jpg\"]', 1),
(9, 'Maitreya Buddha Metal', 'A magnificent natural stone carving of Lord Shiva in meditation, capturing his divine aura and power.', 2, '[\"\\/static\\/img\\/PremiumProduct\\/MaitreyaBuddhaMetal_MaitreyaBuddhaMetal_20250506_122554_0.jfif\"]', 1),
(10, 'Vajrapani Crystal', 'A sterling silver pendant depicting Lord Vishnu in his traditional form, signifying protection and balance in the universe.', 2, '[\"\\/static\\/img\\/PremiumProduct\\/VajrapaniCrystal_VajrapaniCrystal_20250506_122554_0.jfif\"]', 1),
(11, 'Gautama Buddha Lapis', 'A set of prayer beads made from natural amethyst, engraved with small Buddha images, promoting mindfulness and spiritual growth.', 1, '[\"\\/static\\/img\\/PremiumProduct\\/GautamaBuddhaLapis_GautamaBuddhaLapis_20250506_122554_0.jfif\"]', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `prod_id` int(11) NOT NULL,
  `prod_name` varchar(150) NOT NULL,
  `prod_description` text DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `prod_image` varchar(255) DEFAULT NULL,
  `display` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`prod_id`, `prod_name`, `prod_description`, `category_id`, `prod_image`, `display`) VALUES
(1, 'Dhyani Buddha Meditation Beads', 'A set of handcrafted bodhi seed beads with silver accents, inspired by the five Dhyani Buddhas, to aid in meditation and spiritual growth.', 1, '/static/img/Product/DhyaniBuddhaMeditationBeads_DhyaniBuddhaBeads_20250505_124259.jfif', 1),
(2, 'Mahakala Protective Beads', 'A set of powerful Mahakala prayer beads made from obsidian, offering divine protection and inner strength.', 1, '/static/img/Product/MahakalaProtectiveBeads_MahakalaBeads_20250505_124259.jfif', 1),
(3, 'Silver Om Mani Padme Hum Ring', 'A handcrafted sterling silver ring engraved with the sacred Buddhist mantra \'Om Mani Padme Hum\' for protection and spiritual insight.', 1, '/static/img/Product/SilverOmManiPadmeHumRing_OmManiRing_20250505_124259.jfif', 1),
(4, 'Kuan Yin Crystal Pendant', 'A delicate sterling silver and rose quartz pendant depicting Kuan Yin, the goddess of compassion and mercy.', 1, '/static/img/Product/KuanYinCrystalPendant_KuanYinPendant_20250505_124259.jfif', 1),
(5, 'White Tara Crystal Figurine', 'A White Tara deity carving in moonstone, representing longevity, healing, and compassion in Buddhist teachings.', 2, '/static/img/Product/WhiteTaraCrystalFigurine_WhiteTaraCrystal_20250505_124259.jfif', 1),
(6, 'Kali Devi Onyx Pendant', 'A powerful black onyx pendant engraved with Goddess Kali, the fierce protector and destroyer of evil energies.', 1, '/static/img/Product/KaliDeviOnyxPendant_KaliPendant_20250505_124259.jfif', 1),
(7, 'Crystal Bhairab', 'A powerful crystal carving of Bhairab, a fierce and protective deity in Hindu and Buddhist traditions. This statue is carved from clear quartz, symbolizing strength, fearlessness, and divine protection. Bhairab is believed to guard against evil forces, making it an ideal piece for spiritual and protective purposes.', 1, '/static/img/Product/CrystalBhairab_CrystalBhairab_20250505_124259.jpg', 1),
(8, 'Saraswati Devi Crystal Pendant', 'An elegant sterling silver pendant featuring Goddess Saraswati in moonstone. She represents wisdom, art, and learning.', 1, '/static/img/Product/SaraswatiDeviCrystalPendant_SaraswatiPendant_20250505_124259.jpg', 1),
(9, 'Shiva Mahadev Stone Sculpture', 'A magnificent natural stone carving of Lord Shiva in meditation, capturing his divine aura and power.', 1, '/static/img/Product/ShivaMahadevStoneSculpture_ShivaStone_20250505_124259.jfif', 1),
(10, 'Silver Vishnu Pendant', 'A sterling silver pendant depicting Lord Vishnu in his traditional form, signifying protection and balance in the universe.', 1, '/static/img/Product/SilverVishnuPendant_VishnuSilver_20250505_124259.jfif', 1),
(11, 'Buddha Amethyst Beads', 'A set of prayer beads made from natural amethyst, engraved with small Buddha images, promoting mindfulness and spiritual growth.', 1, '/static/img/Product/BuddhaAmethystBeads_BuddhaBeads_20250505_124259.jfif', 1),
(12, 'Ganesha Rudraksha Mala', 'A traditional Rudraksha bead mala with a silver Ganesha pendant, used for meditation and spiritual growth.', 1, '/static/img/Product/GaneshaRudrakshaMala_GaneshaRudraksha_20250505_124259.jfif', 1);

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
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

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
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `premiumproduct`
--
ALTER TABLE `premiumproduct`
  ADD PRIMARY KEY (`pre_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`prod_id`),
  ADD KEY `category_id` (`category_id`);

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
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `imageslider`
--
ALTER TABLE `imageslider`
  MODIFY `slider_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `premiumproduct`
--
ALTER TABLE `premiumproduct`
  MODIFY `pre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `prod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `premiumproduct`
--
ALTER TABLE `premiumproduct`
  ADD CONSTRAINT `premiumproduct_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
