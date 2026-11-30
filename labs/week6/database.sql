-- COMP1841 Week 6 Database Setup
-- Run this in phpMyAdmin or MySQL console for database mrnam

CREATE DATABASE IF NOT EXISTS `mrnam` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mrnam`;

-- 1. Create table author (Slide 8)
CREATE TABLE IF NOT EXISTS `author` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample authors
INSERT INTO `author` (`id`, `name`, `email`) VALUES
(1, 'Matt Prichard', 'matt@example.com'),
(2, 'Nam Lam', 'nam@example.com'),
(3, 'Le Thanh Ngan', 'lethanhngan@example.com')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 2. Ensure authorid column exists in joke table (Slide 9)
-- In case joke already has categoryid, default is set to 1
CREATE TABLE IF NOT EXISTS `joke` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `joketext` TEXT DEFAULT NULL,
  `jokedate` DATE NOT NULL,
  `authorid` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_joke_author` (`authorid`),
  CONSTRAINT `fk_joke_author` FOREIGN KEY (`authorid`) REFERENCES `author` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
