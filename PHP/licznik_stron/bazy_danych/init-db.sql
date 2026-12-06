-- Tworzenie bazy danych dla licznika odwiedzin
CREATE DATABASE IF NOT EXISTS `licznik` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `licznik`;

CREATE TABLE IF NOT EXISTS `polaczenia` (
  `id_polaczenia` int(11) NOT NULL AUTO_INCREMENT,
  `IP` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_polaczenia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tworzenie bazy danych dla systemu rejestracji
CREATE DATABASE IF NOT EXISTS `test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `test`;

CREATE TABLE IF NOT EXISTS `test` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `imie` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(100) NOT NULL DEFAULT '',
  `wiek` int(11) NOT NULL,
  `haslo` varchar(255) NOT NULL,
  `nazwisko` text NOT NULL,
  `telefon` varchar(15) NOT NULL,
  `miejscowosc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
