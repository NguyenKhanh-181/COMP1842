-- Enhancement update for the Internet Joke Database `ijdb`: ban / unban users
-- Run this ONCE in phpMyAdmin (database ijdb -> SQL tab -> paste -> Go).
--
-- banned = 0 -> normal account, banned = 1 -> cannot log in

USE `ijdb`;

ALTER TABLE `users` ADD COLUMN `banned` tinyint(1) NOT NULL DEFAULT 0 AFTER `email`;
