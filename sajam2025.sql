-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 20, 2026 at 10:34 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sajam2025`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `innovation_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `comment_text` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `innovation_id` (`innovation_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `innovation_id`, `user_id`, `comment_text`, `created_at`) VALUES
(1, 1, 1, 'Poboljasava rad i ubrzava proces izrade.', '2026-03-02 13:27:29'),
(2, 5, 1, 'pametni robot u fabrici', '2026-03-02 14:07:02'),
(5, 2, 1, 'zadovoljan sam stiti kucu od provalnika', '2026-03-17 17:42:29'),
(6, 2, 6, 'kupio sam ga i nisam imao provale od tog trenutka', '2026-03-17 17:43:18'),
(7, 3, 6, 'vise nista ne radim po kuci sam robot za mene radi', '2026-03-17 17:43:47'),
(8, 8, 6, 'nije mi jasno kako radi ovo', '2026-03-17 17:44:14'),
(9, 4, 7, 'bavim se cyber bezbednosti i ovo mi olaksava posao dosta', '2026-03-17 17:45:09'),
(10, 8, 7, 'program kojim radi je odlican , i jasno je objasnjeno kako radi', '2026-03-17 17:45:46'),
(11, 6, 8, 'oov je najveca moguca gluposto koju su mogli da naprave , firma im propada', '2026-03-17 17:47:33'),
(12, 7, 8, 'iskreno nista od ovoga ne valja , ovo je cista prevara', '2026-03-17 17:48:24'),
(13, 2, 1, 'top je', '2026-03-17 20:07:34'),
(15, 6, 1, 'aaaaaa', '2026-03-18 09:34:04');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
CREATE TABLE IF NOT EXISTS `companies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `company_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `user_id`, `company_name`, `description`, `logo`) VALUES
(1, 2, 'admin', 'Opis kompanije', NULL),
(2, 3, 'TechCorp', 'Opis kompanije', NULL),
(3, 4, 'FutureAI', 'Opis kompanije', NULL),
(4, 5, 'RoboTech', 'Opis kompanije', NULL),
(5, 9, 'Smart Agriculture Drone', 'Opis kompanije', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
CREATE TABLE IF NOT EXISTS `favorites` (
  `id` int NOT NULL AUTO_INCREMENT,
  `innovation_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `innovation_id` (`innovation_id`,`user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `innovation_id`, `user_id`) VALUES
(1, 1, 1),
(2, 5, 1),
(3, 2, 6),
(4, 3, 6),
(5, 4, 7),
(6, 8, 7),
(7, 7, 8),
(8, 2, 1),
(9, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `innovations`
--

DROP TABLE IF EXISTS `innovations`;
CREATE TABLE IF NOT EXISTS `innovations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdf_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `views` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `innovations`
--

INSERT INTO `innovations` (`id`, `company_id`, `title`, `description`, `category`, `image`, `pdf_file`, `views`, `created_at`) VALUES
(1, 3, 'Smart AI Assistant', 'Inteligentni poslovni asistent baziran na mašinskom učenju.', 'AI', 'img_69a58a82841af7.56240556.jpg', 'pdf_69a58a82841ba4.34076390.pdf', 28, '2026-03-02 13:02:58'),
(2, 3, 'IoT Home System', 'Sistem za upravljanje pametnom kućom putem mobilne aplikacije.', 'IoT', 'img_69a58c859ff6f1.33613730.jfif', 'pdf_69a58c859ff7b9.42549691.pdf', 17, '2026-03-02 13:11:33'),
(3, 3, 'Autonomous Delivery Robot', 'Robot za autonomnu dostavu u urbanim sredinama.', 'Robotika', 'img_69a58d64be68a0.92355666.jfif', 'pdf_69a58d64be6944.65795995.pdf', 10, '2026-03-02 13:15:16'),
(4, 2, 'Cyber Security Shield', 'Sistem za zaštitu poslovnih mreža.', 'Security', 'img_69a58e1fa9b2b2.09268606.jfif', 'pdf_69a58e1fa9b316.40669295.pdf', 18, '2026-03-02 13:18:23'),
(5, 4, 'Smart Industrial Robot', 'Smart Industrial Robot predstavlja napredno robotsko rešenje namenjeno automatizaciji proizvodnih procesa.\r\nSistem je prilagođen malim i srednjim preduzećima koja žele da unaprede efikasnost i preciznost rada.\r\n\r\nRobot je opremljen integrisanim senzorima za precizno pozicioniranje i kontrolu pokreta, kao i mogućnošću daljinskog nadzora putem softverske platforme.\r\n\r\nCilj projekta je povećanje produktivnosti, smanjenje operativnih troškova i unapređenje bezbednosti zaposlenih u industrijskom okruženju.', 'Robotika', 'img_69a58f1b275df1.43875203.jfif', 'pdf_69a58f1b275e80.73502271.pdf', 12, '2026-03-02 13:22:35'),
(6, 5, 'Smart Agriculture Drone', 'Smart Agriculture Drone je pametni dron namenjen modernoj poljoprivredi. \r\nKoristi napredne senzore i kamere za analizu stanja useva i zemljišta.\r\n\r\nDron omogućava precizno praćenje zdravlja biljaka, automatsko prskanje \r\ni optimizaciju potrošnje vode i đubriva.\r\n\r\nSistem generiše izveštaje koji pomažu farmerima da donesu bolje odluke \r\ni povećaju prinos uz smanjenje troškova proizvodnje.', 'IoT / Agriculture', 'img_69b1a3d4706699.61523838.jpg', 'pdf_69b1a3d4706a00.46723283.pdf', 13, '2026-03-11 17:18:12'),
(7, 3, 'AI Health Assistant', 'AI Health Assistant je inteligentna aplikacija koja koristi veštačku \r\ninteligenciju za praćenje zdravstvenog stanja korisnika.\r\n\r\nAplikacija prikuplja podatke o fizičkoj aktivnosti, pulsu i navikama \r\nkorisnika i analizira ih pomoću AI algoritama.\r\n\r\nNa osnovu prikupljenih podataka sistem daje preporuke za zdraviji \r\nnačin života, vežbanje i ishranu.', 'AI / Healthcare', 'img_69b1a49f3e7254.48974955.jpg', 'pdf_69b1a49f3e7464.50899465.pdf', 3, '2026-03-11 17:21:35'),
(8, 4, 'Smart City Traffic System', 'Smart City Traffic System je inteligentni sistem za upravljanje \r\ngradskim saobraćajem koji koristi senzore i kamere za analizu \r\nsaobraćaja u realnom vremenu.\r\n\r\nSistem automatski prilagođava rad semafora u zavisnosti od gužve \r\ni predviđa potencijalne zastoje koristeći analizu podataka.\r\n\r\nCilj sistema je smanjenje saobraćajnih gužvi, kraće vreme putovanja \r\ni smanjenje zagađenja u urbanim sredinama.', 'Smart City / AI', 'img_69b1a5de18f1a3.48239327.jpg', 'pdf_69b1a5de18f232.30011987.pdf', 8, '2026-03-11 17:26:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','company','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `blocked` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `blocked`) VALUES
(1, 'Peca', 'peca@gmail.com', '$2y$10$/ZCNm4kmTnqvE5xXSdpNuuPu6JfmlNMXcvBqkxoDH1aYJI3s9RKIy', 'user', '2026-03-02 12:35:24', 0),
(2, 'admin', 'admin@gmail.com', '$2y$10$IYt6Ymo7T0bkp//Q.gkTAOnqwXr4ibnY0Dh9g14SsER06VZ2tFDRi', 'admin', '2026-03-02 12:49:29', 0),
(3, 'TechCorp', 'techcorp@gmail.com', '$2y$10$aw8gR.bQ8O9iaBWfwF.sxeFhMK.VmTvpaleDPiwXLE04MW14mGZ8O', 'company', '2026-03-02 12:51:10', 0),
(4, 'FutureAI', 'aifuture@gmail.com', '$2y$10$cLjBmjviJzLGTA2QmodGRuxFO0NL5wT.8NF5jfyrSuyd8YQKB6izy', 'company', '2026-03-02 12:51:43', 0),
(5, 'RoboTech', 'robotech@gmail.com', '$2y$10$ZzsLmoujT07WyNz3SmHuZOMyP0SOVsnl9dlCGBUSC8hTbV427TEeW', 'company', '2026-03-02 12:52:22', 0),
(6, 'Nikola', 'nikola@gmail.com', '$2y$10$0HWGD3PuSfRp671udrBgMuZJ8qDwu72vgLPuxNe93qzMrfxSwjbcy', 'user', '2026-03-02 13:24:43', 0),
(7, 'Stefan', 'stefan@gmail.com', '$2y$10$zoEm56HOYlzFDgcC9o7gVu8RClLkNiARvXN0v5IeB3knsEyEOYGuW', 'user', '2026-03-02 13:25:09', 0),
(8, 'Milos', 'milos@gmail.com', '$2y$10$hApxTLcj0lWakRfianWHAOVdp/ExXC1rl/ks4yakbc8k/bYwn2iBO', 'user', '2026-03-04 17:11:19', 1),
(9, 'Smart Agriculture Drone', 'smartagridrone@gmail.com', '$2y$10$aHQlq6xHk6hdquXUf4uuluxX2ERaYS9oTw6kCxln95pVD1YUgSZKG', 'company', '2026-03-11 16:57:25', 0);

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

DROP TABLE IF EXISTS `votes`;
CREATE TABLE IF NOT EXISTS `votes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `innovation_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `innovation_id` (`innovation_id`,`user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `innovation_id`, `user_id`) VALUES
(1, 1, 1),
(2, 5, 1),
(3, 2, 6),
(4, 3, 6),
(5, 4, 7),
(6, 8, 7),
(7, 7, 8),
(8, 2, 1),
(9, 4, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
