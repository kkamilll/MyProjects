# MyProjects

Zbiór projektów webowych w **HTML5**, **CSS3**, **JavaScript (ES6+)** oraz **PHP i MySQL**, uporządkowanych w jednej przestrzeni roboczej z interaktywnym podglądem na żywo.

Wszystkie moduły są dostępne ze wspólnego panelu startowego (`index.html`), a każdy z nich posiada własny eksplorator plików oraz dokumentację.

## Moduły

| Moduł | Ścieżka | Zakres |
|---|---|---|
| **HTML & CSS** | `HTML with CSS/` | Semantyczny HTML5, formularze, tabele, Flexbox, CSS Grid, układy wielostronicowe |
| **JavaScript** | `JAVASCRIPT/` | Kalkulator obiektowy (ES6), manipulacja DOM, algorytmy, quiz, portal multimedialny |
| **PHP & MySQL** | `PHP/` | 30+ skryptów edukacyjnych (`PHP_overview`), licznik IP i rejestracja (`licznik_stron`), system logowania z bcrypt i sesjami (`logowanie`), aplikacja CRUD notatek (`notes_app`) |

## Jak uruchomić

### 1. Pobranie projektu

```bash
git clone https://github.com/kkamilll/MyProjects.git
cd MyProjects
```

### 2. HTML, CSS i JavaScript

Wystarczy otworzyć `index.html` w przeglądarce lub uruchomić lokalny serwer statyczny (wymaga Node.js):

```bash
npm run dev
```

### 3. Projekty PHP i MySQL

Do uruchomienia aplikacji PHP potrzebny jest pakiet **XAMPP** (Apache + PHP + MySQL) lub lokalny serwer PHP CLI:

1. **Bez bazy danych (`PHP/PHP_overview`):** uruchom plik `run.bat` w folderze projektu albo wykonaj `php -S localhost:8000` i otwórz `http://localhost:8000`.
2. **Z bazą MySQL (`licznik_stron`, `logowanie`, `notes_app`):**
   - Uruchom **MySQL** (i opcjonalnie **Apache**) w panelu **XAMPP**.
   - Zaimportuj plik `.sql` z danego projektu w **phpMyAdmin** (`http://localhost/phpmyadmin`):
     - `PHP/licznik_stron/bazy_danych/init-db.sql`
     - `PHP/notes_app/init.sql` (do bazy `notes_db`)
     - `PHP/logowanie/pracownicy.sql` *(tworzy się również automatycznie przy pierwszym uruchomieniu)*
   - Uruchom `run.bat` w folderze wybranej aplikacji lub skopiuj folder do `C:\xampp\htdocs\`.

Szczegółowe instrukcje (w tym dane logowania kont testowych) znajdują się w plikach `README.md` wewnątrz każdego projektu.

## Skrypty NPM

- `npm run dev` / `npm start` — uruchamia lokalny serwer statyczny
- `npm run scan` — skanuje katalogi i aktualizuje wszystkie trzy portale oraz pliki `tree_data.json`

## Licencja

Projekt udostępniany na licencji [MIT](LICENSE). Autor: [Kamil](https://github.com/kkamilll).
