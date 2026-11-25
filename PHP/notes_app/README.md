# 📝 Aplikacja Notatek (PHP + MySQL CRUD)

Pełna aplikacja webowa do zarządzania prywatnymi notatkami, napisana w **PHP 8** z bazą danych **MySQL** i konfiguracją **Docker Compose**.

---

## 🌟 Główne Funkcje

- **Uwierzytelnianie użytkowników:** Bezpieczna rejestracja (`register.php`), logowanie (`login.php`) i wylogowanie (`logout.php`).
- **Pełne operacje CRUD:**
  - ➕ **Dodawanie:** Tworzenie nowych notatek z tytułem i treścią (`add_note.php`).
  - 👁️ **Przeglądanie:** Lista notatek użytkownika (`home.php`) i pełny widok pojedynczej notatki (`view_note.php`).
  - ✏️ **Edycja:** Modyfikacja własnych notatek (`edit_note.php`).
  - 🗑️ **Usuwanie:** Bezpieczne usuwanie notatek metodą `POST` (`delete_note.php`).
- **Zarządzanie kontem:** Zmiana hasła zalogowanego użytkownika (`change_password.php`).
- **Gotowy Docker:** Wielokontenerowa konfiguracja z automatycznym utworzeniem bazy danych i `healthcheck`.

---

## 🚀 Jak uruchomić

### Metoda 1: Docker Compose (zalecana — automatyczna konfiguracja)
```bash
docker compose up -d --build
```
Otwórz w przeglądarce: **[http://localhost:8000/login.php](http://localhost:8000/login.php)**

---

### Metoda 2: Uruchomienie 1 kliknięciem (Windows)
Kliknij dwukrotnie **`run.bat`** w tym katalogu (wymaga uruchomionego MySQL, np. w XAMPP).

---

### Metoda 3: Wbudowany serwer PHP CLI
1. Uruchom MySQL w XAMPP.
2. W phpMyAdmin utwórz bazę `notes_db` i zaimportuj `init.sql`.
3. Uruchom w terminalu:
```powershell
php -S localhost:8000
```
4. Otwórz: **[http://localhost:8000/login.php](http://localhost:8000/login.php)**

---

### Metoda 4: Tradycyjnie przez XAMPP (`htdocs`)
1. Uruchom **Apache** i **MySQL** w XAMPP.
2. Utwórz bazę `notes_db` i zaimportuj `init.sql` w phpMyAdmin.
3. Skopiuj `notes_app` do `C:\xampp\htdocs\notes_app`.
4. Otwórz: **[http://localhost/notes_app/login.php](http://localhost/notes_app/login.php)**

---

## 📂 Przegląd Plików

- 📄 `login.php` — Logowanie użytkownika
- 📄 `register.php` — Rejestracja nowego konta
- 📄 `home.php` — Główny panel z listą notatek
- 📄 `add_note.php` — Formularz dodawania notatki
- 📄 `edit_note.php` — Formularz edycji notatki
- 📄 `view_note.php` — Podgląd notatki
- 📄 `delete_note.php` — Obsługa usuwania notatki (`POST`)
- 📄 `change_password.php` — Zmiana hasła
- 📄 `config/db_connection.php` — Połączenie z bazą danych MySQLi
- 💾 `init.sql` — Schemat tabel bazy danych
- 🐳 `Dockerfile` i `docker-compose.yml` — Konfiguracja Dockera
