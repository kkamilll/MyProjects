# 🌐 MyProjects

A collection of **HTML5**, **CSS3**, **JavaScript**, and **PHP / MySQL** web projects organized into a single workspace with interactive browsers, live previews, and source code inspection.

The repository is split into three independent modules (**HTML & CSS**, **JavaScript**, and **PHP**), all linked from a central hub (`index.html`).

---

## 🧩 Modules

### 1. HTML & CSS (`HTML with CSS/`)
Focused on semantic HTML5, CSS3 styling, layouts (**Flexbox**, **CSS Grid**), tables, and forms. Open `HTML with CSS/index.html` to browse and preview each exercise in a dedicated explorer.

- **Forms & Inputs:** `3_proste_zadania/`, `formularze/` (HTML5 forms, validation, custom radio/input styling)
- **Tables & Schedules:** `plany_lekcji/`, `strony_siatkowka/` (timetables, match layouts, tournament tables)
- **Tutorials & Fan Pages:** `strona_samouczek/`, `strona_tutorial/`, `strona_skra/` (HTML tag cheat sheet, step-by-step layouts, volleyball club pages)
- **Layout Techniques:** `uklady/`, `uklady_marquee/`, `uklady_obrazek/` (Flexbox, floats, table vs. div layouts, marquee scrolling, image cards)

### 2. JavaScript (`JAVASCRIPT/`)
Focused on algorithms, DOM manipulation, events, and standalone vanilla JavaScript (ES6+) apps. Open `JAVASCRIPT/index.html` to launch and test projects live.

- **Calculator (`kalkulator/`):** Object-oriented calculator with keyboard support, dynamic font scaling, and error handling.
- **Exercises & Algorithms (`proste_zadania/`):** Loops, conditionals, arrays, DOM manipulation, and event handling.
- **Course Portal & Quiz (`strona_kurs/`, `strona_test/`):** Multi-page multimedia layout, animations, forms, and interactive quiz scripts.

### 3. PHP & Backend (`PHP/`)
Focused on server-side PHP, relational databases (MySQL), session-based authentication, password hashing, and Docker containerization. Open `PHP/index.html` to browse the project tree, read source code, and view per-project docs.

- **PHP Overview (`PHP_overview/`):** 30+ educational scripts covering OOP, custom functions, arrays, JSON parsing, forms, calculators, and mini-games.
- **Page Counter & Registration (`licznik_stron/`):** Unique IP visit counter and registration form using `mysqli` prepared statements, password hashing, MySQL, and Docker.
- **Login System (`logowanie/`):** Employee login and registration using PHP sessions, `password_hash()` (bcrypt), MySQL, and Docker.
- **Notes App (`notes_app/`):** Full CRUD notes application with user authentication, packaged with Docker Compose (Apache + PHP 8 + MySQL 8).

---

## 💻 Setup & Running Locally

```bash
git clone https://github.com/kkamilll/MyProjects.git
cd MyProjects
```

### HTML, CSS & JavaScript
Start a local static server from the repository root:
```bash
npm run dev
# or
npm start
```
Then open the displayed `localhost` URL to access the main hub (`index.html`) or any module explorer directly.

### PHP Projects
Run PHP projects using the built-in PHP server, the included `run.bat` scripts, or Docker Compose:
```bash
# Built-in PHP server (e.g. PHP_overview)
cd PHP/PHP_overview
php -S localhost:8000

# Docker Compose (for notes_app, licznik_stron, or logowanie)
cd PHP/notes_app
docker compose up -d --build
```

---

## ⚙️ NPM Scripts

| Command | Description |
| :--- | :--- |
| `npm run dev` / `npm start` | Starts a local static server for the workspace |
| `npm run scan` | Re-indexes all modules (HTML, JS, PHP) and updates portal data |
| `npm run scan:html` | Re-indexes the HTML & CSS project tree |
| `npm run scan:js` | Re-indexes the JavaScript project tree |
| `npm run scan:php` | Re-indexes the PHP project tree and updates the PHP portal |
| `npm run build` | Runs all project tree generators |

---

## 📁 Project Structure

```text
MyProjects/
├── index.html                  # Main hub linking all three modules
├── package.json                # Project metadata and npm scripts
├── HTML with CSS/              # HTML5 & CSS3 exercises and explorer
│   ├── index.html              # Module explorer
│   ├── 3_proste_zadania/
│   ├── formularze/
│   ├── plany_lekcji/
│   ├── strona_samouczek/
│   ├── strona_skra/
│   ├── strona_tutorial/
│   ├── strony_siatkowka/
│   ├── uklady/
│   ├── uklady_marquee/
│   └── uklady_obrazek/
├── JAVASCRIPT/                 # Vanilla JS apps, algorithms, and explorer
│   ├── index.html              # Module explorer
│   ├── kalkulator/
│   ├── proste_zadania/
│   ├── strona_kurs/
│   └── strona_test/
├── PHP/                        # PHP, MySQL & Docker apps and explorer
│   ├── index.html              # Module explorer with source viewer
│   ├── README.md               # PHP module guide
│   ├── PHP_overview/
│   ├── licznik_stron/
│   ├── logowanie/
│   └── notes_app/
└── README.md                   # Documentation
```

---

## 📄 License

Licensed under the ISC License. Created by [Kamil](https://github.com/kkamilll).
