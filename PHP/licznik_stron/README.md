# Licznik Odwiedzin i Rejestracja Użytkowników (PHP i MySQL)

Nowoczesna aplikacja webowa w PHP składająca się z dwóch modułów: licznika unikalnych odwiedzin (na podstawie adresu IP) oraz formularza rejestracji użytkowników zapisującego dane w bazie MySQL. Całość wykorzystuje bezpieczne zapytania `mysqli` (Prepared Statements) oraz hashowanie haseł (`password_hash`).

---

## 🚀 Główne Moduły

1. **Panel Licznika Odwiedzin (`index.php`)**:
   - Odczytuje adres IP odwiedzającego i sprawdza jego unikalność w bazie.
   - Wyświetla łączną liczbę unikalnych odwiedzin.
   - Pokazuje na żywo status połączenia z bazą danych.

2. **Portal Rejestracji (`rejestracja.php`)**:
   - Walidowany formularz rejestracji (imię, nazwisko, e-mail, wiek, hasło, telefon, miejscowość).
   - Dynamiczna tabela wyświetlająca zapisane rekordy od najnowszych.
   - Banery z komunikatami o sukcesie lub błędach walidacji.

---

## 🛠️ Wymagania

* Serwer z obsługą PHP 7.x / 8.x
* Baza danych **MySQL** lub **MariaDB** (np. przez **Docker**, **XAMPP** lub **Laragon**)

---

## 🚀 Jak uruchomić

### Metoda 1: Docker Compose (zalecana — w pełni automatyczna)
```bash
docker compose up -d --build
```
Otwórz w przeglądarce: [http://localhost:8080](http://localhost:8080) *(bazy danych i tabele tworzą się automatycznie z pliku `bazy_danych/init-db.sql`)*.

### Metoda 2: Uruchomienie 1 kliknięciem (Windows + XAMPP)
1. Uruchom MySQL w XAMPP.
2. Zaimportuj bazy danych (patrz niżej).
3. Kliknij dwukrotnie **`run.bat`** w tym katalogu.

### Metoda 3: Ręczna konfiguracja w XAMPP
1. Otwórz phpMyAdmin pod adresem [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
2. Utwórz bazę **`licznik`** i zaimportuj [bazy_danych/licznik.sql](bazy_danych/licznik.sql).
3. Utwórz bazę **`test`** i zaimportuj [bazy_danych/test.sql](bazy_danych/test.sql).
4. Uruchom przez `php -S localhost:8000` lub skopiuj folder do `C:\xampp\htdocs\licznik_stron`.

---

## 📂 Struktura Plików

* 📄 `index.php` — Strona główna z licznikiem odwiedzin.
* 📄 `licznik.php` — Logika zliczania unikalnych adresów IP.
* 📄 `rejestracja.php` — Formularz rejestracji i tabela użytkowników.
* 📄 `style.css` — Ciemny motyw w stylu Glassmorphism.
* 📁 `bazy_danych/` — Schematy SQL (`init-db.sql`, `licznik.sql`, `test.sql`).
* 🐳 `Dockerfile` i `docker-compose.yml` — Konfiguracja Dockera.
* ⚡ `run.bat` — Szybkie uruchomienie pod Windows.

---

## 🔒 Bezpieczeństwo

1. **Ochrona przed SQL Injection:** Wszystkie zapytania używają **Prepared Statements** (`mysqli_stmt`).
2. **Bezpieczne hasła:** Hasła są hashowane przez `password_hash()`.
3. **Obsługa błędów:** Czytelne komunikaty w razie braku połączenia z bazą.
