# 🐘 Aplikacje PHP i Backend

> **Kolekcja projektów PHP, skryptów edukacyjnych oraz pełnych aplikacji webowych z bazą danych MySQL, uwierzytelnianiem użytkowników i konteneryzacją Docker.**

---

## 🚀 Przegląd Modułu

Katalog **PHP** zawiera zestaw projektów obejmujący pełne spektrum pracy z PHP — od podstaw algorytmiki, tablic i programowania obiektowego (OOP) po aplikacje bazodanowe z sesjami, hashowaniem haseł i gotowym środowiskiem Docker.

Przeglądaj projekty w dedykowanym eksploratorze: **`PHP/index.html`**.

---

## 📂 Projekty

| Projekt | Opis | Technologie | Jak uruchomić |
|---|---|---|---|
| 📦 **[PHP_overview](./PHP_overview)** | 30+ skryptów edukacyjnych i aplikacji (sklep z częściami, kalkulator remontu, quiz matematyczny, gry, pętle, OOP, JSON) | PHP 8.x, Vanilla JS, CSS | `run.bat` lub `php -S localhost:8000` |
| 📊 **[licznik_stron](./licznik_stron)** | Licznik unikalnych odwiedzin po IP oraz portal rejestracji użytkowników z dynamiczną tabelą rekordów | PHP `mysqli` (Prepared Statements), MySQL, Docker | `run.bat` lub `docker compose up -d --build` |
| 🔐 **[logowanie](./logowanie)** | System logowania i rejestracji pracowników z hashowaniem bcrypt i ochroną sesji | PHP Sesje, MySQL (`pracownicy.sql`), Docker, CSS | `run.bat` lub `docker compose up -d --build` |
| 📝 **[notes_app](./notes_app)** | Pełna aplikacja CRUD do prywatnych notatek z logowaniem, zmianą hasła i Dockerem | PHP 8, MySQL 8, CRUD, Docker Compose | `run.bat` lub `docker compose up -d --build` |

---

## 🌟 Szczegółowy Opis Projektów

### 1. 🚀 [Przegląd PHP](./PHP_overview/README.md) (`/PHP_overview`)
Zestaw edukacyjny podzielony na 4 działy:
- **Aplikacje biznesowe i formularze:** `car_parts.php` (koszyk, rabaty, VAT), `construction_calc.php` (kosztorys remontu), `students_app.php` (wyszukiwarka uczniów z JSON), `registration_form.php` (rejestracja pojazdu).
- **Gry i quizy:** `guess_game.php`, `math_quiz.php`, `quadratic.php`, `binary_converter.php`.
- **Algorytmy i pętle:** `pyramid.php`, `squares.php`, `rectangle.php`, `loops.php`.
- **Zaawansowane PHP i OOP:** `oop_tutorial.php`, `custom_functions.php`, `advanced_functions.php`, `arrays_tutorial.php`, `json_parsing.php`.

### 2. 📈 [Licznik Odwiedzin i Rejestracja](./licznik_stron/README.md) (`/licznik_stron`)
- **Licznik unikalnych IP:** Zlicza unikalne adresy IP bez duplikatów.
- **Rejestracja użytkowników:** Walidowany formularz z bezpiecznym hashowaniem haseł (`password_hash`) i podglądem zapisanych rekordów.
- **Ochrona SQL:** Zapytania parametryzowane (`mysqli_stmt`).
- **Konteneryzacja:** Gotowe `Dockerfile` i `docker-compose.yml` z automatyczną inicjalizacją bazy.

### 3. 🔑 [System Logowania Pracowników](./logowanie/README.md) (`/logowanie`)
- **Zarządzanie sesją:** Kontrola dostępu oparta na `$_SESSION` z regeneracją ID sesji.
- **Kryptografia:** Bezpieczne hashowanie haseł algorytmem bcrypt (`PASSWORD_DEFAULT`).
- **Baza danych i Docker:** Schemat `pracownicy.sql`, automatyczne konta testowe i gotowy `docker-compose.yml`.

### 4. 🗒️ [Aplikacja Notatek](./notes_app/README.md) (`/notes_app`)
- **Pełny CRUD:** Dodawanie, przeglądanie, edycja i usuwanie notatek przypisanych do zalogowanego użytkownika.
- **Bezpieczeństwo:** Ochrona autoryzacji, weryfikacja właściciela notatki, usuwanie metodą `POST`, zmiana hasła.
- **Docker:** Wielokontenerowy stos Apache + PHP 8.2 + MySQL 8 z `healthcheck`.

---

## 🛠️ Jak uruchomić projekty PHP

### Metoda 1: Docker Compose (zalecana dla aplikacji z bazą danych)
Dla projektów `licznik_stron` (port 8080), `logowanie` (port 8081) i `notes_app` (port 8000):
```bash
docker compose up -d --build
```

### Metoda 2: Uruchomienie 1 kliknięciem (Windows)
W każdym folderze znajduje się plik `run.bat` — kliknij go dwukrotnie, aby uruchomić lokalny serwer PHP (wymaga PHP lub XAMPP).

### Metoda 3: Wbudowany serwer PHP CLI
```powershell
cd "PHP/PHP_overview"
php -S localhost:8000
# Otwórz w przeglądarce: http://localhost:8000
```

### Metoda 4: XAMPP / Laragon / WampServer
1. Skopiuj folder projektu do katalogu serwera (np. `C:\xampp\htdocs\`).
2. Uruchom **Apache** i **MySQL** w panelu XAMPP.
3. Zaimportuj plik `.sql` w **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Otwórz `http://localhost/<nazwa_folderu>/`.

---

## 📜 Skrypty NPM

| Komenda | Opis |
|---|---|
| `npm run scan:php` | Skanuje katalog `PHP/` i regeneruje `tree_data.json` oraz eksplorator |
| `npm run scan` | Ponownie indeksuje wszystkie 3 moduły (HTML, JavaScript, PHP) |

---

## 📄 Licencja

Udostępniane na licencji [ISC](../package.json). Autor: [Kamil](https://github.com/kkamilll).
