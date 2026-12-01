-- Enhancement update for the Film Review database `cw`: ban / unban users
-- Run this ONCE in phpMyAdmin (database cw -> SQL tab -> paste -> Go).
-- (Run migration_permissions.sql first if you have not done it yet.)
--
-- banned = 0 -> normal account, banned = 1 -> cannot log in

USE `cw`;

ALTER TABLE `users` ADD COLUMN `banned` tinyint(1) NOT NULL DEFAULT 0 AFTER `email`;
