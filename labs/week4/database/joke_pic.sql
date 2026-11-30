-- Week 4 task 3: a joke table with an image column (Displaying Images, slide 8)
-- Run in phpMyAdmin on the mrnam database
CREATE TABLE IF NOT EXISTS `joke_pic` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `joketext` TEXT NOT NULL,
  `jokedate` DATE NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `joke_pic` (`joketext`, `jokedate`, `image`) VALUES
('Why did the chicken cross the road? To get to the other side.', '2026-10-06', 'chicken.svg'),
('Doctor, doctor, I feel like a pair of curtains. Pull yourself together!', '2026-10-13', 'doctor.svg'),
('Knock knock. Who''s there? Lettuce. Lettuce who? Lettuce in, it''s cold out here!', '2026-10-20', 'knocker.svg');
