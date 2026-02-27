CREATE TABLE IF NOT EXISTS `Ratings` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`user_id` int NOT NULL,
	`game_id` int NOT NULL,
	`rating` tinyint NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Users` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`user_name` varchar(255) NOT NULL,
	`password_hash` varchar(255) NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Shopping_Cart` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`user_id` int NOT NULL,
	`game_id` int NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Company_Manufacturer` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`name_company` varchar(255) NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Genres` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`name_genres` varchar(255) NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Bord_Games` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`title` varchar(255) NOT NULL,
	`genre_id` int NOT NULL,
	`company_id` int NOT NULL,
	`complexity_id` int NOT NULL,
	`min_players` int NOT NULL,
	`max_players` int NOT NULL,
	`age` int NOT NULL,
	`price` int NOT NULL,
	`description` text NOT NULL,
	`average_rating` decimal(10,0) NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Recomendation_Requests` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`user_id` int NOT NULL,
	`genre` int NOT NULL,
	`age` int NOT NULL,
	`complexity` int NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Recommendations` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`request_id` int NOT NULL,
	`game_id` int NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Complexity` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`name_complexity` varchar(255) NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Orders` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`user_id` int NOT NULL,
	`name` varchar(255) NOT NULL,
	`email` varchar(255) NOT NULL,
	`address` text NOT NULL,
	`phone` varchar(20) NOT NULL,
	`total_amount` decimal(10,2) NOT NULL,
	`status` enum('pending', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
	`created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Order_Items` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`order_id` int NOT NULL,
	`game_id` int NOT NULL,
	`price` decimal(10,2) NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE ratings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    game_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_rating (game_id, user_id)
);

ALTER TABLE `Ratings` ADD CONSTRAINT `Ratings_fk1` FOREIGN KEY (`user_id`) REFERENCES `Users`

-- Добавляем описания для игр
UPDATE Bord_Games SET description = 'Классическая настольная игра в жанре экономической стратегии. Игроки соревнуются в покупке, продаже и аренде недвижимости, пытаясь разорить своих соперников. Игра развивает стратегическое мышление и навыки ведения переговоров.' WHERE title = 'Monopoly';

UPDATE Bord_Games SET description = 'Увлекательная игра на логику и дедукцию. Игроки расследуют таинственное убийство, собирая улики и выдвигая гипотезы. Идеально подходит для вечеринок и семейных посиделок.' WHERE title = 'Clue';

UPDATE Bord_Games SET description = 'Стратегическая игра, где игроки управляют своими армиями и сражаются за контроль над территорией. Требует тактического мышления и умения предугадывать действия противника.' WHERE title = 'Risk';

UPDATE Bord_Games SET description = 'Классическая игра в слова, где игроки составляют слова из букв на игровом поле. Развивает словарный запас и стратегическое мышление.' WHERE title = 'Scrabble';

UPDATE Bord_Games SET description = 'Захватывающая игра на логику и дедукцию, где игроки пытаются разгадать секретный код. Отлично подходит для развития аналитического мышления.' WHERE title = 'Mastermind';

UPDATE Bord_Games SET description = 'Стратегическая игра, где игроки строят свои поселения и дороги, торгуют ресурсами и развивают свою цивилизацию. Развивает планирование и навыки ведения переговоров.' WHERE title = 'Catan';

UPDATE Bord_Games SET description = 'Увлекательная игра на внимательность и скорость реакции. Игроки должны быстро находить совпадающие картинки на картах. Отлично подходит для развития зрительной памяти.' WHERE title = 'Dobble';

UPDATE Bord_Games SET description = 'Классическая игра в слова, где игроки составляют слова из букв на игровом поле. Развивает словарный запас и стратегическое мышление.' WHERE title = 'Scrabble';

UPDATE Bord_Games SET description = 'Стратегическая игра, где игроки управляют своими армиями и сражаются за контроль над территорией. Требует тактического мышления и умения предугадывать действия противника.' WHERE title = 'Risk';

UPDATE Bord_Games SET description = 'Увлекательная игра на логику и дедукцию, где игроки пытаются разгадать секретный код. Отлично подходит для развития аналитического мышления.' WHERE title = 'Mastermind';