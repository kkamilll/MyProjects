# Schludny Tutorial HTML

Prosty, przejrzysty projekt edukacyjny pokazujący podstawowe elementy języka HTML oraz ich stylowanie za pomocą CSS. Projekt jest doskonałą bazą do nauki podstaw tworzenia stron internetowych.

## Spis treści
1. [Struktura projektu](#struktura-projektu)
2. [Jak uruchomić projekt (Rozwiązanie błędu z YouTube)](#jak-uruchomić-projekt-rozwiązanie-błędu-z-youtube)
   - [Metoda 1: VS Code i Live Server (Zalecana)](#metoda-1-vs-code-i-live-server-zalecana)
   - [Metoda 2: Serwer przez terminal (Node.js / npx)](#metoda-2-serwer-przez-terminal-nodejs--npx)
   - [Metoda 3: Serwer przez Pythona](#metoda-3-serwer-przez-pythona)
3. [Zawartość tutorialu](#zawartość-tutorialu)

---

## Struktura projektu

*   **[index.html](index.html)** - główny plik zawierający strukturę HTML oraz opisy poszczególnych znaczników.
*   **[style.css](style.css)** - plik arkusza stylów odpowiadający za wygląd strony, czcionki, układ i kolory.
*   **`panda.jpg`** - przykładowy obrazek wykorzystany w sekcji o obrazach.

---

## Jak uruchomić projekt (Rozwiązanie błędu z YouTube)

Otwarcie pliku `index.html` bezpośrednio przez dwukrotne kliknięcie (użycie protokołu `file:///`) spowoduje, że wideo z YouTube (sekcja 7) **nie załaduje się** i wyświetli **Błąd 153 (Błąd konfiguracji odtwarzacza)**. Wynika to z polityki bezpieczeństwa YouTube, która wymaga serwowania strony przez protokół HTTP.

Aby strona działała w pełni poprawnie, musisz uruchomić ją za pomocą lokalnego serwera deweloperskiego:

### Metoda 1: VS Code i Live Server (Zalecana)
1. Otwórz folder projektu w **Visual Studio Code**.
2. Przejdź do zakładki z rozszerzeniami (`Ctrl+Shift+X`) i zainstaluj wtyczkę **Live Server** (autor: *Ritwick Dey*).
3. Kliknij prawym przyciskiem myszy na plik `index.html` w drzewie plików i wybierz **Open with Live Server** (lub kliknij przycisk **Go Live** na dolnym pasku statusu VS Code).
4. Strona otworzy się automatycznie pod adresem `http://127.0.0.1:5500`.

### Metoda 2: Uruchomienie za pomocą npm (Zalecane dla Node.js)
Dzięki utworzonemu plikowi `package.json`, możesz uruchomić serwer standardową komendą:
```bash
npm run dev
```
Strona będzie dostępna pod adresem: [http://localhost:8000](http://localhost:8000)

### Metoda 3: Szybki serwer przez npx (bez package.json)
Jeśli nie chcesz używać skryptów npm, możesz po prostu wpisać:
```bash
npx http-server -p 8000
```
Strona będzie dostępna pod adresem: [http://localhost:8000](http://localhost:8000)

### Metoda 4: Serwer przez Pythona
Jeśli masz zainstalowany Python, otwórz terminal w folderze projektu i uruchom:
```bash
python -m http.server 8000
```
Strona będzie dostępna pod adresem: [http://localhost:8000](http://localhost:8000)

---

## Zawartość tutorialu

Strona pokazuje przykłady użycia i opisuje następujące elementy HTML:
1. Tekst podstawowy (kursywa, pogrubienie, podkreślenie)
2. Kolory i rozmiary tekstu (zastosowanie klas CSS)
3. Listy (uporządkowane i nieuporządkowane)
4. Tabele (`<table>`, `<tr>`, `<td>`, `<th>`)
5. Formularze (pola tekstowe, listy wyboru, przyciski)
6. Obrazy (`<img>`)
7. Osadzanie wideo (`<iframe>` z YouTube)
8. Indeks górny i dolny (`<sup>`, `<sub>`)
9. Cytaty (`<blockquote>`)
10. Linie poziome (`<hr>`)
11. Przyciski (`<button>`)
12. Tła i ramki (kolorowe bloki `<div>`)
13. Tekst preformatowany (`<pre>`)
14. Linki (`<a>` z `target="_blank"`)
15. Odtwarzacze audio i wideo (`<audio>`, `<video>`)
