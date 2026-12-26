# System Logowania Pracowników (PHP + MySQL)

System logowania i rejestracji pracowników napisany w czystym PHP z bazą danych MySQL, hashowaniem haseł bcrypt (`password_hash`), ochroną sesji i tokenami CSRF. Listę pracowników widzą tylko role Administrator i Kierownik.

## Jak uruchomić

1. Uruchom **MySQL** w XAMPP (lub Laragon).
2. Uruchom aplikację jedną z metod:
   - **Windows (1 kliknięcie):** kliknij dwukrotnie `run.bat` w tym folderze.
   - **PHP CLI:** wykonaj `php -S localhost:8000` i otwórz `http://localhost:8000/login.php`.
   - **XAMPP (`htdocs`):** skopiuj folder do `C:\xampp\htdocs\logowanie`, uruchom Apache i otwórz `http://localhost/logowanie/`.

Baza danych `pracownicy`, tabela `uzytkownicy` oraz konta testowe tworzą się automatycznie przy pierwszym uruchomieniu (możesz też ręcznie zaimportować `pracownicy.sql` w phpMyAdmin).

## Domyślne konta testowe

> Konta służą wyłącznie do pracy lokalnej. Przed udostępnieniem aplikacji w sieci usuń je i zmień hasła.

| Rola | Login | Hasło | E-mail |
|---|---|---|---|
| Administrator | `admin` | `admin123` | admin@firma.pl |
| Pracownik | `jan.kowalski` | `pracownik1` | jan.kowalski@firma.pl |
| Kierownik | `anna.nowak` | `pracownik2` | anna.nowak@firma.pl |
