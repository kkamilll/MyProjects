-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Czas generowania: 20 Paź 2020, 08:50
-- Wersja serwera: 10.1.21-MariaDB
-- Wersja PHP: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Baza danych: `test`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `test`
--

CREATE TABLE `test` (
  `id` int(11) NOT NULL,
  `imie` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(100) NOT NULL DEFAULT '',
  `wiek` int(11) NOT NULL,
  `haslo` varchar(255) NOT NULL,
  `nazwisko` text NOT NULL,
  `telefon` varchar(15) NOT NULL,
  `miejscowosc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Zrzut danych tabeli `test`
--

INSERT INTO `test` (`id`, `imie`, `email`, `wiek`, `haslo`, `nazwisko`, `telefon`, `miejscowosc`) VALUES
(1, 'xzc', 'xzc', 0, '', '', '', ''),
(2, 'asd', 'das', 21, '', '', '', ''),
(3, 'qsde', 'asda', 21, 'dass', '', '', ''),
(4, 'w', 'qewqwe', 12, 'asd', '', '', ''),
(5, 'ads', 'ads', 12, 'das', 'daas', '', ''),
(6, 'asd', 'asd', 231, 'asd', 'das', '', ''),
(7, 'aszd', 'asdas', 13, 'asd', 'asd', '2342342', ''),
(8, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(9, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(10, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(11, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(12, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(13, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(14, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(15, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(16, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(17, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(18, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(19, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(20, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(21, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(22, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(23, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(24, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(25, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas'),
(26, 'asd', 'asddas', 12, 'asdas', 'asdas', '23421', 'asdas');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indexes for table `test`
--
ALTER TABLE `test`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT dla tabeli `test`
--
ALTER TABLE `test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
