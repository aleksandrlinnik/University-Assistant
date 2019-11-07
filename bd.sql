-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Ноя 07 2019 г., 20:37
-- Версия сервера: 5.6.41
-- Версия PHP: 5.5.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `university-assistant`
--

-- --------------------------------------------------------

--
-- Структура таблицы `ac-entrants`
--

CREATE TABLE `ac-entrants` (
  `id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `added` datetime NOT NULL,
  `surname` text NOT NULL,
  `name` text NOT NULL,
  `patronymic` text NOT NULL,
  `floor` int(1) NOT NULL,
  `date` date NOT NULL,
  `INN` int(10) NOT NULL,
  `document` text NOT NULL,
  `document-series` text NOT NULL,
  `document-number` int(6) NOT NULL,
  `document-issued` text NOT NULL,
  `phone` text NOT NULL,
  `email` text NOT NULL,
  `place-registration` text NOT NULL,
  `registrations-index` int(11) NOT NULL,
  `registrations-region` text NOT NULL,
  `registrations-area` text NOT NULL,
  `registrations-city` text NOT NULL,
  `registrations-street` text NOT NULL,
  `registrations-house` text NOT NULL,
  `registrations-apartment` int(11) NOT NULL,
  `residences-index` int(11) NOT NULL,
  `residences-region` text NOT NULL,
  `residences-area` text NOT NULL,
  `residences-city` text NOT NULL,
  `residences-street` text NOT NULL,
  `residences-house` text NOT NULL,
  `residences-apartment` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `ac-entrants`
--

INSERT INTO `ac-entrants` (`id`, `status`, `added`, `surname`, `name`, `patronymic`, `floor`, `date`, `INN`, `document`, `document-series`, `document-number`, `document-issued`, `phone`, `email`, `place-registration`, `registrations-index`, `registrations-region`, `registrations-area`, `registrations-city`, `registrations-street`, `registrations-house`, `registrations-apartment`, `residences-index`, `residences-region`, `residences-area`, `residences-city`, `residences-street`, `residences-house`, `residences-apartment`) VALUES
(1, 1, '2019-08-21 13:03:53', 'Линник', 'Александр', 'Дмитриевич', 1, '2000-01-08', 2147483640, 'паспорт', '9316', 1375, 'Миграционной службой МВД ДНР ', '380713229157', 'aleksandr.linnik.00@gmail.com', 'ДНР', 283092, 'Донецкая', 'Буденновский', 'Донецк', 'Багратиона', '22', 26, 283092, 'Донецкая', 'Буденновский', 'Донецк', 'Нижнекурганская', '13', 24),
(2, 1, '2019-08-20 21:15:21', 'Якушкина', 'Валерия', 'Александровна', 0, '1999-11-25', 2147483647, 'паспорт', '9316', 1375, 'Миграционной службой МВД ДНР 01.06.2016', '380713229157', '00@gmail.com', 'ДНР', 283092, 'Донецка', 'Буденновский', 'Донецк', 'Антропова', '5', 8, 283092, 'Донецкая', 'Буденновский', 'Донецк', 'Антропова', '5', 8),
(5, 1, '2019-08-21 12:51:28', 'Иванов', 'Иван', 'Иванович', 1, '2000-12-01', 2147483647, 'ролр', 'лорол', 876687, 'р', '654456', '65@js.d', 'оло', 68786, 'олролр', 'олол', 'ролролр', 'ролол', 'рлор', 675, 87678, 'hghjhj', 'порп', 'орпорп', 'опо', 'орпорпорп', 786678),
(6, 1, '2019-08-21 13:00:42', 'Вридрих', 'Илья', 'Владимирович', 1, '1111-10-01', 2147483647, '', '', 0, '', '380712589696', '', '', 0, '', '', '', '', '', 0, 0, '', '', '', '', '', 0),
(7, 1, '2019-09-02 18:18:34', 'Петров', 'Иван', 'Васильевич', 1, '2019-05-11', 2147483647, '', '', 0, '', '', '', '', 0, '', '', '', '', '', 0, 0, '', '', '', '', '', 0);

-- --------------------------------------------------------

--
-- Структура таблицы `ac-specialties`
--

CREATE TABLE `ac-specialties` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `educational institution` int(11) NOT NULL,
  `code` text NOT NULL,
  `name` text NOT NULL,
  `fulll name` text NOT NULL,
  `budgetary place` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `ac-specialties`
--

INSERT INTO `ac-specialties` (`id`, `status`, `educational institution`, `code`, `name`, `fulll name`, `budgetary place`) VALUES
(1, 0, 1, '0', '-', '-', 0),
(2, 0, 1, '42.02.01', 'РЕ', 'Реклама', 0),
(3, 1, 1, '42.02.02', 'ИД', 'Издательское дело', 1),
(4, 1, 1, '38.02.01', 'БУ', 'Экономика и бухгалтерский учет', 1),
(6, 1, 1, '38.02.07', 'БД', 'Банковское дело', 1),
(7, 1, 1, '09.02.05', 'ПИ', 'Прикладная информатика', 1),
(8, 1, 1, '09.02.03', 'ПО', 'Программирование в компьютерных системах', 48),
(9, 0, 1, '09.02.01', 'КСК', 'Компьютерные системы и комплексы', 0),
(10, 0, 1, '09.02.02', 'КС', 'Компьютерные сети', 0),
(11, 0, 1, '11.02.11', 'ССК', 'Сети связи и системы коммутации', 0),
(12, 0, 1, '10.02.02', 'ИБ', 'Информационная безопасность телекоммуникационных систем', 0),
(13, 1, 1, '15.02.07', 'АТП', 'Автоматизация технологических процессов', 12);

-- --------------------------------------------------------

--
-- Структура таблицы `dossier`
--

CREATE TABLE `dossier` (
  `id` int(11) NOT NULL,
  `ac-entrants` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '0 - дело удалено, 1 - дело создано, 2 - зачислен',
  `enrolled` int(11) DEFAULT NULL COMMENT 'Зачислен на специальность',
  `date` datetime NOT NULL,
  `educational_institution` int(11) NOT NULL,
  `form_education` int(1) NOT NULL DEFAULT '1' COMMENT '1 - очная 2-заочная 3-очно-заочная',
  `1_prioritet` int(11) NOT NULL DEFAULT '0',
  `2_prioritet` int(11) NOT NULL DEFAULT '0',
  `3_prioritet` int(11) NOT NULL DEFAULT '0',
  `rus_5` text NOT NULL,
  `rus_100` int(11) NOT NULL,
  `mat_5` text NOT NULL,
  `mat_100` int(11) NOT NULL,
  `tvorch` int(11) NOT NULL,
  `dop_bal` int(11) NOT NULL,
  `sr_obr_5` text NOT NULL,
  `sr_obr_100` int(11) NOT NULL,
  `lgoti` int(1) NOT NULL DEFAULT '0',
  `lgoti_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `dossier`
--

INSERT INTO `dossier` (`id`, `ac-entrants`, `status`, `enrolled`, `date`, `educational_institution`, `form_education`, `1_prioritet`, `2_prioritet`, `3_prioritet`, `rus_5`, `rus_100`, `mat_5`, `mat_100`, `tvorch`, `dop_bal`, `sr_obr_5`, `sr_obr_100`, `lgoti`, `lgoti_name`) VALUES
(1, 1, 1, NULL, '2019-08-17 00:00:00', 1, 1, 8, 9, 11, '5', 100, '5', 100, 0, 0, '5', 100, 0, ''),
(2, 2, 1, NULL, '2019-08-08 00:00:00', 1, 1, 8, 9, 11, '5', 100, '5', 100, 0, 0, '5', 100, 0, ''),
(3, 1, 1, NULL, '2019-08-30 00:00:00', 1, 1, 7, 9, 11, '5', 100, '5', 100, 0, 0, '5', 100, 0, ''),
(18, 2, 1, NULL, '2019-09-02 18:31:00', 1, 1, 1, 1, 1, '', 0, '', 0, 0, 0, '', 0, 0, '');

-- --------------------------------------------------------

--
-- Структура таблицы `educational institution`
--

CREATE TABLE `educational institution` (
  `id` int(11) NOT NULL,
  `category` int(11) NOT NULL,
  `name` text NOT NULL,
  `full name` text NOT NULL,
  `director` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `educational institution`
--

INSERT INTO `educational institution` (`id`, `category`, `name`, `full name`, `director`) VALUES
(1, 1, 'ГПОУ \"Донецкий техникум промышленной автоматики\"', 'Государственное профессиональное образовательное учреждение \"Донецкий техникум промышленной автоматики\"', ' Максецкий А.И.');

-- --------------------------------------------------------

--
-- Структура таблицы `institution category`
--

CREATE TABLE `institution category` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `institution category`
--

INSERT INTO `institution category` (`id`, `name`) VALUES
(1, 'Среднее профессиональное образование');

-- --------------------------------------------------------

--
-- Структура таблицы `user-category`
--

CREATE TABLE `user-category` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `admission-campaign` int(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `user-category`
--

INSERT INTO `user-category` (`id`, `name`, `admission-campaign`) VALUES
(1, 'Суперпользователь', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL,
  `category` int(11) NOT NULL,
  `educational_institution` int(11) NOT NULL,
  `login` text NOT NULL,
  `password` text NOT NULL,
  `token` text NOT NULL,
  `name` text NOT NULL,
  `surname` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `status`, `category`, `educational_institution`, `login`, `password`, `token`, `name`, `surname`) VALUES
(1, 1, 1, 1, 'admin', '150376ls', '345640923185652447', 'Александр', 'Линник'),
(2, 1, 1, 1, 'tqf7d5', 'tqf7d5', '', 'Андрей', 'Пугач');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `ac-entrants`
--
ALTER TABLE `ac-entrants`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `ac-specialties`
--
ALTER TABLE `ac-specialties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `educational institution` (`educational institution`);

--
-- Индексы таблицы `dossier`
--
ALTER TABLE `dossier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ac-entrants` (`ac-entrants`),
  ADD KEY `educational_institution` (`educational_institution`),
  ADD KEY `1_prioritet` (`1_prioritet`),
  ADD KEY `2_prioritet` (`2_prioritet`),
  ADD KEY `3_prioritet` (`3_prioritet`),
  ADD KEY `enrolled` (`enrolled`);

--
-- Индексы таблицы `educational institution`
--
ALTER TABLE `educational institution`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category` (`category`);

--
-- Индексы таблицы `institution category`
--
ALTER TABLE `institution category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user-category`
--
ALTER TABLE `user-category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category` (`category`),
  ADD KEY `educational institution` (`educational_institution`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `ac-entrants`
--
ALTER TABLE `ac-entrants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `ac-specialties`
--
ALTER TABLE `ac-specialties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `dossier`
--
ALTER TABLE `dossier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT для таблицы `educational institution`
--
ALTER TABLE `educational institution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `institution category`
--
ALTER TABLE `institution category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `user-category`
--
ALTER TABLE `user-category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `ac-specialties`
--
ALTER TABLE `ac-specialties`
  ADD CONSTRAINT `ac-specialties_ibfk_1` FOREIGN KEY (`educational institution`) REFERENCES `educational institution` (`id`);

--
-- Ограничения внешнего ключа таблицы `dossier`
--
ALTER TABLE `dossier`
  ADD CONSTRAINT `dossier_ibfk_1` FOREIGN KEY (`ac-entrants`) REFERENCES `ac-entrants` (`id`),
  ADD CONSTRAINT `dossier_ibfk_2` FOREIGN KEY (`educational_institution`) REFERENCES `educational institution` (`id`),
  ADD CONSTRAINT `dossier_ibfk_3` FOREIGN KEY (`1_prioritet`) REFERENCES `ac-specialties` (`id`),
  ADD CONSTRAINT `dossier_ibfk_4` FOREIGN KEY (`2_prioritet`) REFERENCES `ac-specialties` (`id`),
  ADD CONSTRAINT `dossier_ibfk_5` FOREIGN KEY (`3_prioritet`) REFERENCES `ac-specialties` (`id`),
  ADD CONSTRAINT `dossier_ibfk_6` FOREIGN KEY (`enrolled`) REFERENCES `ac-specialties` (`id`);

--
-- Ограничения внешнего ключа таблицы `educational institution`
--
ALTER TABLE `educational institution`
  ADD CONSTRAINT `educational institution_ibfk_1` FOREIGN KEY (`category`) REFERENCES `institution category` (`id`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`category`) REFERENCES `user-category` (`id`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`educational_institution`) REFERENCES `educational institution` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
