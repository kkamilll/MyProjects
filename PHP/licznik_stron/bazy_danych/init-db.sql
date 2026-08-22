-- Tworzenie bazy danych dla licznika odwiedzin
CREATE DATABASE IF NOT EXISTS `licznik` CHARACTER SET utf8 COLLATE utf8_polish_ci;
USE `licznik`;

CREATE TABLE IF NOT EXISTS `polaczenia` (
  `id_polaczenia` int(11) NOT NULL AUTO_INCREMENT,
  `IP` text COLLATE utf8_polish_ci NOT NULL,
  PRIMARY KEY (`id_polaczenia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

-- Tworzenie bazy danych dla systemu rejestracji
CREATE DATABASE IF NOT EXISTS `test` CHARACTER SET utf8 COLLATE utf8_polish_ci;
USE `test`;

CREATE TABLE IF NOT EXISTS `test` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `imie` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(100) NOT NULL DEFAULT '',
  `wiek` int(11) NOT NULL,
  `haslo` text NOT NULL,
  `nazwisko` text NOT NULL,
  `telefon` varchar(9) NOT NULL,
  `miejscowosc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;
