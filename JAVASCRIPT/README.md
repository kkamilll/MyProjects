# ⚡ Eksplorator Projektów JavaScript

> **Moja kolekcja projektów JavaScript zaprezentowana w interaktywnym eksploratorze drzewa katalogów z podglądem na żywo.**

---

## 🚀 Przegląd

Witaj w mojej kolekcji **projektów JavaScript**, aplikacji webowych i interaktywnych ćwiczeń programistycznych! Repozytorium gromadzi różnorodne realizacje — od praktycznych zadań z DOM i algorytmów po kompletne aplikacje — uporządkowane w **interaktywnym eksploratorze drzewa katalogów**.

---

## ✨ Najważniejsze funkcje eksploratora

- 🌳 **Interaktywne drzewo katalogów:** Szybkie przeglądanie wszystkich folderów i plików projektów JavaScript.
- 🚀 **Natychmiastowe uruchamianie:** Otwieranie każdej aplikacji i zadania bezpośrednio w przeglądarce.
- 📝 **Podgląd dokumentacji README:** Wbudowany czytnik plików Markdown dla każdego projektu.
- 🔍 **Wyszukiwanie na żywo:** Błyskawiczne filtrowanie plików i folderów.
- 📦 **Pobieranie paczek ZIP:** Pakowanie wybranych folderów po stronie klienta.
- ⚡ **Zero konfiguracji:** Działa od razu w każdej nowoczesnej przeglądarce.

---

## 📂 Struktura i Projekty

```text
JAVASCRIPT/
├── 📁 kalkulator/          # Nowoczesny kalkulator webowy (OOP JavaScript)
├── 📁 proste_zadania/      # Praktyczne ćwiczenia z JS i DOM (1.html, 2.html, 3.html)
├── 📁 strona_kurs/         # Wielostronicowy portal multimedialny kursu webowego
├── 📁 strona_test/         # Interaktywny quiz i strona testowa
├── 📄 index.html           # Główny eksplorator drzewa katalogów
├── 📄 generate_tree.js     # Skrypt Node.js indeksujący projekty i generujący portal
├── 📄 tree_data.json       # Wygenerowane metadane i struktura plików
└── 📄 package.json         # Metadane i skrypty npm
```

---

## 🌟 Wyróżnione Projekty JavaScript

### 1. 🧮 [Nowoczesny Kalkulator Pro](./kalkulator/index.html) (`/kalkulator`)
- **Opis:** Elegancki kalkulator w stylu Glassmorphism napisany w obiektowym JavaScript.
- **Najważniejsze cechy:**
  - Architektura oparta na klasie ES6 `Calculator`.
  - Pełna obsługa klawiatury i zarządzanie stanem.
  - Dynamiczne skalowanie rozmiaru czcionki i precyzyjne obliczenia.
  - Obsługa dzielenia przez zero i limitów zakresu liczb.

### 2. 📝 [Zadania z JavaScript i DOM](./proste_zadania/index.html) (`/proste_zadania`)
- **Opis:** Zestaw ćwiczeń skupiających się na podstawach JS i interakcji z DOM.
- **Najważniejsze cechy:**
  - Obsługa zdarzeń i dynamiczne modyfikowanie strony.
  - Walidacja danych wejściowych i proste algorytmy.

### 3. 🎓 [Portal Kursu Webowego](./strona_kurs/index.html) (`/strona_kurs`)
- **Opis:** Wielostronicowy portal edukacyjny z multimediami i komponentami JavaScript.
- **Najważniejsze cechy:** Zegar z dynamicznym powitaniem, galerie, fraktale, wideo i formularze.

### 4. 🧪 [Interaktywny Quiz / Strona Testowa](./strona_test/index.html) (`/strona_test`)
- **Opis:** Interaktywny test wiedzy z automatycznym zliczaniem punktów i wyniku procentowego.

---

## ⚡ Szybki Start

### 1. Otwórz bezpośrednio w przeglądarce
```powershell
start index.html
```
Możesz też otworzyć dowolny projekt osobno (np. `start kalkulator/index.html`).

### 2. Opcjonalnie: uruchom przez lokalny serwer
```bash
npx serve .
```

### 3. Aktualizacja drzewa projektów
Po dodaniu nowych plików lub zadań odśwież indeks:
```bash
npm run scan
```

---

## 📄 Licencja

Udostępniane na licencji [ISC](./package.json).
