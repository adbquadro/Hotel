-- Создание таблицы гостей
CREATE TABLE `guests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `checkin_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `red_bull_used` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 - выдана банка',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица для хранения запасов (одна строка)
CREATE TABLE `inventory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `red_bull_count` int(11) NOT NULL DEFAULT 100,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Вставляем начальное значение 100 банок
INSERT INTO `inventory` (`red_bull_count`) VALUES (100);

ALTER TABLE `guests` ADD COLUMN `photo_path` varchar(500) DEFAULT NULL;