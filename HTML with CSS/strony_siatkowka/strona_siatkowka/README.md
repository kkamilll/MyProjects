# 🏐 VolleyWorld — Polska vs Iran · MŚ 2018

Strona zapowiedzi meczu siatkówki **Polska–Iran** na Mistrzostwach Świata 2018 w Bułgarii.

---

## ✨ Funkcje

- 🔥 **Hero section** z animowaną planszą drużyn (Polska vs Iran), flagami i countdown do meczu
- 💬 **Cytaty trenerów** — Vital Heynen (Polska) & Igor Kolaković (Iran) w stylowych kartach
- 📊 **Forma przed meczem** — tabelka wyników obu drużyn
- 🖼️ **Galeria multimedialna** — zdjęcie z meczu + wbudowany skrót wideo z YouTube
- 🌑 **Premium dark mode** z animowanymi cząsteczkami w tle
- 📱 **Pełna responsywność** — działa na mobile, tablecie i desktopie
- ⚡ **Animacje scroll-in** i efekty hover na wszystkich elementach

---

## 🚀 Uruchomienie

### Wymagania

- [Node.js](https://nodejs.org/) w wersji 18+
- npm (wbudowany z Node.js)

### Instalacja i start

```bash
# Zainstaluj zależności (tylko raz)
npm install

# Uruchom serwer deweloperski
npm run dev
```

Strona otworzy się automatycznie w przeglądarce pod adresem `http://localhost:5173`.

> **Uwaga:** Strona musi działać przez lokalny serwer HTTP (nie przez `file://`), żeby skrót meczu z YouTube był widoczny. `npm run dev` uruchamia właśnie taki serwer.

### Inne komendy

```bash
# Zbuduj wersję produkcyjną (do folderu /dist)
npm run build

# Podgląd buildu produkcyjnego
npm run preview
```

---

## 📁 Struktura projektu

```
strona_siatkowka/
├── index.html          # Główna strona HTML
├── style.css           # Wszystkie style (vanilla CSS)
├── mecz-polska-iran.jpg # Zdjęcie z meczu
├── package.json        # Konfiguracja projektu i skrypty npm
└── README.md           # Ten plik
```

---

## 🛠️ Technologie

| Technologia | Zastosowanie |
|-------------|-------------|
| HTML5       | Semantyczna struktura strony |
| CSS3        | Animacje, Grid, Flexbox, Custom Properties |
| Vanilla JS  | Scroll-in animations (IntersectionObserver), parallax |
| Vite        | Lokalny serwer deweloperski |
| Google Fonts | Montserrat, Oswald, Inter |

---

## 🎨 Paleta kolorów

| Nazwa | Wartość | Użycie |
|-------|---------|--------|
| `--polish-red` | `#dc143c` | Akcent Polski, CTA, cytaty |
| `--iran-green` | `#009a44` | Akcent Iranu, cytaty |
| `--accent-gold` | `#ffd700` | VS badge, czas meczu, gwiazdki |
| `--dark-bg` | `#080d14` | Tło całej strony |
| `--dark-card` | `#0f1724` | Tło kart z treścią |

---

## 📰 Źródło treści

Treść artykułu pochodzi z serwisu [Sportowe Fakty WP](https://sportowefakty.wp.pl/siatkowka).  
Skrót meczu dostępny na [YouTube](https://www.youtube.com/watch?v=FftbsHVUxxE).

---

*Projekt stworzony jako demonstracja technik nowoczesnego web designu.*
