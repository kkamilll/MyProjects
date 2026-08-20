# Strona Kibica KPS Skra Bełchatów 🏐

Projekt interaktywnej strony internetowej stworzonej dla kibiców klubu siatkarskiego **PGE Skra Bełchatów**. Strona zawiera informacje o klubie, aktualnościach, składzie zespołu, wynikach spotkań, tabeli rozgrywek PlusLigi, a także multimedia (SKRA TV) oraz formularz kontaktowy.

---

## 📺 Dlaczego potrzebny jest serwer localhost (YouTube)?
Większość nowoczesnych przeglądarek internetowych blokuje odtwarzanie osadzonych filmów YouTube (`iframe`) oraz powiązanych skryptów, gdy strona jest otwierana bezpośrednio z dysku jako plik lokalny (protokół `file:///`). Dzieje się tak ze względów bezpieczeństwa (polityka CORS, ciasteczka, zabezpieczenia piaskownicy).

Uruchomienie strony na lokalnym serwerze pod adresem **`http://localhost:3000`** w pełni rozwiązuje ten problem. Dzięki temu wszystkie odtwarzacze YouTube w zakładce **SKRA TV** działają bez zarzutu.

---

## 🚀 Jak uruchomić projekt na Localhoście

Do uruchomienia serwera wymagane jest zainstalowane środowisko **[Node.js](https://nodejs.org/)** (które jest już obecne na tym komputerze).

### Krok po kroku:

1. **Uruchomienie serwera jednym poleceniem:**
   Otwórz terminal w folderze projektu i wpisz:
   ```bash
   npm start
   ```
   *Alternatywnie, możesz wpisać:*
   ```bash
   node server.js
   ```

2. **Otwarcie strony w przeglądarce:**
   Gdy serwer wystartuje, otwórz przeglądarkę i przejdź pod adres:
   👉 **[http://localhost:3000](http://localhost:3000)**

---

## 📁 Struktura Projektu

*   **`index.html`** – Strona główna z metryką i historią klubu.
*   **`news.html`** – Aktualności i newsy z życia zespołu.
*   **`kadra.html`** – Informacje o zawodnikach i sztabie szkoleniowym.
*   **`wyniki.html`** – Rezultaty ostatnich meczów.
*   **`tabela.html`** – Tabela ligowa PlusLigi.
*   **`skroty.html`** – Sekcja multimedialna (SKRA TV) zawierająca osadzone wideo z YouTube.
*   **`kontakt.html`** – Formularz kontaktowy i mapa dojazdu do hali.
*   **`layout.js`** – Dynamiczne wstrzykiwanie nagłówka, menu bocznego oraz stopki w celu uniknięcia powielania kodu HTML.
*   **`style.css`** – Style graficzne strony (responsywność, czcionki, animacje).
*   **`server.js`** – Lekki, bezbiblioteczny serwer HTTP w Node.js obsługujący localhost.
