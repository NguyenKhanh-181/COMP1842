-- =========================================================
--  Internet Joke Database (IJDB)
--  Import this file in phpMyAdmin (Import tab) to create the
--  `ijdb` database with sample data.
--  It only touches the `ijdb` database - week4 / cw are not changed.
--
--  Demo accounts:
--    admin / admin123   (role: admin)
--    cat   / cat123     (role: user)
--    dog   / dog123     (role: user)
-- =========================================================

CREATE DATABASE IF NOT EXISTS `ijdb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ijdb`;

DROP TABLE IF EXISTS `jokes`;
DROP TABLE IF EXISTS `category`;
DROP TABLE IF EXISTS `contact`;
DROP TABLE IF EXISTS `users`;

-- ---------------------------------------------------------
-- users: login accounts (role = 'user' or 'admin')
-- password is stored as a hash (password_hash in PHP)
-- ---------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `email` varchar(100) DEFAULT NULL,
  `banned` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------
-- category: what a joke is about (Celebrity, Animal, ...)
-- ---------------------------------------------------------
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `icon` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------
-- jokes: a text joke or a meme (image + optional caption)
-- each joke belongs to ONE category and ONE author (user)
-- ---------------------------------------------------------
CREATE TABLE `jokes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `joketext` text DEFAULT NULL,
  `jokedate` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `type` enum('joke','meme') NOT NULL DEFAULT 'joke',
  `authorid` int(11) DEFAULT NULL,
  `categoryid` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_jokes_author` (`authorid`),
  KEY `fk_jokes_category` (`categoryid`),
  CONSTRAINT `fk_jokes_author` FOREIGN KEY (`authorid`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_jokes_category` FOREIGN KEY (`categoryid`) REFERENCES `category` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------
-- contact: messages sent from the Contact page + admin reply
-- ---------------------------------------------------------
CREATE TABLE `contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------
-- Sample data
-- ---------------------------------------------------------
INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`) VALUES
(1, 'admin', '$2y$10$gqebZITh/52Ljp0hFfyN1OjBcADqEDCJD4C4w1YMf1Xmh3IJ8078m', 'admin', 'admin@ijdb.com'),
(2, 'cat',   '$2y$10$MoA3faauNrDuzAKOE7AgUey2z5.SQiYQmGg/FZcA0Z5ICsOEzVNLK', 'user',  'cat111@gmail.com'),
(3, 'dog',   '$2y$10$TusuAUq8kNVg/J2H1D3A4u0NmsQJMvTu.6kNW9z/BlRVHdtSUTfqW', 'user',  'dog111@email.com');

INSERT INTO `category` (`id`, `name`, `description`, `icon`) VALUES
(1, 'Celebrity',   'Jokes about famous people and the star life',  '🌟'),
(2, 'Animal',      'Cats, dogs, fish and every creature in between', '🐶'),
(3, 'Programming', 'For people who speak fluent bug',               '💻'),
(4, 'School',      'Homework, teachers and exam stress',            '📚'),
(5, 'Food',        'Snacks, chefs and very punny meals',            '🍕'),
(6, 'Sport',       'Goals, coaches and sweaty puns',                '⚽');

INSERT INTO `jokes` (`joketext`, `jokedate`, `image`, `type`, `authorid`, `categoryid`) VALUES
('I asked a famous singer for a selfie. She said "Sure!" and took one of herself.', '2026-10-01', NULL, 'joke', 2, 1),
('Why did the movie star bring a ladder to the awards show? She heard the after-party was on a whole other level.', '2026-10-03', NULL, 'joke', 3, 1),
('Why don''t cats play poker in the jungle? Too many cheetahs.', '2026-10-04', NULL, 'joke', 2, 2),
('What do you call a sleeping dinosaur? A dino-snore.', '2026-10-06', NULL, 'joke', 3, 2),
('Why are fish so smart? Because they live in schools.', '2026-10-07', NULL, 'joke', 2, 2),
('Why do programmers prefer dark mode? Because light attracts bugs.', '2026-10-08', NULL, 'joke', 1, 3),
('There are 10 types of people in the world: those who understand binary and those who don''t.', '2026-10-10', NULL, 'joke', 3, 3),
('Why was the maths book sad? It had too many problems.', '2026-10-12', NULL, 'joke', 2, 4),
('Why did the student eat his homework? The teacher said it was a piece of cake.', '2026-10-14', NULL, 'joke', 3, 4),
('I''m on a seafood diet. I see food and I eat it.', '2026-10-15', NULL, 'joke', 2, 5),
('Why did the tomato blush? Because it saw the salad dressing.', '2026-10-17', NULL, 'joke', 3, 5),
('Why are basketball players messy eaters? They are always dribbling.', '2026-10-18', NULL, 'joke', 1, 6),
('Anh 7 đã cười 😄', '2026-10-20', 'Anh7dacuoi.jpg', 'meme', 2, 6),
('When the stream finally hits 1 million viewers', '2026-10-22', 'SpeedNguyen.jpg', 'meme', 3, 1),
('When the teacher asks who copied the homework: "Không thể chứng minh"', '2026-10-24', 'Kothechungminh.jpg', 'meme', 1, 4);

INSERT INTO `contact` (`name`, `email`, `message`, `reply`, `created_at`) VALUES
('cat', 'cat111@gmail.com', 'Love the animal jokes! Can you add more?', 'Thanks! More cat jokes coming soon 🐱', '2026-10-20 10:15:00'),
('Visitor', 'visitor@email.com', 'Could you add a category for dad jokes?', NULL, '2026-10-25 14:30:00');
