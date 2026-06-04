-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2017 at 09:50 AM
-- Server version: 10.1.13-MariaDB
-- PHP Version: 5.6.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `al-afrikiy`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_data`
--

CREATE TABLE `admin_data` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL DEFAULT '',
  `email` varchar(50) NOT NULL DEFAULT '',
  `password` varchar(200) NOT NULL DEFAULT '',
  `blocked` tinyint(1) NOT NULL DEFAULT '0',
  `date_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_data`
--

INSERT INTO `admin_data` (`id`, `name`, `email`, `password`, `blocked`, `date_time`) VALUES
(1, 'Mr Bayo', 'admin@al-afrikiy.com', 'd033e22ae348aeb5660fc2140aec35850c4da997', 0, '2017-08-20 09:51:52');

-- --------------------------------------------------------

--
-- Table structure for table `admin_messages`
--

CREATE TABLE `admin_messages` (
  `id` int(100) NOT NULL,
  `ticket_id` varchar(20) NOT NULL DEFAULT '',
  `sender_name` varchar(50) NOT NULL DEFAULT '',
  `sender_email` varchar(50) NOT NULL DEFAULT '',
  `sender_phone` varchar(50) NOT NULL DEFAULT '',
  `recipient_name` varchar(50) NOT NULL DEFAULT '',
  `recipient_email` varchar(50) NOT NULL DEFAULT '',
  `subject` varchar(200) NOT NULL DEFAULT '',
  `message` longtext NOT NULL,
  `viewed` tinyint(1) NOT NULL DEFAULT '0',
  `inbox` tinyint(1) UNSIGNED NOT NULL DEFAULT '0',
  `sent` tinyint(1) UNSIGNED NOT NULL DEFAULT '0',
  `date_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_messages`
--

INSERT INTO `admin_messages` (`id`, `ticket_id`, `sender_name`, `sender_email`, `sender_phone`, `recipient_name`, `recipient_email`, `subject`, `message`, `viewed`, `inbox`, `sent`, `date_time`) VALUES
(4, '201708230633104', 'fyjfuj', '45e4tyueyut@er.gfh', '78646766', 'Al-Afrikiy Islamic Television', 'info@al-afrikiy.com', 'mnghkjfmjhmfm n f', 'fhf fgf gfhm fhhmf', 1, 1, 0, '2017-08-23 06:33:10'),
(5, '201708230633255', 'fyjfuj', '45e4tyueyut@er.gfh', '78646766', 'Al-Afrikiy Islamic Television', 'info@al-afrikiy.com', 'mnghkjfmjhmfm n f', 'fhf fgf gfhm fhhmf', 1, 1, 0, '2017-08-23 06:33:25');

-- --------------------------------------------------------

--
-- Table structure for table `events_videos`
--

CREATE TABLE `events_videos` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL DEFAULT '',
  `link` varchar(1000) NOT NULL DEFAULT '',
  `date_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `events_videos`
--

INSERT INTO `events_videos` (`id`, `title`, `link`, `date_time`) VALUES
(1, 'Ramadan Tafsir (20/06/2017)', 'https://youtube.com', '2017-08-23 08:15:29');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `subject` varchar(300) NOT NULL DEFAULT '',
  `message` longtext NOT NULL,
  `date_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL DEFAULT '',
  `email` varchar(50) NOT NULL DEFAULT '',
  `date_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `name`, `email`, `date_time`) VALUES
(1, 'Ishola wasiu', 'wasiuonline@gamil.com', '2017-08-15 18:04:46'),
(2, 'Ishola wasiu', 'wasionline@yahoo.com', '2017-08-15 18:05:29'),
(3, 'Ishola wasiu', 'wasiuonline@gmail.com', '2017-08-15 18:05:46');

-- --------------------------------------------------------

--
-- Table structure for table `past_events`
--

CREATE TABLE `past_events` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `title` varchar(200) NOT NULL DEFAULT '',
  `venue` varchar(500) NOT NULL DEFAULT '',
  `date` date NOT NULL DEFAULT '0000-00-00',
  `time` varchar(20) NOT NULL DEFAULT '',
  `details` varchar(500) NOT NULL DEFAULT '',
  `date_posted` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `past_events`
--

