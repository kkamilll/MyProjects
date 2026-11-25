# System Logowania Pracowników (PHP + MySQL)

Nowoczesny system logowania i rejestracji pracowników napisany w czystym PHP, z bazą danych MySQL oraz ciemnym interfejsem Glassmorphism (HTML/CSS).

---

## 🛠️ Wymagania
- **Docker** (najprostsza opcja — wszystko działa od razu)
- lub lokalny serwer z obsługą PHP 7+/8+ i **MySQL / MariaDB** (np. **XAMPP**, **Laragon**, **WampServer**)

---

## 🚀 Instrukcja uruchomienia

### Opcja A: Docker Compose (zalecana — automatyczna konfiguracja)
```bash
docker compose up -d --build
```
Otwórz w przeglądarce: [http://localhost:8081/login.php](http://localhost:8081/login.php) *(baza danych i konta testowe tworzą się automatycznie).*

### Opcja B: Uruchomienie 1 kliknięciem (Windows)
Uruchom MySQL (np. w XAMPP) i kliknij dwukrotnie **`run.bat`** w tym katalogu.

### Opcja C: Wbudowany serwer PHP CLI
```powershell
php -S localhost:8000
```
Otwórz w przeglądarce: [http://localhost:8000/index.php](http://localhost:8000/index.php)

### Opcja D: Przez XAMPP (`htdocs`)
1. Skopiuj folder do `C:\xampp\htdocs\logowanie`.
2. Uruchom **Apache** i **MySQL** w XAMPP.
3. Otwórz: [http://localhost/logowanie/](http://localhost/logowanie/)

*(Opcjonalnie możesz ręcznie zaimportować `pracownicy.sql` w phpMyAdmin, ale `db_connection.php` tworzy bazę, tabelę i konta automatycznie przy pierwszym połączeniu).*

---

## 👥 Domyślne konta testowe

Przy pierwszym uruchomieniu aplikacja automatycznie tworzy 3 konta testowe z poprawnymi hashami bcrypt:

| Rola | Login | Hasło | E-mail |
|---|---|---|---|
| 👑 Administrator | `admin` | `admin123` | admin@firma.pl |
| 💼 Pracownik | `jan.kowalski` | `pracownik1` | jan.kowalski@firma.pl |
| 📋 Kierownik | `anna.nowak` | `pracownik2` | anna.nowak@firma.pl |

*Możesz też założyć nowe konto przez formularz rejestracji (`rejestracja.php`).*

---

## 🔒 Bezpieczeństwo i funkcje
- **Kryptografia:** Hasła są hashowane algorytmem bcrypt (`password_hash` / `password_verify`).
- **Ochrona sesji:** Kontrola dostępu przez `$_SESSION` oraz regeneracja ID sesji po zalogowaniu (`session_regenerate_id`).
- **Interfejs:** Ciemny motyw Glassmorphism z obsługą polskich znaków UTF-8.
