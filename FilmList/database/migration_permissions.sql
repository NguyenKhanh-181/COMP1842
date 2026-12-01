-- Permissions update for the Film Review database `cw`
-- Run this ONCE in phpMyAdmin (database cw -> SQL tab -> paste -> Go).
--
-- Before: a review stored the writer's NAME (review.reviewername).
-- After:  a review stores the writer's ID (review.userid -> users.id).
--         If a user is deleted, their reviews stay with userid = NULL,
--         so a new account with the same name cannot take them over.

-- BEFORE YOU RUN IT: make a backup (phpMyAdmin -> cw -> Export -> Go).
--
-- Optional check first: reviews whose writer name is NOT an account.
-- After the update these reviews show as "Former member".
--   SELECT id, reviewername FROM review
--   WHERE reviewername NOT IN (SELECT username FROM users);

USE `cw`;

-- 1. New column for the writer's user ID
ALTER TABLE `review` ADD COLUMN `userid` int(11) DEFAULT NULL AFTER `filmid`;

-- 2. Fill it in for the reviews that already exist (match by name)
UPDATE `review`
JOIN `users` ON `users`.`username` = `review`.`reviewername`
SET `review`.`userid` = `users`.`id`;

-- 3. Link review.userid to users.id
ALTER TABLE `review`
  ADD KEY `fk_review_user` (`userid`),
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`userid`) REFERENCES `users` (`id`) ON DELETE SET NULL;

-- 4. The old name column is not needed any more (the name comes from users)
ALTER TABLE `review` DROP COLUMN `reviewername`;
