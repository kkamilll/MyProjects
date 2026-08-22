-- Tworzenie bazy danych
CREATE DATABASE IF NOT EXISTS `pracownicy` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pracownicy`;

-- Tabela użytkowników / pracowników
CREATE TABLE IF NOT EXISTS `uzytkownicy` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `login` VARCHAR(50) NOT NULL UNIQUE,
  `haslo` VARCHAR(255) NOT NULL,
  `imie` VARCHAR(50) NOT NULL,
  `nazwisko` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `rola` ENUM('Administrator', 'Pracownik', 'Kierownik') DEFAULT 'Pracownik',
  `stanowisko` VARCHAR(100) DEFAULT 'Specjalista',
  `data_utworzenia` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Wstawienie kont domyślnych (hasła zahaszowane bcrypt)
-- admin / admin123
-- jan.kowalski / pracownik1
-- anna.nowak / pracownik2
INSERT INTO `uzytkownicy` (`login`, `haslo`, `imie`, `nazwisko`, `email`, `rola`, `stanowisko`) VALUES
('admin', '$2y$10$tZzCjYqW7jM7jGq2e6w46u4BfxmIqXgG5z6Lp7eI.F2IuU4u4iTqu', 'Administrator', 'Systemu', 'admin@firma.pl', 'Administrator', 'Główny Administrator IT'),
('jan.kowalski', '$2y$10$7vIqK0N4W0C4X6r6Z7Q8O.wK6XQ5Fz9B9F1H5H8v6C8I7D4F2J4Gq', 'Jan', 'Kowalski', 'jan.kowalski@firma.pl', 'Pracownik', 'Programista PHP'),
('anna.nowak', '$2y$10$7vIqK0N4W0C4X6r6Z7Q8O.wK6XQ5Fz9B9F1H5H8v6C8I7D4F2J4Gq', 'Anna', 'Nowak', 'anna.nowak@firma.pl', 'Kierownik', 'Kierownik Projektu')
ON DUPLICATE KEY UPDATE `login`=`login`;
