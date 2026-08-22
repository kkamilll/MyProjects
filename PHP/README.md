# 🐘 PHP & Backend Web Applications

> **A collection of PHP projects, educational scripts, and fullstack web applications with MySQL database integrations, user authentication, and Docker containerization.**

---

## 🚀 Module Overview

The **PHP** directory contains a comprehensive suite of projects demonstrating the full spectrum of PHP development — ranging from core algorithmic concepts, array manipulations, and Object-Oriented Programming (OOP) to production-ready database-driven web apps with session authentication and Docker support.

Explore and launch projects using the dedicated directory explorer: **`PHP/index.html`**.

---

## 📂 Projects

| Project | Description | Tech Stack | How to Run |
|---|---|---|---|
| 📦 **[PHP_overview](./PHP_overview)** | 30+ educational scripts & interactive apps (car parts store, renovation calc, math quiz, games, loop algorithms, OOP, JSON handling) | PHP 8.x, Vanilla JS, Glassmorphism CSS | `run.bat` or `php -S localhost:8000` |
| 📊 **[licznik_stron](./licznik_stron)** | Secure unique visitor IP counter and user registration portal with dynamic record list | PHP `mysqli` (Prepared Statements), MySQL, Docker | `run.bat` or `docker compose up -d` |
| 🔐 **[logowanie](./logowanie)** | Complete employee authentication & registration system with secure bcrypt password hashing and session guards | PHP Sessions, MySQL (`pracownicy.sql`), CSS UI | `run.bat` or XAMPP `htdocs` |
| 📝 **[notes_app](./notes_app)** | Full CRUD personal notes application with user auth, profile password management, and Docker | PHP 8, MySQL 8, CRUD API, Docker Compose | `run.bat` or `docker compose up -d` |

---

## 🌟 Detailed Project Highlights

### 1. 🚀 [PHP Overview](./PHP_overview/README.md) (`/PHP_overview`)
Comprehensive educational and practical suite divided into 4 core sections:
- **Business Applications:** `car_parts.php` (shopping cart, discounts, VAT calc), `construction_calc.php` (renovation area & cost estimate), `students_app.php` (JSON-backed student database), `registration_form.php` (vehicle registration form).
- **Games & Quizzes:** `guess_game.php` (random number guesser with hints), `math_quiz.php` (dynamic arithmetic test with score tracker), `quadratic.php` (quadratic equation solver), `binary_converter.php`.
- **Algorithms & Loops:** Character art & shape rendering (`pyramid.php`, `squares.php`, `rectangle.php`, `loops.php`).
- **Advanced PHP & OOP:** Object-Oriented classes & methods (`oop_tutorial.php`), custom helper functions (`custom_functions.php`, `advanced_functions.php`), array methods (`arrays_tutorial.php`).

### 2. 📈 [Visitor Counter & User Registration](./licznik_stron/README.md) (`/licznik_stron`)
- **Unique IP Tracker:** Tracks unique visitor sessions and eliminates duplicate IP entries.
- **User Registration:** Validated form that dynamically writes and displays user records chronologically.
- **SQL Security:** Fully protected against SQL Injection via parameterized Prepared Statements (`mysqli_stmt`).
- **Containerization:** Ready-to-use `Dockerfile` and `docker-compose.yml` with automated database schema provisioning.

### 3. 🔑 [Authentication System](./logowanie/README.md) (`/logowanie`)
- **Session Architecture:** Secure session lifecycle management (`$_SESSION`) with protected member views.
- **Cryptography:** Strong password hashing using the industry-standard bcrypt algorithm (`PASSWORD_DEFAULT`).
- **Database Schema:** Ready-to-import SQL schema `pracownicy.sql` with default test accounts (Admin, Employee).

### 4. 🗒️ [Notes App](./notes_app/README.md) (`/notes_app`)
- **Full CRUD Workflow:** Create, view, edit, and delete notes tied to individual user accounts.
- **Account Security:** In-app password updates and input sanitization (`htmlspecialchars`).
- **Docker Stack:** Multi-service stack running Apache, PHP 8, and MySQL 8.

---

## 🛠️ How to Run PHP Projects

### Method 1: 1-Click Launcher (Windows - Recommended)
Every project folder includes a `run.bat` file. Simply **double-click `run.bat`** in Windows: it automatically detects PHP and launches the local server and browser.

### Method 2: Built-in PHP CLI Server
```powershell
# Navigate into the project folder, e.g. PHP_overview:
cd "PHP/PHP_overview"

# Start the built-in server:
php -S localhost:8000

# Open in your browser:
# http://localhost:8000
```

### Method 3: XAMPP / Laragon / WampServer
1. Copy the project folder into your web root (e.g. `C:\xampp\htdocs\`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Import the relevant `.sql` schema in **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Access `http://localhost/<folder_name>/`.

### Method 4: Docker Compose
For projects with database containers (`licznik_stron`, `notes_app`):
```bash
# In the project directory:
docker compose up -d --build
```

---

## 📜 Available NPM Scripts

| Command | Description |
|---|---|
| `npm run scan:php` | Scans `PHP/` directory and regenerates `tree_data.json` & explorer |
| `npm run scan` | Re-indexes all 3 modules (HTML, JavaScript, PHP) |
| `npm run build` | Alias for `npm run scan` |

---

## 📄 License

Distributed under the [ISC License](../package.json). Created by [Kamil](https://github.com/kkamilll).
