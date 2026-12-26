# MyProjects

[![CI](https://github.com/kkamilll/MyProjects/actions/workflows/ci.yml/badge.svg)](https://github.com/kkamilll/MyProjects/actions/workflows/ci.yml)

Zbiór projektów w HTML, CSS, JavaScript i PHP. Wspólny panel startowy prowadzi do trzech działów, a każdy z nich ma własny eksplorator plików.

**[Demo](https://kkamilll.github.io/MyProjects/)** (projekty PHP działają tylko lokalnie)

![Panel startowy](docs/screenshot.png)

## Projekty

| Dział | Zawartość |
| --- | --- |
| [HTML i CSS](HTML%20with%20CSS/) | formularze, tabele, układy Flexbox i Grid, strony wielostronicowe |
| [JavaScript](JAVASCRIPT/) | kalkulator, quiz, proste algorytmy, portal kursowy |
| [PHP i MySQL](PHP/) | skrypty edukacyjne, licznik odwiedzin, system logowania, aplikacja notatek |

## Uruchomienie

Wymaga [Node.js](https://nodejs.org) 22 lub nowszego.

```bash
git clone https://github.com/kkamilll/MyProjects.git
cd MyProjects
npm run dev
```

Panel otworzy się pod adresem `http://localhost:3000`.

Projekty PHP wymagają PHP 8.1 lub nowszego, a trzy z nich także MySQL (np. z pakietu XAMPP). W Windows wystarczy dwuklik na `run.bat` w folderze projektu. Szczegóły: [PHP/README.md](PHP/README.md).

## Bezpieczeństwo

Aplikacje PHP używają zapytań parametryzowanych, haszowania haseł i tokenów CSRF. To projekty edukacyjne do pracy lokalnej: mają konta testowe i nie ograniczają liczby prób logowania.

## Rozwój

```bash
npm test        # składnia JS i lokalne odnośniki
npm run scan    # odświeża eksploratory po zmianie plików
```

```
HTML with CSS/  strony i układy
JAVASCRIPT/     projekty w JavaScript
PHP/            skrypty i aplikacje PHP
scripts/        testy
```

## Autor

[kkamilll](https://github.com/kkamilll)

## Licencja

Kod jest dostępny na licencji [MIT](LICENSE). Licencja nie obejmuje zdjęć, logotypów i znaków towarowych (m.in. klubu Skra Bełchatów), które należą do ich właścicieli.
