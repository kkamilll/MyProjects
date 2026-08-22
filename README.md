# 🚀 Web Development Projects Workspace

Comprehensive collection of **HTML5**, **CSS3**, **JavaScript**, and **PHP & MySQL** projects with interactive live explorers, code viewers, and modern UI layouts.

---

## 📂 Repository Structure

The workspace is organized into three independent, fully featured project modules:

```text
MyProjects/
├── index.html                  # 🌐 Main Hub & Landing Page (HTML, JS, PHP modules)
├── package.json                # Root package metadata & development scripts
│
├── HTML with CSS/              # 🎨 1. HTML & CSS Projects & Layouts
│   ├── index.html              # Dedicated Directory Tree Explorer for HTML/CSS
│   ├── 3_proste_zadania/       # Form data inputs & radio styling
│   ├── formularze/             # Comprehensive HTML5 forms & custom controls
│   ├── plany_lekcji/           # Timetables built with HTML tables & CSS Grid
│   ├── strona_samouczek/       # Interactive HTML tag reference & tutorials
│   ├── strona_skra/            # Volleyball club theme websites (v1 & v2)
│   ├── strona_tutorial/        # Step-by-step layout & graphic integration
│   ├── strony_siatkowka/       # Match and tournament standings layouts
│   ├── uklady/                 # CSS layouts (Flexbox, float, tables vs divs)
│   ├── uklady_marquee/         # Marquee animations & text scrolling
│   └── uklady_obrazek/         # Image alignment & card containers
│
├── JAVASCRIPT/                 # ⚡ 2. JavaScript Applications & Algorithms
│   ├── index.html              # Dedicated Directory Tree Explorer & Live Previews
│   ├── kalkulator/             # Modern OOP Calculator with operation history
│   ├── proste_zadania/         # Algorithmic tasks & DOM manipulation exercises
│   ├── strona_kurs/            # Multi-page multimedia web portal
│   └── strona_test/            # Interactive sandboxes & utility scripts
│
└── PHP/                        # 🐘 3. PHP, MySQL & Backend Applications
    ├── index.html              # Dedicated PHP Projects Explorer & Code Inspector
    ├── README.md               # Comprehensive PHP module guide & setup instructions
    ├── PHP_overview/           # 30+ educational scripts (OOP, forms, games, algorithms, JSON)
    ├── licznik_stron/          # Visitor IP counter & user registration with MySQL & Docker
    ├── logowanie/              # Employee auth system (bcrypt password hashing, sessions, SQL)
    └── notes_app/              # Fullstack CRUD Notes App with Docker Compose & MySQL
```

---

## 🎨 1. HTML & CSS Module

Dedicated to HTML5 semantics, modern CSS3 styling, layout systems (**CSS Grid**, **Flexbox**), and responsive web design.

- **Standalone Explorer:** Open `HTML with CSS/index.html` to browse, launch, and test every exercise in an interactive interface.
- **Key Topics:**
  - Semantic HTML5 structure (`<header>`, `<nav>`, `<main>`, `<article>`, `<footer>`)
  - Form validation and accessible UI controls
  - Advanced table styling and fluid grid layouts
  - Responsive positioning and modern CSS variables

---

## ⚡ 2. JavaScript Module

Focuses on algorithmic challenges, DOM manipulation, event handling, and standalone apps built with Vanilla JavaScript (ES6+).

- **Standalone Explorer:** Open `JAVASCRIPT/index.html` to run scripts and preview live applications in real time.
- **Featured Projects:**
  - **Modern Calculator Pro:** Object-oriented calculator with complete keyboard support, dynamic scaling, and operation logs.
  - **DOM & Algorithm Challenges:** Targeted exercises on loops, conditions, arrays, and event bubbling.
  - **Multimedia Course Portal:** Dynamic content rendering, animations, and interactive forms.

---

## 🐘 3. PHP & Backend Module

Focuses on server-side scripting, relational databases (MySQL), authentication, cryptography, and containerized deployment with Docker.

- **Standalone Explorer:** Open `PHP/index.html` to browse the interactive project tree, inspect source code, read project docs, and copy quick-start commands.
- **Featured Projects:**
  - **PHP Overview:** 30+ practical and educational scripts covering OOP, custom functions, array manipulations, JSON parsing, games, and calculators.
  - **Visitor Counter & Registration (`licznik_stron`):** IP tracking and registration form built with secure `mysqli` Prepared Statements and Docker.
  - **Authentication System (`logowanie`):** Session-based login/registration with secure `password_hash()` (bcrypt) and MySQL database.
  - **Notes App (`notes_app`):** Complete CRUD application containerized with Docker Compose (Apache + PHP 8 + MySQL 8).

---

## 🚀 Quick Start & Running Locally

### Option A: Using NPM Scripts (Recommended for Static Exploration)

Run the local static development server:

```bash
# Start local live server:
npm run dev
# or
npm start
```

### Option B: Running PHP Projects

You can run individual PHP projects using the built-in server or Docker:

```powershell
# Built-in PHP server (e.g. for PHP_overview):
cd "PHP/PHP_overview"
php -S localhost:8000

# Docker Compose (e.g. for notes_app or licznik_stron):
cd "PHP/notes_app"
docker compose up -d --build
```

---

## 📜 Available NPM Scripts

| Command | Description |
|---|---|
| `npm run dev` / `npm start` | Launches a fast local static server on the root directory |
| `npm run scan` | Scans all directories (HTML, JS, PHP) and updates project metadata & tree indexes |
| `npm run scan:html` | Re-indexes the HTML & CSS project tree |
| `npm run scan:js` | Re-indexes the JavaScript project tree |
| `npm run scan:php` | Re-indexes the PHP project tree and updates the PHP portal |
| `npm run build` | Builds and syncs all project trees |

---

## 📄 License

Distributed under the ISC License. Created by [Kamil](https://github.com/kkamilll).
