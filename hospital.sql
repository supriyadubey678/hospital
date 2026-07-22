-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 21, 2023 at 06:07 AM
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
-- Database: `hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_uniqueid` varchar(200) NOT NULL,
  `admin_email` varchar(100) NOT NULL,
  `admin_password` varchar(100) NOT NULL,
  `admin_username` varchar(100) NOT NULL,
  `admin_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_uniqueid`, `admin_email`, `admin_password`, `admin_username`, `admin_status`) VALUES
(1, '5cef70d8068cf', 'demo@gmail.com', '$2y$10$H7tDRl2HXHmw6T97bqsbb.yQlCyA7KiR8CmSmmDQpMJWKAMbIIT6S', 'Saiyad Saif', 0);

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(5) NOT NULL,
  `uniqueid` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `ap_date` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `date` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `uniqueid`, `name`, `age`, `gender`, `mobile`, `email`, `ap_date`, `state`, `city`, `date`, `status`) VALUES
(1, '6412e4f8a0219', 'zeeshan', '32', '1', '43787347487', 'mohdzeeshan1454@gmail.com', '2023-03-16', 'state', 'dfghj', '2023-03-16', '1'),
(2, '6412e5e2b370e', 'zeeshan', '3', '0', '43787347487', 'mukesh244@gmail.com', '2023-03-16', 'state', 'dfghj', '2023-03-16', '0'),
(3, '6412e770b3a5e', 'zeeshan', '32', '1', '43787347487', 'mukesh244@gmail.com', '2023-03-16', 'state', 'fhvd', '2023-03-16', '0'),
(4, '6412e7a64d17d', 'Seeta', '4', '0', '43787347487', 'absgg@gmail.com', '2023-03-17', 'state', 'fhvd', '2023-03-17', '0'),
(5, '64141b9bba69d', 'zeeshan', '65', '1', '6395630844', 'mukesh244@gmail.com', '2023-03-17', 'state', 'dfgh', '2023-03-17', '0'),
(6, '6415590ad093a', 'thezee', '45', '1', '6395630844', 'zeeshan14541454@gmail.com', '2023-03-18', 'state', 'lucknow', '2023-03-18', '0'),
(7, '64155f5a1089c', 'zeeshan', '22', '1', '6395630844', 'zeeshan14541454@gmail.com', '2023-03-18', 'state', 'dfghj', '2023-03-18', '0'),
(8, '64155f8c25195', 'zeeshan', '22', '1', '6395630844', 'zeeshan14541454@gmail.com', '2023-03-18', 'state', 'dfghj', '2023-03-18', '0'),
(9, '64155f929042d', 'zeeshan', '22', '1', '6395630844', 'zeeshan14541454@gmail.com', '2023-03-18', 'state', 'dfghj', '2023-03-18', '0'),
(10, '64155ff01f76e', 'zeeshan', '22', '1', '6395630844', 'zeeshan14541454@gmail.com', '2023-03-18', 'state', 'dfghj', '2023-03-18', '0'),
(11, '64157ad22d9ed', 'zeeshan', '11', '0', '6395630844', 'absgg@gmail.com', '2023-03-18', 'state', 'fhvd', '2023-03-18', '0'),
(12, '64157b584119a', 'zeeshan', '11', '0', '6395630844', 'absgg@gmail.com', '2023-03-18', 'state', 'fhvd', '2023-03-18', '0'),
(13, '64157bc646652', 'zeehsan', '13', '1', '6395630844', 'absgg@gmail.com', '2023-03-18', 'state', 'dfgh', '2023-03-18', '0'),
(14, '64157d5739a56', 'zeehsan', '13', '1', '6395630844', 'absgg@gmail.com', '2023-03-18', 'state', 'dfgh', '2023-03-18', '0');

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `blog_id` int(5) NOT NULL,
  `unique_id` varchar(100) NOT NULL,
  `blog_title` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `detail` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `date` varchar(50) NOT NULL,
  `blog_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`blog_id`, `unique_id`, `blog_title`, `image`, `detail`, `description`, `date`, `blog_status`) VALUES
(1, '6410172042fbe', 'dshbjh', 'img-600x400-2.jpg', 'ievhkdkhbs', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Saepe quis perspiciatis officia nam dolorum incidunt dolorem ducimus velit molestias exercitationem asperiores accusamus maxime provident ipsum, sit tempora placeat! Voluptate, optio Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo erat amet\n', '2023-03-14', '0'),
(2, '641019e402ade', 'udshbj', 'img-600x400-1.jpg', 'iugcbijius', '&amp;nbsp;ksbdi ksbidsdiuhiucb usygdibknsibd sdihvg8ygbnk isdhi iduhfonsjnoidcLorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...', '2023-03-14', '0'),
(4, '64115490e55d0', 'blog 5', 'img-600x400-5.jpg', 'sudyuhb', '&amp;nbsp;ksbdi ksbidsdiuhiucb usygdibknsibd sdihvg8ygbnk isdhi iduhfonsjnoidcLorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing...Lorem ipsum dolor sit amet consectetur adipisicing.', '2023-03-15', '0');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(11) NOT NULL,
  `contact_uniqueid` varchar(50) NOT NULL,
  `c_name` text NOT NULL,
  `c_phone` varchar(100) NOT NULL,
  `c_email` varchar(100) NOT NULL,
  `c_subject` varchar(100) NOT NULL,
  `c_message` varchar(400) NOT NULL,
  `c_date` date NOT NULL,
  `c_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contact_id`, `contact_uniqueid`, `c_name`, `c_phone`, `c_email`, `c_subject`, `c_message`, `c_date`, `c_status`) VALUES
(1, '640ed5d9520e0', 'shcjd', '7467838748', 'abs625@gmail.com', 'shisdc', 'khbcsknbjvsk', '2023-03-13', 0),
(2, '6410bbd1eabfa', 'aman', '7387478734', 'abs625@gmail.com', 'subject', 'iusgvdbkjbkjbs', '2023-03-14', 0),
(3, '6410c0c7b18d1', 'aman', '76387249387', 'abs625@gmail.com', 'shisdc', 'idvygbjkbjhdbvkjjk', '2023-03-15', 0),
(4, '64117009dc395', 'aman', '738789348943', 'abs625@gmail.com', 'shisdc', 'uhvbskj', '2023-03-15', 0),
(5, '641170c58355b', 'aman', '112111545454', 'abs625@gmail.com', 'shisdc', 'gjhfjghjfhgjhfhgfhgf', '2023-03-15', 0),
(6, '6411711b0e629', 'aman', '112111545454', 'abs625@gmail.com', 'shisdc', 'gjhfjghjfhgjhfhgfhgf', '2023-03-15', 0),
(7, '6414118ab31c6', 'aman', '7362782', 'abs625@gmail.com', 'subject ejwnk', 'message', '2023-03-17', 0),
(8, '641412350e595', 'aman', '7382', 'abs625@gmail.com', 'subject', 'oijcdmlsiybhdsk', '2023-03-17', 0),
(9, '64157fd4336f3', 'aman', '34678673283', 'abs625@gmail.com', 'subject', 'kygbk nbvknd', '2023-03-18', 0),
(10, '64157ff67a68b', 'aman', '34678673283', 'abs625@gmail.com', 'subject', 'kygbk nbvknd', '2023-03-18', 0),
(11, '6415801553051', 'aman', '34678673283', 'abs625@gmail.com', 'subject', 'kygbk nbvknd', '2023-03-18', 0);

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `id` int(5) NOT NULL,
  `uniqueid` varchar(100) NOT NULL,
  `name` varchar(200) NOT NULL,
  `image` varchar(100) NOT NULL,
  `link` varchar(200) NOT NULL,
  `date` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`id`, `uniqueid`, `name`, `image`, `link`, `date`, `status`) VALUES
(1, '6412c907a511b', 'MBBS', 'd2.jpg', 'http://ludokingatm.com', '2023-03-17', '0'),
(2, '64130312b01e3', 'Ot', 'd1.jpg', 'http://ludokingatm.com', '2023-03-17', '0'),
(3, '6414015aa39ba', 'pharmacist', 'd3.jpg', 'http://ludokingatm.com', '2023-03-17', '0'),
(4, '6414017a630fb', 'basic', 'd1.jpg', 'htttp://ludokingatm.com', '2023-03-17', '1'),
(5, '641935f91bb71', 'Urology', 'd1.jpg', 'http://ludokingatm.com', '2023-03-21', '0');

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `team_id` int(5) NOT NULL,
  `unique_id` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `spaciality` varchar(200) NOT NULL,
  `qualification` varchar(500) NOT NULL,
  `image` varchar(100) NOT NULL,
  `facebook` varchar(200) NOT NULL,
  `instagram` varchar(200) NOT NULL,
  `twitter` varchar(200) NOT NULL,
  `date` varchar(50) NOT NULL,
  `team_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`team_id`, `unique_id`, `name`, `spaciality`, `qualification`, `image`, `facebook`, `instagram`, `twitter`, `date`, `team_status`) VALUES