INSERT INTO `past_events` (`id`, `user_id`, `title`, `venue`, `date`, `time`, `details`, `date_posted`) VALUES
(1, 1, 'Wedding Ceremony at Orile Iganmu', '7, Wosilat Aina Street, Orile Iganmu, Surulere, Lagos, Nigeria', '2017-08-20', '11:00 AM', 'A lot of scholars were there 1. A lot of scholars were there. A lot of scholars were there. A lot of scholars were there. A lot of scholars were there. A lot of scholars were there. A lot of scholars were there. A lot of scholars were there.', '2017-08-22 16:44:05'),
(3, 1, 'Naming Ceremony at Victoria Island', '67, Akin Adesola Street, Victoria Island, Lagos, Nigeria', '2017-08-18', '12 Noon', 'We had a lot of Islamic and Arabic scholars present in there. We had a lot of Islamic and Arabic scholars present in there. We had a lot of Islamic and Arabic scholars present in there. We had a lot of Islamic and Arabic scholars present in there. We had a lot of Islamic and Arabic scholars present in there.', '2017-08-23 04:03:42'),
(4, 1, 'Asoebi Day at Alimosho, Lagos', '43, Aguda Avenue, Off Papa Ajao Estate, Alimosho, Lagos, Nigeria', '2017-08-20', '2:00 PM', 'Royal personnel were there. Royal personnel were there. Royal personnel were there. Royal personnel were there. Royal personnel were there. Royal personnel were there. Royal personnel were there. Royal personnel were there. Royal personnel were there.', '2017-08-23 04:07:09'),
(5, 1, 'Sheikh&#039;s Birthday at Ajah, Lagos', '7, Olawale Close, Ajao Estate, Ajah, Lagos', '2017-08-21', '3:00 PM', 'Great Islamic scholars were present. Great Islamic scholars were present. Great Islamic scholars were present. Great Islamic scholars were present. Great Islamic scholars were present.', '2017-08-23 04:32:43');

-- --------------------------------------------------------

--
-- Table structure for table `programme_schedule`
--

CREATE TABLE `programme_schedule` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL DEFAULT '',
  `date` date NOT NULL DEFAULT '0000-00-00',
  `time` varchar(20) NOT NULL DEFAULT '',
  `date_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `programme_schedule`
--

INSERT INTO `programme_schedule` (`id`, `title`, `date`, `time`, `date_time`) VALUES
(1, 'Islamic Half Hour', '2017-08-23', '11:12', '2017-08-23 03:53:25'),
(2, 'Islamic Scholars Invites', '2017-08-23', '11:40', '2017-08-23 03:53:18');

-- --------------------------------------------------------

--
-- Table structure for table `upcoming_events`
--

CREATE TABLE `upcoming_events` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `title` varchar(200) NOT NULL DEFAULT '',
  `venue` varchar(500) NOT NULL DEFAULT '',
  `date` date NOT NULL DEFAULT '0000-00-00',
  `time` varchar(20) NOT NULL DEFAULT '',
  `details` varchar(500) NOT NULL DEFAULT '',
  `date_posted` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `upcoming_events`
--

INSERT INTO `upcoming_events` (`id`, `user_id`, `title`, `venue`, `date`, `time`, `details`, `date_posted`) VALUES
(1, 1, 'Naming Ceremony', '56, Jakande Road, Agege, Lagos, Nigeria', '2017-08-25', '10:00 AM', 'There we have series of food. There we have series of food. There we have series of food. There we have series of food. There we have series of food. There we have series of food. There we have series of food.', '2017-08-23 03:12:20'),
(3, 1, 'Wedding Ceremony', '78, Olashile Crescent, Surulere, Lagos', '2017-08-26', '12:00 Noon', 'This is the wedding ceremony of Olayiwola Ayinde and Sherifat Badejo.', '2017-08-23 04:52:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_data`
--
ALTER TABLE `admin_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_messages`
--
ALTER TABLE `admin_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events_videos`
--
ALTER TABLE `events_videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `past_events`
--
ALTER TABLE `past_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programme_schedule`
--
ALTER TABLE `programme_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `upcoming_events`
--
ALTER TABLE `upcoming_events`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_data`
--
ALTER TABLE `admin_data`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `admin_messages`
--
ALTER TABLE `admin_messages`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `events_videos`
--
ALTER TABLE `events_videos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `past_events`
--
ALTER TABLE `past_events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `programme_schedule`
--
ALTER TABLE `programme_schedule`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `upcoming_events`
--
ALTER TABLE `upcoming_events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
