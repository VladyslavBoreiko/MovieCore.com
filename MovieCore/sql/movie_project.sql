-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2026 at 10:17 PM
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
-- Database: `movie_project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `release_year` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `genre`, `release_year`) VALUES
(1, 'Interstellar', 'Sci-Fi', 2014),
(2, 'Inception', 'Sci-Fi', 2010),
(3, 'The Dark Knight', 'Action', 2002),
(5, 'Titanic', 'Romance', 1997),
(6, 'Avatar', 'Fantasy', 2009),
(7, 'Gladiator', 'Historical', 2000),
(8, 'Joker', 'Drama', 2019),
(9, 'The Matrix', 'Sci-Fi', 1999),
(10, 'Forrest Gump', 'Drama', 1994),
(11, 'Deadpool', 'Comedy', 2016),
(12, 'Avengers: Endgame', 'Action', 2019),
(13, 'John Wick', 'Action', 2014),
(14, 'Shrek', 'Animation', 2001),
(15, 'The Godfather', 'Crime', 1972),
(16, 'Fight Club', 'Drama', 1999),
(17, 'Parasite', 'Thriller', 2019),
(18, 'Toy Story', 'Animation', 1995),
(19, 'Spider-Man', 'Action', 2002),
(20, 'The Conjuring', 'Horror', 2013),
(21, 'Dune', 'Sci-Fi', 2021),
(23, 'Pulp Fiction', 'Crime', 1994),
(24, 'The Shawshank Redemption', 'Drama', 1994),
(26, 'Goodfellas', 'Crime', 1990),
(27, 'The Silence of the Lambs', 'Thriller', 1991),
(28, 'Schindler\'s List', 'Drama', 1993),
(29, 'The Matrix', 'Sci-Fi', 1999),
(30, 'Se7en', 'Thriller', 1995),
(31, 'Forrest Gump', 'Drama', 1994),
(32, 'The Lion King', 'Animation', 1994),
(33, 'Saving Private Ryan', 'War', 1998),
(34, 'Gladiator', 'Action', 2000),
(35, 'A Beautiful Mind', 'Drama', 2001),
(36, 'No Country for Old Men', 'Thriller', 2007),
(37, 'There Will Be Blood', 'Drama', 2007),
(38, 'Whiplash', 'Drama', 2014),
(39, 'Mad Max: Fury Road', 'Action', 2015),
(40, 'Blade Runner 2049', 'Sci-Fi', 2017),
(41, 'Joker', 'Drama', 2019);

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `score` tinyint(4) NOT NULL CHECK (`score` between 1 and 10),
  `rated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `user_id`, `movie_id`, `score`, `rated_at`) VALUES
(1, 1, 21, 6, '2026-05-24 10:51:21'),
(6, 1, 20, 1, '2026-05-24 10:55:27'),
(7, 7, 21, 1, '2026-05-24 16:28:27'),
(31, 1, 1, 10, '2026-05-24 17:28:26'),
(32, 1, 2, 9, '2026-05-24 17:28:26'),
(33, 1, 3, 8, '2026-05-24 17:28:26'),
(34, 1, 15, 10, '2026-05-24 17:28:26'),
(35, 1, 16, 9, '2026-05-24 17:28:26'),
(36, 1, 23, 9, '2026-05-24 17:28:26'),
(37, 4, 3, 10, '2026-05-24 17:28:26'),
(38, 4, 16, 9, '2026-05-24 17:28:26'),
(39, 4, 2, 8, '2026-05-24 17:28:26'),
(40, 4, 9, 10, '2026-05-24 17:28:26'),
(41, 4, 24, 10, '2026-05-24 17:28:26'),
(42, 7, 9, 10, '2026-05-24 17:28:26'),
(43, 7, 26, 9, '2026-05-24 17:28:26'),
(44, 7, 10, 7, '2026-05-24 17:28:26'),
(45, 7, 8, 10, '2026-05-24 17:28:26'),
(46, 2, 26, 10, '2026-05-24 17:28:26'),
(47, 2, 24, 10, '2026-05-24 17:28:26'),
(48, 2, 17, 9, '2026-05-24 17:28:26'),
(49, 9, 8, 9, '2026-05-24 17:28:26'),
(50, 9, 7, 10, '2026-05-24 17:28:26'),
(51, 9, 13, 8, '2026-05-24 17:28:26'),
(52, 9, 20, 7, '2026-05-24 17:28:26');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `movie_title` varchar(255) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 10),
  `body` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `username`, `movie_title`, `rating`, `body`, `created_at`) VALUES
