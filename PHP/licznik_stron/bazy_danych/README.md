# Schemat Bazy Danych — Licznik Odwiedzin i Rejestracja

Katalog zawiera plik `init-db.sql`, który tworzy obie wymagane bazy danych w kodowaniu `utf8mb4`:
- bazę **`licznik`** z tabelą `polaczenia` (unikalne adresy IP odwiedzających),
- bazę **`test`** z tabelą `test` (zarejestrowani użytkownicy).

## Import w phpMyAdmin
1. Otwórz `http://localhost/phpmyadmin`.
2. Przejdź do zakładki **Import**, wybierz `init-db.sql` i kliknij **Wykonaj**.
