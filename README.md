# 🚀 Przestrzeń Projektów Webowych

Kompleksowa kolekcja projektów **HTML5**, **CSS3**, **JavaScript** oraz **PHP i MySQL** z interaktywnymi eksploratorami na żywo, podglądem kodu źródłowego i nowoczesnym interfejsem.

---

## 📂 Struktura Repozytorium

Workspace jest podzielony na trzy niezależne, w pełni funkcjonalne moduły:

```text
MyProjects/
├── index.html                  # 🌐 Główny hub i strona startowa (moduły HTML, JS, PHP)
├── package.json                # Metadane projektu i skrypty uruchomieniowe
│
├── HTML with CSS/              # 🎨 1. Projekty i układy HTML & CSS
│   ├── index.html              # Dedykowany eksplorator drzewa katalogów HTML/CSS
│   ├── 3_proste_zadania/       # Formularze danych i stylowanie przycisków radio
│   ├── formularze/             # Rozbudowane formularze HTML5 i własne kontrolki
│   ├── plany_lekcji/           # Plany lekcji w tabelach HTML i CSS Grid
│   ├── strona_samouczek/       # Interaktywny samouczek i ściągawka ze znaczników HTML
│   ├── strona_skra/            # Strony kibicowskie klubu siatkarskiego (v1 i v2)
│   ├── strona_tutorial/        # Tutorial krok po kroku z układami i grafiką
│   ├── strony_siatkowka/       # Układy meczowe i tabele turniejowe
│   ├── uklady/                 # Techniki układów CSS (Flexbox, float, tabele vs divy)
│   ├── uklady_marquee/         # Animacje przewijania tekstu (marquee)
│   └── uklady_obrazek/         # Wyrównywanie obrazków i kontenery kart
│
├── JAVASCRIPT/                 # ⚡ 2. Aplikacje i algorytmy JavaScript
│   ├── index.html              # Dedykowany eksplorator drzewa z podglądem na żywo
│   ├── kalkulator/             # Nowoczesny kalkulator obiektowy (OOP) z obsługą klawiatury
│   ├── proste_zadania/         # Zadania algorytmiczne i manipulacja DOM
│   ├── strona_kurs/            # Wielostronicowy portal multimedialny
│   └── strona_test/            # Interaktywny quiz i skrypty testowe
│
└── PHP/                        # 🐘 3. Aplikacje PHP, MySQL i Backend
    ├── index.html              # Dedykowany eksplorator projektów PHP z podglądem kodu
    ├── README.md               # Przewodnik po module PHP i instrukcje uruchomienia
    ├── PHP_overview/           # 30+ skryptów edukacyjnych (OOP, formularze, gry, algorytmy, JSON)
    ├── licznik_stron/          # Licznik unikalnych IP i rejestracja z MySQL i Dockerem
    ├── logowanie/              # System logowania pracowników (bcrypt, sesje, SQL, Docker)
    └── notes_app/              # Pełna aplikacja CRUD do notatek z Docker Compose i MySQL
```

---

## 🎨 1. Moduł HTML & CSS

Poświęcony semantyce HTML5, nowoczesnemu stylowaniu CSS3, systemom układów (**CSS Grid**, **Flexbox**) oraz responsywnemu projektowaniu stron.

- **Niezależny eksplorator:** Otwórz `HTML with CSS/index.html`, aby przeglądać, uruchamiać i testować każde ćwiczenie w interaktywnym interfejsie.
- **Główne zagadnienia:**
  - Semantyczna struktura HTML5 (`<header>`, `<nav>`, `<main>`, `<article>`, `<footer>`)
  - Walidacja formularzy i dostępne kontrolki interfejsu
  - Zaawansowane stylowanie tabel i elastyczne siatki
  - Responsywne pozycjonowanie i nowoczesne zmienne CSS

---

## ⚡ 2. Moduł JavaScript

Skupia się na zadaniach algorytmicznych, manipulacji DOM, obsłudze zdarzeń oraz samodzielnych aplikacjach napisanych w czystym JavaScript (ES6+).

- **Niezależny eksplorator:** Otwórz `JAVASCRIPT/index.html`, aby uruchamiać skrypty i podglądać aplikacje na żywo.
- **Wyróżnione projekty:**
  - **Nowoczesny Kalkulator Pro:** Obiektowy kalkulator z pełną obsługą klawiatury, dynamicznym skalowaniem czcionki i walidacją błędów.
  - **Zadania DOM i algorytmy:** Ćwiczenia z pętli, warunków, tablic i zdarzeń.
  - **Portal Kursu Multimedialnego:** Dynamiczne elementy strony, animacje i formularze.

---

## 🐘 3. Moduł PHP i Backend

Skupia się na programowaniu po stronie serwera, relacyjnych bazach danych (MySQL), uwierzytelnianiu, kryptografii i konteneryzacji z Dockerem.

- **Niezależny eksplorator:** Otwórz `PHP/index.html`, aby przeglądać drzewo projektów, podglądać kod źródłowy, czytać dokumentację i pobierać paczki ZIP.
- **Wyróżnione projekty:**
  - **Przegląd PHP (`PHP_overview`):** Ponad 30 praktycznych skryptów obejmujących OOP, własne funkcje, tablice, parsowanie JSON, gry i kalkulatory.
  - **Licznik Odwiedzin i Rejestracja (`licznik_stron`):** Zliczanie unikalnych adresów IP i formularz rejestracji oparty na bezpiecznych `mysqli` Prepared Statements, hashowaniu haseł i Dockerze.
  - **System Logowania (`logowanie`):** Logowanie i rejestracja oparte na sesjach, bezpiecznym `password_hash()` (bcrypt), MySQL i Dockerze.
  - **Aplikacja Notatek (`notes_app`):** Kompletna aplikacja CRUD z uwierzytelnianiem, skonteneryzowana w Docker Compose (Apache + PHP 8 + MySQL 8).

---

## 🚀 Szybki Start (Uruchomienie Lokalne)

### Opcja A: Skrypty NPM (zalecane dla HTML, CSS i JS)

Uruchom lokalny serwer statyczny:

```bash
# Uruchom lokalny serwer:
npm run dev
# lub
npm start
```

### Opcja B: Uruchamianie projektów PHP

Każdy projekt PHP możesz uruchomić przez wbudowany serwer PHP, `run.bat` lub Docker Compose:

```powershell
# Wbudowany serwer PHP (np. dla PHP_overview):
cd "PHP/PHP_overview"
php -S localhost:8000

# Docker Compose (dla notes_app, licznik_stron lub logowanie):
cd "PHP/notes_app"
docker compose up -d --build
```

---

## 📜 Dostępne skrypty NPM

| Komenda | Opis |
|---|---|
| `npm run dev` / `npm start` | Uruchamia szybki lokalny serwer statyczny dla całego projektu |
| `npm run scan` | Skanuje wszystkie katalogi (HTML, JS, PHP) i aktualizuje indeksy oraz portale |
| `npm run scan:html` | Ponownie indeksuje drzewo projektów HTML i CSS |
| `npm run scan:js` | Ponownie indeksuje drzewo projektów JavaScript |
| `npm run scan:php` | Ponownie indeksuje drzewo projektów PHP i aktualizuje portal PHP |
| `npm run build` | Buduje i synchronizuje wszystkie drzewa projektów |

---

## 📄 Licencja

Udostępniane na licencji ISC. Autor: [Kamil](https://github.com/kkamilll).
