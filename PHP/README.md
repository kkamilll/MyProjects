# Aplikacje PHP i Backend

Kolekcja projektów PHP, skryptów edukacyjnych oraz aplikacji webowych z bazą danych MySQL, uwierzytelnianiem użytkowników i ochroną sesji.

Przeglądaj strukturę plików i dokumentację w dedykowanym eksploratorze: `PHP/index.html`.

## Projekty

| Projekt | Opis | Baza danych | Jak uruchomić |
|---|---|---|---|
| **[PHP_overview](./PHP_overview)** | 30+ skryptów edukacyjnych i aplikacji (sklep, kalkulator remontu, quiz, gry, pętle, OOP, JSON) | Nie wymaga | `run.bat` lub `php -S localhost:8000` |
| **[licznik_stron](./licznik_stron)** | Licznik unikalnych odwiedzin po IP oraz formularz rejestracji z listą rekordów | `bazy_danych/init-db.sql` | XAMPP MySQL + `run.bat` lub `htdocs` |
| **[logowanie](./logowanie)** | System logowania i rejestracji pracowników (bcrypt, sesje, CSRF) | `pracownicy.sql` *(lub auto-inicjalizacja)* | XAMPP MySQL + `run.bat` lub `htdocs` |
| **[notes_app](./notes_app)** | Pełna aplikacja CRUD do prywatnych notatek z logowaniem, zmianą hasła i ochroną CSRF | `init.sql` (baza `notes_db`) | XAMPP MySQL + `run.bat` lub `htdocs` |

## Jak uruchomić projekty PHP

### Metoda 1: Uruchomienie 1 kliknięciem (Windows — zalecana)
1. W przypadku projektów bazodanowych uruchom **MySQL** w XAMPP i zaimportuj plik `.sql` w phpMyAdmin.
2. Kliknij dwukrotnie **`run.bat`** w folderze wybranego projektu.

### Metoda 2: Wbudowany serwer PHP CLI
```powershell
cd "PHP/PHP_overview"
php -S localhost:8000
```
Następnie otwórz w przeglądarce `http://localhost:8000`.

### Metoda 3: XAMPP (`htdocs`)
1. Skopiuj folder projektu do `C:\xampp\htdocs\`.
2. Uruchom **Apache** i **MySQL** w panelu XAMPP.
3. Zaimportuj odpowiedni plik `.sql` w **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Otwórz `http://localhost/<nazwa_folderu>/`.
