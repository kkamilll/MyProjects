# Visitor Counter & User Registration System (PHP & MySQL)

A modern, secure web application in PHP featuring two independent modules: a unique visitor counter (based on client IP) and a user registration system saving to a local MySQL database. Built with a Glassmorphism dark UI and secure `mysqli` Prepared Statements.

---

## 🚀 Key Modules & Pages

1. **Visitor Counter Dashboard (`index.html` / `index.php`)**:
   - Reads visitor IP address and checks for uniqueness in the database.
   - Displays the total unique visitor count in an illuminated stats card.
   - Shows real-time database connection status.

2. **User Registration Portal (`rejestracja.php`)**:
   - Validated form for user input (first name, last name, email, age, password, phone, city).
   - Dynamic table rendering registered user records in reverse chronological order.
   - Alert banners for success and validation feedback.

---

## 🛠️ Requirements

* Web server with PHP 7.x / 8.x
* **MySQL** or **MariaDB** database (e.g. via **XAMPP**, **Laragon**, or Docker)

---

## 🚀 How to Run

### Method 1: 1-Click Launcher (Windows with XAMPP MySQL)
1. Ensure MySQL is running in XAMPP.
2. Import databases (see below).
3. Double-click **`run.bat`** in this directory.

### Method 2: Docker Compose (Fully Automated)
```bash
docker compose up -d --build
```
Access the app at: [http://localhost:8080](http://localhost:8080) (database and tables are initialized automatically from `bazy_danych/init-db.sql`).

### Method 3: Manual Setup with XAMPP
1. Open phpMyAdmin at [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
2. Create database **`licznik`** and import [bazy_danych/licznik.sql](bazy_danych/licznik.sql).
3. Create database **`test`** and import [bazy_danych/test.sql](bazy_danych/test.sql).
4. Run with `php -S localhost:8000` or copy to `C:\xampp\htdocs\licznik_stron`.

---

## 📂 Project Structure

* 📄 `index.php` — Main landing page with visitor counter.
* 📄 `licznik.php` — Core logic for IP uniqueness checking and stats retrieval.
* 📄 `rejestracja.php` — Registration form and database table viewer.
* 📄 `style.css` — Modern dark theme styling (Glassmorphism, Outfit font).
* 📁 `bazy_danych/` — Database schemas (`init-db.sql`, `licznik.sql`, `test.sql`).
* 🐳 `Dockerfile` & `docker-compose.yml` — Container configurations.
* ⚡ `run.bat` — Windows quick start launcher.

---

## 🔒 Security & Code Highlights

1. **SQL Injection Defense**: Uses parameterized queries and **Prepared Statements** (`mysqli_stmt`).
2. **PHP 7 & 8 Compatible**: Replaced legacy deprecated `mysql_*` functions with modern `mysqli`.
3. **Graceful Error Handling**: Fallbacks and user-friendly error banners if database is unreachable.