(1, 1, 'Vladyslav', 'Interstellar', 10, 'Very Interesting movie. Recommended!!', '2026-05-23 22:06:38'),
(2, 1, 'Vladyslav', 'The Godfather', 10, 'An absolute masterpiece. Coppola created something that transcends cinema — every scene, every line is perfect.', '2026-05-24 17:27:24'),
(3, 1, 'Vladyslav', 'Pulp Fiction', 9, 'Tarantino at his best. The non-linear storytelling keeps you hooked from start to finish.', '2026-05-24 17:27:24'),
(4, 1, 'Vladyslav', 'Interstellar', 8, 'Visually stunning and emotionally powerful. The docking scene is one of the greatest in film history.', '2026-05-24 17:27:24'),
(5, 4, 'Vlad', 'The Dark Knight', 10, 'Heath Ledger\'s Joker is the greatest villain performance ever put on screen. A perfect superhero film.', '2026-05-24 17:27:24'),
(6, 4, 'Vlad', 'Fight Club', 9, 'Mind-blowing twist. Fincher masterfully builds tension throughout the entire film.', '2026-05-24 17:27:24'),
(7, 4, 'Vlad', 'Inception', 8, 'A dream within a dream within a dream — Nolan plays with reality like no one else.', '2026-05-24 17:27:24'),
(8, 2, 'Tadei', 'Goodfellas', 10, 'Scorsese\'s best work. The narration style and pacing are unmatched in crime cinema.', '2026-05-24 17:27:24'),
(9, 2, 'Tadei', 'The Shawshank Redemption', 10, 'The most uplifting film ever made. A story about hope that never gets old.', '2026-05-24 17:27:24'),
(10, 2, 'Tadei', 'Parasite', 9, 'Bong Joon-ho delivers a sharp social commentary wrapped in a brilliant thriller.', '2026-05-24 17:27:24'),
(11, 7, 'Ivan', 'Dune', 8, 'Epic world-building and stunning visuals. Villeneuve proves he is one of the best directors working today.', '2026-05-24 17:27:24'),
(12, 7, 'Ivan', 'Blade Runner 2049', 9, 'A rare sequel that surpasses the original. Every frame looks like a painting.', '2026-05-24 17:27:24'),
(13, 7, 'Ivan', 'The Matrix', 10, 'Changed cinema forever. The bullet-time scene alone is worth the watch.', '2026-05-24 17:27:24'),
(14, 9, 'BrBr', 'Joker', 8, 'Joaquin Phoenix gives a career-defining performance. Dark and uncomfortable in the best way.', '2026-05-24 17:27:24'),
(15, 9, 'BrBr', 'Whiplash', 10, 'The most intense film I have ever seen. Fletcher and Andrew\'s dynamic is electric.', '2026-05-24 17:27:24'),
(16, 9, 'BrBr', 'No Country for Old Men', 9, 'Chigurh is terrifying. The Coens craft a masterclass in tension and dread.', '2026-05-24 17:27:24'),
(17, 1, 'Vladyslav', 'The Godfather', 10, 'An absolute masterpiece. Coppola created something that transcends cinema — every scene, every line is perfect.', '2026-05-24 17:28:42'),
(18, 1, 'Vladyslav', 'Pulp Fiction', 9, 'Tarantino at his best. The non-linear storytelling keeps you hooked from start to finish.', '2026-05-24 17:28:42'),
(19, 1, 'Vladyslav', 'Interstellar', 8, 'Visually stunning and emotionally powerful. The docking scene is one of the greatest in film history.', '2026-05-24 17:28:42'),
(20, 4, 'Vlad', 'The Dark Knight', 10, 'Heath Ledger\'s Joker is the greatest villain performance ever put on screen. A perfect superhero film.', '2026-05-24 17:28:42'),
(21, 4, 'Vlad', 'Fight Club', 9, 'Mind-blowing twist. Fincher masterfully builds tension throughout the entire film.', '2026-05-24 17:28:42'),
(22, 4, 'Vlad', 'Inception', 8, 'A dream within a dream within a dream — Nolan plays with reality like no one else.', '2026-05-24 17:28:42'),
(23, 2, 'Tadei', 'Goodfellas', 10, 'Scorsese\'s best work. The narration style and pacing are unmatched in crime cinema.', '2026-05-24 17:28:42'),
(24, 2, 'Tadei', 'The Shawshank Redemption', 10, 'The most uplifting film ever made. A story about hope that never gets old.', '2026-05-24 17:28:42'),
(25, 2, 'Tadei', 'Parasite', 9, 'Bong Joon-ho delivers a sharp social commentary wrapped in a brilliant thriller.', '2026-05-24 17:28:42'),
(26, 7, 'Ivan', 'Dune', 8, 'Epic world-building and stunning visuals. Villeneuve proves he is one of the best directors working today.', '2026-05-24 17:28:42'),
(27, 7, 'Ivan', 'Blade Runner 2049', 9, 'A rare sequel that surpasses the original. Every frame looks like a painting.', '2026-05-24 17:28:42'),
(28, 7, 'Ivan', 'The Matrix', 10, 'Changed cinema forever. The bullet-time scene alone is worth the watch.', '2026-05-24 17:28:42'),
(29, 9, 'BrBr', 'Joker', 8, 'Joaquin Phoenix gives a career-defining performance. Dark and uncomfortable in the best way.', '2026-05-24 17:28:42'),
(30, 9, 'BrBr', 'Whiplash', 10, 'The most intense film I have ever seen. Fletcher and Andrew\'s dynamic is electric.', '2026-05-24 17:28:42'),
(31, 9, 'BrBr', 'No Country for Old Men', 9, 'Chigurh is terrifying. The Coens craft a masterclass in tension and dread.', '2026-05-24 17:28:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$meoZRLHxbr6INP4fE38greusYV1q8MeaNyzuia8BOazOPqzQNWQPq', 'admin', '2026-05-22 18:30:29'),
(2, 'Tadei', 'Tadei@gmail.com', '$2y$10$iNOARWpTlUCC60nfm/w7Du1QWeWNkpm9P0Lwqquh9poKO53bbJrr6', 'user', '2026-05-22 18:38:09'),
(4, 'Vlad', 'vlad@gmail.com', '$2y$10$FKT5i2.awP5eFz84nVh.7OfN/mdxe4E9dv7h3hrGPgpagI5.Uib1a', 'user', '2026-05-23 17:41:39'),
(7, 'Ivan', 'prpr@gmail.com', '$2y$10$WOKHwLvcz7hGKm3c7RJyGeCM3wzlz0q37exseGph4fVKLzOy7pP.a', 'user', '2026-05-23 19:20:25'),
(9, 'BrBr', 'rbrb@gmail.com', '$2y$10$sVScGrVxtqD2m.d968cIKuoEs.87VWaF7Vb9XDrL9TyJhGdzGoV/a', 'user', '2026-05-24 15:15:21');

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

