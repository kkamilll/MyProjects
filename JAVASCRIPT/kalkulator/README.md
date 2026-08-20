# 🧮 Modern Calculator Pro

Prosty, elegancki kalkulator webowy z efektem glassmorphism, obsługą klawiatury i dynamicznym skalowaniem wyświetlacza.

## 🖥️ Demo

Otwórz plik `index.html` w przeglądarce — nie wymaga serwera ani instalacji.

## ✨ Funkcje

- **Podstawowe działania** — dodawanie, odejmowanie, mnożenie, dzielenie
- **Obsługa klawiatury** — pełna nawigacja bez myszy
- **Dynamiczne skalowanie czcionki** — liczby automatycznie się zmniejszają, gdy są długie
- **Inteligentne zaokrąglanie** — wyniki wyświetlane z max. 6 miejscami po przecinku, bez zbędnych zer
- **Ochrona przed błędami:**
  - Dzielenie przez zero → komunikat `Błąd: / 0`
  - Blokada wielu kropek dziesiętnych
  - Limit 12 znaków na ekranie
  - Overflow dla zbyt dużych wyników
- **Inteligentna zmiana operatora** — kliknięcie innego operatora przed wpisaniem drugiej liczby podmienia go, nie wykonuje działania
- **Efekt glassmorphism** — przezroczyste tło z rozmyciem (backdrop-filter)

## ⌨️ Skróty klawiatury

| Klawisz | Akcja |
|---------|-------|
| `0`–`9`, `.` | Wpisanie cyfry / kropki |
| `+`, `-`, `*`, `/` | Wybór operacji |
| `Enter` lub `=` | Oblicz wynik |
| `Backspace` | Usuń ostatni znak |
| `Escape` | Wyczyść (AC) |

## 📁 Struktura plików

```
kalkulator/
├── index.html   # Struktura HTML kalkulatora
├── styles.css   # Style (glassmorphism, animacje, responsywność)
├── script.js    # Logika kalkulatora (klasa Calculator)
└── README.md    # Ten plik
```

## 🛠️ Technologie

- **HTML5** — semantyczna struktura
- **CSS3** — glassmorphism, animacje, CSS Grid, zmienne CSS (`--var`)
- **Vanilla JavaScript** — klasa `Calculator`, obsługa zdarzeń DOM

## 🚀 Uruchomienie

```bash
# Wystarczy otworzyć plik w przeglądarce:
start index.html
```

Lub przeciągnij `index.html` na okno przeglądarki.

---

> Projekt stworzony jako ćwiczenie z czystego JS, CSS Grid i wzorców OOP.
