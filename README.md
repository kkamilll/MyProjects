# MyProjects

[![CI](https://github.com/kkamilll/myProjects/actions/workflows/ci.yml/badge.svg)](https://github.com/kkamilll/myProjects/actions/workflows/ci.yml)

Zbiór projektów w HTML, CSS, JavaScript i PHP ze wspólnym panelem startowym i eksploratorem plików w każdym dziale.

**[Demo](https://kkamilll.github.io/myProjects/)** (projekty PHP działają tylko lokalnie)

![Panel startowy](docs/screenshot.png)

## Funkcje

- **[HTML i CSS](HTML%20with%20CSS/):** formularze, tabele, układy Flexbox i Grid, strony wielostronicowe
- **[JavaScript](JAVASCRIPT/):** kalkulator, quiz, proste algorytmy, portal kursowy
- **[PHP i MySQL](PHP/):** skrypty edukacyjne, licznik odwiedzin, system logowania, aplikacja notatek

## Uruchomienie

Wymaga Node.js 22 lub nowszego.

```bash
npm run dev    # http://localhost:3000
```

| Komenda | Opis |
| --- | --- |
| `npm test` | Składnia JS i lokalne odnośniki |
| `npm run scan` | Odświeża eksploratory po zmianie plików |

Projekty PHP wymagają PHP 8.1 lub nowszego, a trzy z nich także MySQL (np. z XAMPP). W Windows wystarczy dwuklik na `run.bat` w folderze projektu. Szczegóły: [PHP/README.md](PHP/README.md).

## Hosting

Panel, HTML i JavaScript to pliki statyczne i działają na GitHub Pages. Projekty PHP wymagają serwera z PHP i MySQL, ale są przeznaczone tylko do pracy lokalnej.

## Bezpieczeństwo

Aplikacje PHP używają zapytań parametryzowanych, haszowania haseł i tokenów CSRF. To projekty edukacyjne do pracy lokalnej: mają konta testowe i nie ograniczają liczby prób logowania.

## Budowa

```
HTML with CSS/   strony i układy
JAVASCRIPT/      projekty w JavaScript
PHP/             skrypty i aplikacje PHP
scripts/         testy i skanowanie plików
```

## Autor i licencja

[Kamil](https://github.com/kkamilll). Licencja [MIT](LICENSE). Nie obejmuje zdjęć, logotypów i znaków towarowych (m.in. klubu Skra Bełchatów), które należą do ich właścicieli.
