-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Янв 10 2020 г., 15:28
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
-- База данных: `admission-campaign`
--

-- --------------------------------------------------------

--
-- Структура таблицы `ac-entrants`
--

CREATE TABLE `ac-entrants` (
  `id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `added` datetime NOT NULL COMMENT 'Добавлен',
  `edited` datetime DEFAULT NULL COMMENT 'Отредактирован',
  `surname` text NOT NULL,
  `name` text NOT NULL,
  `patronymic` text NOT NULL,
  `floor` int(1) NOT NULL COMMENT 'Пол: 0-жен, 1-муж',
  `date` date NOT NULL,
  `INN` text NOT NULL,
  `document` text NOT NULL,
  `document-series` text NOT NULL,
  `document-number` int(6) NOT NULL,
  `document-issued` text NOT NULL,
  `phone` text NOT NULL,
  `phone-mother` text NOT NULL,
  `phone-father` text NOT NULL,
  `name-mother` text NOT NULL,
  `name-father` text NOT NULL,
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

INSERT INTO `ac-entrants` (`id`, `status`, `added`, `edited`, `surname`, `name`, `patronymic`, `floor`, `date`, `INN`, `document`, `document-series`, `document-number`, `document-issued`, `phone`, `phone-mother`, `phone-father`, `name-mother`, `name-father`, `email`, `place-registration`, `registrations-index`, `registrations-region`, `registrations-area`, `registrations-city`, `registrations-street`, `registrations-house`, `registrations-apartment`, `residences-index`, `residences-region`, `residences-area`, `residences-city`, `residences-street`, `residences-house`, `residences-apartment`) VALUES
(1, 1, '2019-11-19 18:30:48', '2019-12-03 20:47:31', 'Линник', 'Александр', 'Дмитриевич', 1, '2000-01-08', '2147483640', 'паспорт', '9316', 1375, 'Миграционной службой МВД ДНР (019) 01.06.2016', '380713229157', '380713219281', '', 'Чикалюк Наталья Николаевна', 'Линник Дмитрий Александрович', 'aleksandr.linnik.00@gmail.com', 'ДНР', 283092, 'Донецкая', 'Буденновский', 'Донецк', 'Багратиона', '22', 26, 283092, 'Донецкая', 'Буденновский', 'Донецк', 'Нижнекурганская', '13', 24),
(2, 1, '2019-08-20 21:15:21', '2019-12-06 16:24:41', 'Якушкина', 'Валерия', 'Александровна', 0, '1999-11-25', '2147483647', 'паспорт', '9316', 1375, 'Миграционной службой МВД ДНР 01.06.2016', '380713229157', '4875283745', '', '', '', '00@gmail.com', 'ДНР', 283092, 'Донецка', 'Буденновский', 'Донецк', 'Антропова', '5', 8, 283092, 'Донецкая', 'Буденновский', 'Донецк', 'Антропова', '5', 8),
(3, 1, '2019-12-06 16:12:56', '2019-12-06 16:15:41', 'Узурбаева', 'Вероника', 'Николавна', 0, '1999-10-25', '2120483647', 'адресная справка ДНР', '2589', 25896, 'Миграционной службой МВД ДНР (016)', '380716985214', '380712569874', '380710023536', 'Узурбаева Лилия Дмитриевна', 'Узурбаева Николай Викторович', '', 'ДНР', 283000, 'Донецкая', 'Ворошиловский', 'Донецк', 'Артема', '135', 25, 283000, 'Донецкая', 'Ворошиловский', 'Донецк', 'Артема', '135', 25),
(24, 1, '2019-12-06 16:55:30', '2019-12-06 16:58:08', 'Иванченко', 'Елисей', 'Федорович', 1, '2000-02-06', '111111111111', 'паспорт', '2589', 859602, 'Миграционной службой МВД ДНР (016)', '380715896565', '380715896565', '', 'Иващенко Наталья Игоревна', '', '', 'ДНР', 0, '', '', '', '', '', 0, 0, '', '', '', '', '', 0);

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
  `full_name` text NOT NULL,
  `budgetary_place` int(11) NOT NULL,
  `lgoti_place` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `ac-specialties`
--

INSERT INTO `ac-specialties` (`id`, `status`, `educational institution`, `code`, `name`, `full_name`, `budgetary_place`, `lgoti_place`) VALUES
(1, 0, 1, '0', '-', '-', 0, 0),
(2, 1, 1, '42.02.01', 'РЕ', 'Реклама', 42, 0),
(3, 1, 1, '42.02.02', 'ИД', 'Издательское дело', 12, 0),
(4, 1, 1, '38.02.01', 'БУ', 'Экономика и бухгалтерский учет', 12, 0),
(6, 1, 1, '38.02.07', 'БД', 'Банковское дело', 12, 0),
(7, 1, 1, '09.02.05', 'ПИ', 'Прикладная информатика', 24, 0),
(8, 1, 1, '09.02.03', 'ПО', 'Программирование в компьютерных системах', 48, 0),
(9, 1, 1, '09.02.01', 'КСК', 'Компьютерные системы и комплексы', 12, 0),
(10, 1, 1, '09.02.02', 'КС', 'Компьютерные сети', 12, 0),
(11, 0, 1, '11.02.11', 'ССК', 'Сети связи и системы коммутации', 12, 0),
(12, 1, 1, '10.02.02', 'ИБ', 'Информационная безопасность телекоммуникационных систем', 12, 0),
(13, 1, 1, '15.02.07', 'АТП', 'Автоматизация технологических процессов', 12, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `dossier`
--

CREATE TABLE `dossier` (
  `id` int(11) NOT NULL,
  `ac-entrants` int(11) NOT NULL COMMENT 'ID абитуриента',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '0 - дело удалено, 1 - дело создано, 2 - зачислен',
  `enrolled` int(11) DEFAULT NULL COMMENT 'Зачислен на специальность',
  `added` datetime NOT NULL COMMENT 'Добавлено',
  `edited` datetime DEFAULT NULL COMMENT 'Отредактировано',
  `deleted` datetime DEFAULT NULL COMMENT 'Дело закрыто',
  `educational_institution` int(11) NOT NULL,
  `form_education` int(1) NOT NULL DEFAULT '1' COMMENT '1 - очная 2-заочная 3-очно-заочная',
  `if_education` int(1) NOT NULL DEFAULT '1' COMMENT '1-в рамках контрольных цифр приёма. 2-места по договорам об оказании платных образовательных услуг',
  `name-ed` text NOT NULL COMMENT 'Наименование учебного заведения',
  `year-ending` date NOT NULL COMMENT 'Дата выдачи диплома',
  `educational-level` int(1) NOT NULL DEFAULT '1' COMMENT '1-основное общее, 2-среднее общее, 3-квалифиикационный рабочий',
  `document-serial` text NOT NULL COMMENT 'серия документа',
  `document-number` int(11) NOT NULL COMMENT 'номер документа',
  `special-success` text NOT NULL COMMENT 'особые успехи',
  `foreign-language` text NOT NULL COMMENT 'Изучал иностранные языки',
  `1_prioritet` int(11) NOT NULL DEFAULT '1',
  `2_prioritet` int(11) NOT NULL DEFAULT '1',
  `3_prioritet` int(11) NOT NULL DEFAULT '1',
  `rus_5` float NOT NULL,
  `rus_100` float NOT NULL,
  `profilesleson_name` text NOT NULL,
  `profilesleson_5` float NOT NULL,
  `profilesleson_100` float NOT NULL,
  `dop_bal` float NOT NULL,
  `sr_obr_5` float NOT NULL,
  `sr_obr_100` float NOT NULL,
  `sum_ball` float NOT NULL,
  `lgoti` int(1) NOT NULL DEFAULT '1' COMMENT '0 - не льготник, 1 - льготник',
  `dormitory` int(11) NOT NULL DEFAULT '0' COMMENT 'Нужнается ли в общежитии 0-нет, 1-да',
  `accepted-documents` int(11) DEFAULT NULL COMMENT 'Документы принял',
  `comment` text NOT NULL COMMENT 'Комментарий к делу',
  `photo` int(1) NOT NULL DEFAULT '0' COMMENT 'Наличие фото',
  `medical_certificate` int(1) NOT NULL DEFAULT '0' COMMENT 'Медицинская справка'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `dossier`
--

INSERT INTO `dossier` (`id`, `ac-entrants`, `status`, `enrolled`, `added`, `edited`, `deleted`, `educational_institution`, `form_education`, `if_education`, `name-ed`, `year-ending`, `educational-level`, `document-serial`, `document-number`, `special-success`, `foreign-language`, `1_prioritet`, `2_prioritet`, `3_prioritet`, `rus_5`, `rus_100`, `profilesleson_name`, `profilesleson_5`, `profilesleson_100`, `dop_bal`, `sr_obr_5`, `sr_obr_100`, `sum_ball`, `lgoti`, `dormitory`, `accepted-documents`, `comment`, `photo`, `medical_certificate`) VALUES
(1, 1, 1, NULL, '2019-11-30 21:54:31', '2019-12-12 16:30:06', '2019-12-08 17:22:20', 1, 1, 1, 'МОУ Донецкая гимназия №122 г. Донецка', '2015-06-01', 1, '4533', 102030, 'Работа МАН 1 место', 'английский', 13, 10, 9, 4, 81, 'Математика', 4.32, 87.1, 30, 4.81, 96.4, 294.5, 23, 0, 1, 'Просто хороший человек', 0, 1),
(2, 2, 1, NULL, '2019-11-30 21:54:11', '2019-12-05 21:29:03', NULL, 1, 1, 1, 'МОУ №136 г. Донецка', '2015-06-01', 1, '5678', 101231, '', 'английский', 13, 3, 6, 5, 100, 'Математика', 3.32, 68.1, 0, 4.01, 81.2, 249.3, 1, 0, 2, 'Тестируем пользователей', 1, 1),
(3, 3, 1, NULL, '2019-12-06 16:20:44', '2019-12-12 20:05:52', NULL, 1, 1, 1, 'ПТУ Экономические науки', '2015-06-01', 2, '4573', 94512, '', 'английский', 13, 4, 2, 5, 100, 'Математика', 4.83, 96.8, 0, 4.43, 89.2, 286, 1, 1, 1, '', 0, 1),
(4, 24, 1, NULL, '2019-12-06 16:59:48', '2019-12-09 19:04:36', NULL, 1, 1, 1, 'ДРГУ г. Донецка', '2000-10-01', 1, 'IO5896', 854123, '', 'английский', 13, 9, 10, 3, 62, 'география', 4, 81, 0, 2.6, 54.4, 197.4, 30, 0, 1, '', 1, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `educational_institution`
--

CREATE TABLE `educational_institution` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL COMMENT '0-неактивировано, 1-активировано',
  `category` int(11) NOT NULL,
  `name` text NOT NULL,
  `full_name` text NOT NULL,
  `director` text NOT NULL,
  `director_rp` text NOT NULL COMMENT 'Директор родительный падеж',
  `admissions_secretary` text NOT NULL COMMENT 'Секретарь приемной комисии',
  `type_subscription` int(11) NOT NULL COMMENT 'Тип подписки: 0(No)-не оформлена, 1(Start)-только бумагооборот, 2(Start+)-бумагооборот + геннерация отчетов, 3(PRO)-бумагооборот + геннерация отчетов+API',
  `date_stop` date NOT NULL COMMENT 'Активирован до',
  `key_activation` text NOT NULL COMMENT 'Ключ активации (32 символа генерируем тут http://pochemuby.net/?a=keygen)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `educational_institution`
--

INSERT INTO `educational_institution` (`id`, `status`, `category`, `name`, `full_name`, `director`, `director_rp`, `admissions_secretary`, `type_subscription`, `date_stop`, `key_activation`) VALUES
(1, 1, 1, 'ГПОУ \"Донецкий техникум промышленной автоматики\"', 'Государственное профессиональное образовательное учреждение<br>\"Донецкий техникум промышленной автоматики\"', ' Максецкий А.И.', 'Максецкому Александру Ивановичу', 'Н.И. Горбунь', 3, '2021-01-01', 'pZWzYNmoyk5uj0x3faGKEtgL6MXeSvCq');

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
-- Структура таблицы `lgoti`
--

CREATE TABLE `lgoti` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `name` text NOT NULL,
  `type` int(11) DEFAULT NULL COMMENT 'типо зачисления: 2-первоочередное, 1-в неконкурса'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `lgoti`
--

INSERT INTO `lgoti` (`id`, `status`, `name`, `type`) VALUES
(1, 0, '-', 0),
(2, 1, 'Дети-сироты', 1),
(3, 1, 'Дети, лишенные родительского попечения (до 18-ти лет)', 1),
(4, 1, 'Лица из числа детей-сирот в возрасте от 18-ти до 23-х лет', 1),
(5, 1, 'Лица из числа детей, лишенных родительского попечения в возрасте от 18-ти до 23-х лет\r\n', 1),
(6, 1, 'Дети-инвалиды', 1),
(7, 1, 'Инвалиды I и II групп ', 1),
(8, 1, 'Инвалиды c детства, инвалиды вследствие военной травмы или заболевания, полученных в период прохождения военной службы', 1),
(9, 1, 'Лица, отнесенные к категории 1', 1),
(10, 1, 'Лица, отнесенные к категории 2', 1),
(11, 1, 'Несовершеннолетние дети умерших граждан, отнесенных к категории 1 и к категории 2, смерть которых связана с Чернобыльской катастрофой\r\n', 1),
(12, 1, 'Несовершеннолетние дети умерших граждан из числа участников ликвидации последствий аварии на Чернобыльской АЭС, отнесенных к категории 3, смерть которых связана с Чернобыльской катастрофой ', 1),
(13, 1, 'Несовершеннолетние дети граждан, отнесенных к категории 1\r\n', 1),
(14, 1, 'Дети-инвалиды, инвалидность которых связана с Чернобыльской катастрофой', 1),
(15, 1, 'Лица до 21 года на протяжении трех лет после получения общего среднего образования, родители или один из родителей которых (шахтеры) погибли (погиб) в результате несчастного случая на производстве ', 1),
(16, 1, 'Военнослужащие (в том числе комиссованные)\r\n', 1),
(17, 1, 'Члены семьи военнослужащего', 1),
(18, 1, 'Дети военнослужащих, погибших при исполнении ими обязанностей военной службы или умерших вследствие увечья (ранения, травмы, контузии), либо заболеваний, полученных ими при исполнении обязанностей военной службы', 1),
(19, 1, 'Дети погибших (умерших) при прохождении службы лиц рядового и начальствующего\r\nсостава', 1),
(20, 1, 'Дети получивших увечье (ранения, травмы, контузии) при прохождении службы лиц рядового и начальствующего состава \r\n', 1),
(21, 1, 'Дети погибших (умерших) во время выполнения служебных (трудовых) обязанностей при ликвидации последствий аварий и чрезвычайных ситуаций государственных гражданских служащих и работников Государственной оперативно-спасательной службы', 1),
(22, 1, 'Шахтеры, которые имеют непрерывный стаж подземной работы не менее 3-х лет', 2),
(23, 1, 'Лица до 21 года на протяжении 3-х лет после получения общего среднего образования, родители или один из родителей которых (шахтеры) имеют стаж подземной работы не менее 15-ти лет\r\n', 2),
(24, 1, 'Лица до 21 года на протяжении 3-х лет после получения общего среднего образования, родители или один из родителей которых (шахтеры) стали (стал) инвалидами I или II группы вследствие производственных травм или профессиональных заболеваний', 2),
(25, 1, 'Выпускники образовательных организаций, награжденные золотой и серебряной медалью за особые достижения в учении, поступающие на основании документа государственного образца о среднем общем образовании', 2),
(26, 1, 'Участники боевых действий по защите Донецкой Народной Республики и боевых действий на территории других государств, перечень которых определен Приложением III к Закону Донецкой Народной Республики «О социальной защите ветеранов войны»', 1),
(27, 1, 'Дети участников боевых действий по защите\r\nДонецкой Народной Республики и боевых действий на территории других государств, перечень которых определен Приложением III к Закону Донецкой Народной Республики «О социальной защите ветеранов войны»', 1),
(28, 1, 'Инвалиды войны', 1),
(29, 1, 'Дети инвалидов войны', 1),
(30, 1, 'Участники войны', 1);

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
(1, 'Суперпользователь', 1),
(2, 'Секретарь приемной комисии', 1),
(3, 'Работник приемной комисии', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `user-notification`
--

CREATE TABLE `user-notification` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '1' COMMENT '0 - скрыт 1 - виден',
  `user` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `user-notification`
--

INSERT INTO `user-notification` (`id`, `status`, `user`, `date`, `text`) VALUES
(1, 1, 3, '2019-12-02 20:31:00', 'Перед началом рабочего дня, следует очистить кешь, для этого нажмите Shift+F5.'),
(3, 0, 1, '2019-12-03 08:00:00', 'Тестируем уведомления.\r\n'),
(4, 1, 1, '2019-12-02 20:31:00', 'Перед началом рабочего дня, следует очистить кешь, для этого нажмите Shift+F5.'),
(5, 1, 2, '2019-12-02 20:31:00', 'Перед началом рабочего дня, следует очистить кешь, для этого нажмите Shift+F5.');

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
  `dormitory` text NOT NULL,
  `surname` text NOT NULL,
  `lang` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `status`, `category`, `educational_institution`, `login`, `password`, `token`, `name`, `dormitory`, `surname`, `lang`) VALUES
(1, 1, 1, 1, 'admin', '150376ls', '-5781585921172668571148256157', 'Александр', 'Дмитриевич', 'Линник', 'ru'),
(2, 1, 3, 1, 'macsetskaya', '12210102', '654654464411611644', 'Светлана', 'Станиславовна', 'Максецкая', ''),
(3, 1, 1, 1, 'sergienko', 'sergienko', '1029256397-522798231480821317', 'Михаил', 'Викторович', 'Сергиенко', 'ru');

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
  ADD KEY `enrolled` (`enrolled`),
  ADD KEY `accepted-documents` (`accepted-documents`),
  ADD KEY `lgoti` (`lgoti`);

--
-- Индексы таблицы `educational_institution`
--
ALTER TABLE `educational_institution`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category` (`category`);

--
-- Индексы таблицы `institution category`
--
ALTER TABLE `institution category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `lgoti`
--
ALTER TABLE `lgoti`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user-category`
--
ALTER TABLE `user-category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user-notification`
--
ALTER TABLE `user-notification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user` (`user`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `ac-specialties`
--
ALTER TABLE `ac-specialties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `dossier`
--
ALTER TABLE `dossier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `educational_institution`
--
ALTER TABLE `educational_institution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `institution category`
--
ALTER TABLE `institution category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `lgoti`
--
ALTER TABLE `lgoti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT для таблицы `user-category`
--
ALTER TABLE `user-category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `user-notification`
--
ALTER TABLE `user-notification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `ac-specialties`
--
ALTER TABLE `ac-specialties`
  ADD CONSTRAINT `ac-specialties_ibfk_1` FOREIGN KEY (`educational institution`) REFERENCES `educational_institution` (`id`);

--
-- Ограничения внешнего ключа таблицы `dossier`
--
ALTER TABLE `dossier`
  ADD CONSTRAINT `dossier_ibfk_1` FOREIGN KEY (`ac-entrants`) REFERENCES `ac-entrants` (`id`),
  ADD CONSTRAINT `dossier_ibfk_2` FOREIGN KEY (`educational_institution`) REFERENCES `educational_institution` (`id`),
  ADD CONSTRAINT `dossier_ibfk_3` FOREIGN KEY (`1_prioritet`) REFERENCES `ac-specialties` (`id`),
  ADD CONSTRAINT `dossier_ibfk_4` FOREIGN KEY (`2_prioritet`) REFERENCES `ac-specialties` (`id`),
  ADD CONSTRAINT `dossier_ibfk_5` FOREIGN KEY (`3_prioritet`) REFERENCES `ac-specialties` (`id`),
  ADD CONSTRAINT `dossier_ibfk_6` FOREIGN KEY (`enrolled`) REFERENCES `ac-specialties` (`id`),
  ADD CONSTRAINT `dossier_ibfk_7` FOREIGN KEY (`accepted-documents`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `dossier_ibfk_8` FOREIGN KEY (`lgoti`) REFERENCES `lgoti` (`id`);

--
-- Ограничения внешнего ключа таблицы `educational_institution`
--
ALTER TABLE `educational_institution`
  ADD CONSTRAINT `educational_institution_ibfk_1` FOREIGN KEY (`category`) REFERENCES `institution category` (`id`);

--
-- Ограничения внешнего ключа таблицы `user-notification`
--
ALTER TABLE `user-notification`
  ADD CONSTRAINT `user-notification_ibfk_1` FOREIGN KEY (`user`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`category`) REFERENCES `user-category` (`id`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`educational_institution`) REFERENCES `educational_institution` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
