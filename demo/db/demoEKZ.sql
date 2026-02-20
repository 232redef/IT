-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3307
-- Время создания: Сен 26 2025 г., 11:43
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `demoEKZ`
--

-- --------------------------------------------------------

--
-- Структура таблицы `create`
--

CREATE TABLE `create` (
  `ID` int NOT NULL,
  `NumberCreate` int NOT NULL,
  `IDproduct` int NOT NULL,
  `IDmaterial` int NOT NULL,
  `quantity` int NOT NULL,
  `finalPrice` int NOT NULL,
  `IDorder` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `customers`
--

CREATE TABLE `customers` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `inn` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `addres` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `salesman` tinyint(1) NOT NULL,
  `buyer` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `customers`
--

INSERT INTO `customers` (`id`, `name`, `inn`, `addres`, `phone`, `salesman`, `buyer`) VALUES
(1, 'Клиент-1', '12312312', 'адрес-1', '8 800 555 35 35', 1, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `hh`
--

CREATE TABLE `hh` (
  `ID` int NOT NULL,
  `name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `hh`
--

INSERT INTO `hh` (`ID`, `name`) VALUES
(1, 'спецификация-1'),
(2, 'спецификация-2');

-- --------------------------------------------------------

--
-- Структура таблицы `Material`
--

CREATE TABLE `Material` (
  `ID` int NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Price` int NOT NULL,
  `IDunitMeasurement` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `ID` int NOT NULL,
  `NumberOrders` int NOT NULL,
  `IDcustomers` int NOT NULL,
  `IDproduct` int NOT NULL,
  `quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `Product`
--

CREATE TABLE `Product` (
  `ID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `IDspecification` int NOT NULL,
  `IDunitMeasurement` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `Product`
--

INSERT INTO `Product` (`ID`, `Name`, `IDspecification`, `IDunitMeasurement`) VALUES
(1, 'продукт-1', 1, 1),
(2, 'продукт-2', 2, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `UnitMeasurement`
--

CREATE TABLE `UnitMeasurement` (
  `ID` int NOT NULL,
  `Name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `UnitMeasurement`
--

INSERT INTO `UnitMeasurement` (`ID`, `Name`) VALUES
(1, 'ед.измерения-1'),
(2, 'ед.измерения-2');

-- --------------------------------------------------------

--
-- Структура таблицы `Users`
--

CREATE TABLE `Users` (
  `ID` int NOT NULL,
  `Login` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `admin` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `Users`
--

INSERT INTO `Users` (`ID`, `Login`, `Password`, `admin`) VALUES
(1, 'admin', '123', 1),
(2, 'user', '123', 0);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `create`
--
ALTER TABLE `create`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `IDmaterial` (`IDmaterial`),
  ADD UNIQUE KEY `IDorder` (`IDorder`),
  ADD UNIQUE KEY `IDproduct` (`IDproduct`);

--
-- Индексы таблицы `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `hh`
--
ALTER TABLE `hh`
  ADD PRIMARY KEY (`ID`);

--
-- Индексы таблицы `Material`
--
ALTER TABLE `Material`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `IDunitMeasurement` (`IDunitMeasurement`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDcustomers` (`IDcustomers`) USING BTREE,
  ADD KEY `IDproduct` (`IDproduct`) USING BTREE;

--
-- Индексы таблицы `Product`
--
ALTER TABLE `Product`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `IDspecification` (`IDspecification`),
  ADD UNIQUE KEY `IDunitMeasurement` (`IDunitMeasurement`);

--
-- Индексы таблицы `UnitMeasurement`
--
ALTER TABLE `UnitMeasurement`
  ADD PRIMARY KEY (`ID`);

--
-- Индексы таблицы `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `create`
--
ALTER TABLE `create`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `hh`
--
ALTER TABLE `hh`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `Material`
--
ALTER TABLE `Material`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `Product`
--
ALTER TABLE `Product`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `UnitMeasurement`
--
ALTER TABLE `UnitMeasurement`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `Users`
--
ALTER TABLE `Users`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `create`
--
ALTER TABLE `create`
  ADD CONSTRAINT `create_ibfk_1` FOREIGN KEY (`IDproduct`) REFERENCES `Product` (`ID`),
  ADD CONSTRAINT `create_ibfk_2` FOREIGN KEY (`IDmaterial`) REFERENCES `Material` (`ID`),
  ADD CONSTRAINT `create_ibfk_3` FOREIGN KEY (`IDorder`) REFERENCES `orders` (`ID`);

--
-- Ограничения внешнего ключа таблицы `Material`
--
ALTER TABLE `Material`
  ADD CONSTRAINT `material_ibfk_1` FOREIGN KEY (`IDunitMeasurement`) REFERENCES `UnitMeasurement` (`ID`);

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`IDcustomers`) REFERENCES `customers` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`IDproduct`) REFERENCES `Product` (`ID`) ON DELETE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `Product`
--
ALTER TABLE `Product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`IDspecification`) REFERENCES `hh` (`ID`),
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`IDunitMeasurement`) REFERENCES `UnitMeasurement` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
