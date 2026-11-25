# 🗄️ Schematy Baz Danych — Licznik Odwiedzin i Rejestracja

Ten katalog zawiera pliki SQL do inicjalizacji baz danych MySQL:

- **`init-db.sql`**: Zbiorczy skrypt startowy dla Dockera (tworzy bazy `licznik` i `test` wraz z tabelami w `utf8mb4`).
- **`licznik.sql`**: Schemat tabeli `polaczenia` (zapisuje unikalne adresy IP odwiedzających).
- **`test.sql`**: Schemat tabeli `test` (zapisuje zarejestrowanych użytkowników).

### Jak zaimportować w phpMyAdmin
1. Otwórz [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Utwórz bazę `licznik` i zaimportuj `licznik.sql`.
3. Utwórz bazę `test` i zaimportuj `test.sql`.
