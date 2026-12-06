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

-- Domyślne konta testowe (admin/admin123, jan.kowalski/pracownik1, anna.nowak/pracownik2)
-- są automatycznie tworzone z poprawnymi hashami bcrypt przez db_connection.php przy pierwszym uruchomieniu.