CREATE TABLE `watchlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `added_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`id`, `user_id`, `movie_id`, `added_at`) VALUES
(1, 1, 21, '2026-05-24 10:44:17'),
(3, 1, 1, '2026-05-24 10:44:42'),
(4, 7, 21, '2026-05-24 16:32:55'),
(5, 1, 16, '2026-05-24 17:28:04'),
(6, 1, 17, '2026-05-24 17:28:04'),
(7, 1, 21, '2026-05-24 17:28:04'),
(8, 1, 23, '2026-05-24 17:28:04'),
(9, 4, 1, '2026-05-24 17:28:04'),
(10, 4, 2, '2026-05-24 17:28:04'),
(11, 4, 15, '2026-05-24 17:28:04'),
(12, 4, 24, '2026-05-24 17:28:04'),
(13, 7, 3, '2026-05-24 17:28:04'),
(14, 7, 8, '2026-05-24 17:28:04'),
(15, 7, 10, '2026-05-24 17:28:04'),
(16, 7, 26, '2026-05-24 17:28:04'),
(17, 2, 5, '2026-05-24 17:28:04'),
(18, 2, 9, '2026-05-24 17:28:04'),
(19, 2, 14, '2026-05-24 17:28:04'),
(20, 9, 6, '2026-05-24 17:28:04'),
(21, 9, 11, '2026-05-24 17:28:04'),
(22, 9, 13, '2026-05-24 17:28:04'),
(23, 9, 20, '2026-05-24 17:28:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rating` (`user_id`,`movie_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `watchlist`
--
ALTER TABLE `watchlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `watchlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watchlist_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
