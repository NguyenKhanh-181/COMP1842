-- Film Review database `cw` - exported 2026-10-28 04:55:47
CREATE DATABASE IF NOT EXISTS `cw` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cw`;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `contact`;
CREATE TABLE `contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `contact` (`id`, `name`, `email`, `message`, `reply`, `created_at`) VALUES ('3', 'cat', 'cat111@gmail.com', 'Nice website', 'Thank you', '2026-04-24 11:55:43');
INSERT INTO `contact` (`id`, `name`, `email`, `message`, `reply`, `created_at`) VALUES ('4', 'cat', 'cat111@gmail.com', 'Hi', 'hi', '2026-04-24 14:14:09');

DROP TABLE IF EXISTS `film`;
CREATE TABLE `film` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `releaseyear` int(11) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `director` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('2', 'Titanic', 'Titanic.jpg', 'A young aristocrat falls in love with a penniless artist aboard the RMS Titanic during its doomed maiden voyage across the Atlantic in 1912.', 'Romance, Drama', '1997', '194', 'James Cameron');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('3', 'Interstellar', 'Interstella.jpg', 'As Earth slowly becomes uninhabitable, a former pilot leads a team of astronauts through a wormhole to search for a new home for humanity.', 'Sci-Fi, Adventure, Drama', '2014', '169', 'Christopher Nolan');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('4', 'Batman', 'Batman.jpg', 'In The Dark Knight, Batman faces the Joker, a criminal mastermind who pushes Gotham City into chaos and forces the hero to test the limits of his own rules.', 'Action, Crime, Drama', '2008', '152', 'Christopher Nolan');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('5', 'Tom and Jerry', 'TomandJerry.jpg', 'The famous cat and mouse take their never-ending rivalry to a luxury New York hotel, where a new employee hires Tom to get rid of Jerry before a big wedding.', 'Animation, Comedy, Family', '2021', '101', 'Tim Story');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('6', 'LIfe of Pi', 'LifeofPi.jpg', 'After a shipwreck, a teenage boy is left adrift in the Pacific Ocean on a lifeboat with an unexpected companion: a Bengal tiger named Richard Parker.', 'Adventure, Drama, Fantasy', '2012', '127', 'Ang Lee');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('7', 'The Housemaid', 'TheHousemaid.png', 'A young woman takes a job as a live-in housemaid for a wealthy family, but soon discovers that the perfect household is hiding dangerous secrets.', 'Thriller, Mystery', '2025', '131', 'Paul Feig');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('8', 'Kungfu Panda', 'KungfuPanda.jpg', 'Po, a clumsy panda who loves kung fu, is unexpectedly chosen as the Dragon Warrior and must protect the Valley of Peace from the snow leopard Tai Lung.', 'Animation, Action, Comedy', '2008', '92', 'Mark Osborne, John Stevenson');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('12', 'Avengers', 'Avengers.jpg', 'In Avengers: Endgame, the surviving heroes unite for one final mission to undo the damage after Thanos wiped out half of all life in the universe.', 'Action, Adventure, Sci-Fi', '2019', '181', 'Anthony Russo, Joe Russo');
INSERT INTO `film` (`id`, `title`, `poster`, `description`, `genre`, `releaseyear`, `duration`, `director`) VALUES ('14', 'Venom', 'Venom.jpg', 'Journalist Eddie Brock bonds with an alien symbiote that gives him incredible powers and a dangerous, hungry new personality.', 'Action, Sci-Fi', '2018', '112', 'Ruben Fleischer');

DROP TABLE IF EXISTS `review`;
CREATE TABLE `review` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reviewtext` text DEFAULT NULL,
  `reviewdate` date DEFAULT NULL,
  `filmid` int(11) DEFAULT NULL,
  `reviewername` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_review_film` (`filmid`),
  CONSTRAINT `fk_review_film` FOREIGN KEY (`filmid`) REFERENCES `film` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `review` (`id`, `reviewtext`, `reviewdate`, `filmid`, `reviewername`) VALUES ('61', 'Best movie', '2026-04-24', '12', 'cat');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(10) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`) VALUES ('3', 'admin', '$2y$10$sKCY4pWX1ZjrjBPIif2Hoe1ZVM9hP4zCPA4okME5.0qMGCd/E1zbm', 'admin', 'admin@email.com');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`) VALUES ('5', 'lizard', '$2y$10$Xy/afstllMh89SWzrJjuD.BxPUJmKrw14xy4hwMQD2Na4jw.VmuOi', 'user', 'lizard111@email.com');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`) VALUES ('6', 'dog', '$2y$10$JRuUH06jtNepn4JXoCKzO.Wh2Oye3f5Y6IFdElhVPyDUq.wF4kh4u', 'user', 'dog111@email.com');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`) VALUES ('7', 'cat', '$2y$10$tcPJdMiS9xLFpaajTHrFN.WtyyJjhiXLuzAP6YaFbIvwqLDcBMfPa', 'user', 'cat111@gmail.com');

SET FOREIGN_KEY_CHECKS=1;
