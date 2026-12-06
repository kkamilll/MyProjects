# Licznik Odwiedzin i Rejestracja Użytkowników (PHP + MySQL)

Aplikacja PHP złożona z dwóch modułów: licznika unikalnych odwiedzin na podstawie adresu IP (`index.php`) oraz formularza rejestracji użytkowników z podglądem zapisanych rekordów (`rejestracja.php`). Wykorzystuje zapytania parametryzowane `mysqli`, hashowanie haseł (`password_hash`) oraz ochronę CSRF.

## Jak uruchomić

### Krok 1: Baza danych
1. Uruchom **MySQL** w XAMPP (lub Laragon).
2. Otwórz **phpMyAdmin** (`http://localhost/phpmyadmin`) i zaimportuj plik `bazy_danych/init-db.sql` — automatycznie utworzy bazy `licznik` oraz `test` wraz z tabelami.

### Krok 2: Uruchomienie aplikacji
- **Windows (1 kliknięcie):** kliknij dwukrotnie `run.bat` w tym folderze.
- **PHP CLI:** wykonaj `php -S localhost:8000` i otwórz `http://localhost:8000`.
- **XAMPP (`htdocs`):** skopiuj folder do `C:\xampp\htdocs\licznik_stron`, uruchom Apache i otwórz `http://localhost/licznik_stron/`.
