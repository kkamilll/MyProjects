# 📝 Notes App (PHP + MySQL CRUD)

A fullstack personal notes management application built in **PHP 8** with **MySQL**, **Docker Compose**, and a responsive web interface.

---

## 🌟 Key Features

- **User Authentication:** Secure registration (`register.php`), login (`login.php`), and logout (`logout.php`).
- **Complete CRUD Operations:**
  - ➕ **Create:** Add new notes with titles and rich text content (`add_note.php`).
  - 👁️ **Read:** Dashboard notes list (`home.php`) and full note viewer (`view_note.php`).
  - ✏️ **Update:** In-place note editing (`edit_note.php`).
  - 🗑️ **Delete:** Secure note deletion (`delete_note.php`).
- **Account Management:** User password update functionality (`change_password.php`).
- **Docker Ready:** Multi-container configuration with automatic database initialization.

---

## 🚀 How to Run

### Method 1: 1-Click Launcher (Windows)
Double-click **`run.bat`** in this directory.

---

### Method 2: Docker Compose (Automated Setup)
```bash
docker compose up -d --build
```
Open in browser: **[http://localhost:8000/login.php](http://localhost:8000/login.php)**

---

### Method 3: Built-in PHP CLI Server
1. Start MySQL in XAMPP.
2. In phpMyAdmin, create database `notes_db` and import `init.sql`.
3. Open terminal in this folder:
```powershell
php -S localhost:8000
```
4. Access: **[http://localhost:8000/login.php](http://localhost:8000/login.php)**

---

### Method 4: Traditional XAMPP Setup (htdocs)
1. Start **Apache** and **MySQL** in XAMPP.
2. Create database `notes_db` and import `init.sql` in phpMyAdmin.
3. Copy `notes_app` into `C:\xampp\htdocs\notes_app`.
4. Open: **[http://localhost/notes_app/login.php](http://localhost/notes_app/login.php)**

---

## 📂 File Overview

- 📄 `login.php` — User sign in
- 📄 `register.php` — New account registration
- 📄 `home.php` — Main user notes dashboard
- 📄 `add_note.php` — Create note form
- 📄 `edit_note.php` — Edit note form
- 📄 `view_note.php` — Note detail view
- 📄 `delete_note.php` — Note deletion handler
- 📄 `change_password.php` — Password change form
- 📄 `db_connection.php` — PDO MySQL database connection
- 💾 `init.sql` — Schema and table definitions
- 🐳 `Dockerfile` & `docker-compose.yml` — Container configuration
