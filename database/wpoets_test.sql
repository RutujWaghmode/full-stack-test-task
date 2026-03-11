-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 11, 2026 at 08:36 PM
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
-- Database: `wpoets_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `slides`
--

CREATE TABLE `slides` (
  `id` int(11) NOT NULL,
  `tab_name` varchar(100) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slides`
--

INSERT INTO `slides` (`id`, `tab_name`, `title`, `description`, `image`) VALUES
(1, 'Communication', 'Digital Communication', 'Digital communication refers to the exchange of information using digital signals and electronic devices. It enables people and organizations to transmit data quickly and efficiently over various platforms such as the internet, mobile networks, and wireless systems.As digital infrastructure continues to grow, digital communication will remain a key driver of innovation, connectivity, and global interaction in the modern world.', 'DL-Communication.jpg'),
(2, 'Communication', 'Team Communication', 'Improve collaboration', 'DL-communication.svg'),
(3, 'Learning', 'Online Learning', 'Modern education methods', 'DL-learning.svg'),
(4, 'Learning', 'Advanced Learning', 'Advanced learning refers to the process of gaining deeper knowledge, specialized skills, and a stronger understanding of complex subjects beyond basic education. It focuses on improving critical thinking, problem-solving abilities, and practical application of knowledge in real-world situations.Advanced learning refers to the process of gaining deeper knowledge, specialized skills, and a stronger understanding of complex subjects beyond basic education. It focuses on improving critical thinking, problem-solving abilities, and practical application of knowledge in real-world situations.', 'DL-Learning-1.jpg'),
(5, 'Technology', 'Future Technology', 'Future technology refers to the innovative tools, systems, and advancements that are expected to shape the world in the coming years. These technologies aim to improve efficiency, solve complex problems, and enhance the way people live, work, and communicate.Developments such as artificial intelligence, machine learning, robotics, blockchain, and the Internet of Things (IoT) are transforming industries and creating new possibilities for businesses and individuals. Future technology will enable smarter cities, automated systems, advanced healthcare solutions, and faster global connectivity.', 'DL-Technology.jpg'),
(6, 'Technology', 'Smart Technology', 'Technology for modern world', 'DL-technology.svg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `slides`
--
ALTER TABLE `slides`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `slides`
--
ALTER TABLE `slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
