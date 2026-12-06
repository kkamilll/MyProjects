# Aplikacja Notatek (PHP + MySQL CRUD)

Aplikacja webowa do zarządzania prywatnymi notatkami napisana w **PHP 8** i **MySQL**, z uwierzytelnianiem użytkowników, ochroną CSRF i weryfikacją uprawnień.

## Główne funkcje

- **Konta użytkowników:** rejestracja (`register.php`), logowanie (`login.php`), zmiana hasła (`change_password.php`), wylogowanie (`logout.php`).
- **Pełny CRUD:** dodawanie (`add_note.php`), przeglądanie (`home.php`, `view_note.php`), edycja (`edit_note.php`) i usuwanie metodą `POST` (`delete_note.php`) wyłącznie własnych notatek.

## Jak uruchomić

### Krok 1: Baza danych
1. Uruchom **MySQL** w XAMPP (lub Laragon).
2. Otwórz **phpMyAdmin** (`http://localhost/phpmyadmin`), utwórz bazę danych `notes_db` i zaimportuj plik `init.sql`.

### Krok 2: Uruchomienie aplikacji
- **Windows (1 kliknięcie):** kliknij dwukrotnie `run.bat` w tym folderze.
- **PHP CLI:** wykonaj `php -S localhost:8000` i otwórz `http://localhost:8000/login.php`.
- **XAMPP (`htdocs`):** skopiuj folder do `C:\xampp\htdocs\notes_app`, uruchom Apache i otwórz `http://localhost/notes_app/login.php`.