(5, '6412bb2ca0bdb', 'Simran Shah', 'Ortho', 'phd lucknow', 'd3.jpg', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', '2023-03-17', '1'),
(6, '641403794728a', 'Raghuram Singh', 'blood', 'phd dehli Un', 'd1.jpg', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', '2023-03-17', '0'),
(7, '641403948ac17', 'Ajay Kumar', 'Heart', 'Mba Alighar', 'd2.jpg', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', '2023-03-17', '0'),
(8, '641545a4a9613', 'sitaraman', 'blood', 'orthopadic', 'd1.jpg', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', 'https://web.whatsapp.com/', '2023-03-18', '0');

-- --------------------------------------------------------

--
-- Table structure for table `slider_image`
--

CREATE TABLE `slider_image` (
  `id` int(5) NOT NULL,
  `uniqueid` varchar(100) NOT NULL,
  `i_name` varchar(100) NOT NULL,
  `image` varchar(200) NOT NULL,
  `date` varchar(100) NOT NULL,
  `slider_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `slider_image`
--

INSERT INTO `slider_image` (`id`, `uniqueid`, `i_name`, `image`, `date`, `slider_status`) VALUES
(1, '640ec764b92e1', 'Surgery', 'B.png', '2023-03-18', '0'),
(2, '640ecfb2425f3', 'OPD', 'about-banner.png', '2023-03-18', '0'),
(3, '64105e8fb820a', 'Health Care/Nutritional', 'A.png', '2023-03-18', '0'),
(4, '6412dacd3163a', 'Emeregency', 's.jpg', '2023-03-17', '0'),
(5, '6413033655c2d', 'namejhcb', '2022-11-17 (1).png', '2023-03-16', '1');

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `testmonial_id` int(11) NOT NULL,
  `testmonial_uniqueid` varchar(50) NOT NULL,
  `name` text NOT NULL,
  `designation` varchar(10) NOT NULL,
  `description` varchar(500) NOT NULL,
  `image` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `testimonial`
--

INSERT INTO `testimonial` (`testmonial_id`, `testmonial_uniqueid`, `name`, `designation`, `description`, `image`, `date`, `status`) VALUES
(1, '6035f29eee972', 'Anup Kuma Rao', 'Founder', 'I had been considering going solar for a while, but I was hesitant about the upfront costs. However, after speaking with the team at this company, they explained to me the various financing options available, and I was able to go solar without any out-of-pocket expenses. My energy bills have significantly reduced, and I\'m so grateful to the team for making this a seamless and stress-free process.', '', '2021-02-24', 1),
(2, '603e42334550a', 'M. from Seattle', 'Manager', 'I had been considering going solar for a while, but I was hesitant about the upfront costs. However, after speaking with the team at this company, they explained to me the various financing options available, and I was able to go solar without any out-of-pocket expenses. My energy bills have significantly reduced, and I\'m so grateful to the team for making this a seamless and stress-free process.', 'dog3.webp', '2021-03-02', 0),
(3, '603e42d7ade1b', 'Sarah K', 'Goverment', 'I was impressed with the team\'s attention to detail and professionalism throughout the entire installation process. They worked with me to design a customized solar system that fit my energy needs, and the installation was quick and hassle-free. I highly recommend this company to anyone considering going solar.', 'card1.jpg', '2021-03-02', 0),
(4, '603e43665baaf', 'Mark W', 'Doctor', 'I was concerned about the maintenance and upkeep of my solar system, but the team at this company put my worries at ease. They provided me with a comprehensive maintenance plan and were always available to answer any questions I had. It\'s been two years since my installation, and my system is running smoothly, and I\'m so happy I made the switch to solar.', 'dance4.jpg', '2021-03-02', 0),
(5, '640edbfabb036', 'Lisa T', 'docter', 'I was hesitant to install solar panels on my roof because I was worried about how it would look. However, the team at this company worked with me to design a sleek and modern solar system that complements my home\'s aesthetic. I receive so many compliments on how great my solar panels look, and I\'m thrilled with the energy savings I\'m experiencing.', 'bathroom.jpg', '2023-03-13', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`blog_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`team_id`);

--
-- Indexes for table `slider_image`
--
ALTER TABLE `slider_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`testmonial_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `blog_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `team_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `slider_image`
--
ALTER TABLE `slider_image`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `testmonial_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
