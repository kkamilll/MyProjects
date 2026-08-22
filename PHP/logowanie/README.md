# Employee Authentication System (PHP + MySQL)

A clean, modern user login and registration system built in pure PHP, using MySQL for persistence and a Glassmorphism dark UI (HTML/CSS).

---

## 🛠️ Requirements
- Web server with PHP 7+ / 8+ support (e.g. **XAMPP**, **Laragon**, **WampServer**, or PHP CLI)
- **MySQL / MariaDB** database

---

## 🚀 Step-by-Step Installation & Launch

### Step 1: Import Database
1. Open phpMyAdmin at [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Go to the **Import** tab.
3. Choose the `pracownicy.sql` file included in this project and click **Go**.
   *(The script automatically creates the `pracownicy` database along with tables and default records).*

### Step 2: Run the Application

#### Option A: 1-Click Launcher (Windows)
Double-click **`run.bat`** in this directory.

#### Option B: Built-in PHP CLI Server
```powershell
php -S localhost:8000
```
Open in browser: [http://localhost:8000/index.php](http://localhost:8000/index.php)

#### Option C: Via XAMPP htdocs
1. Place this folder into `C:\xampp\htdocs\logowanie`.
2. Ensure **Apache** and **MySQL** are running in XAMPP.
3. Access: [http://localhost/logowanie/](http://localhost/logowanie/)

---

## 👥 Default Test Accounts

The database includes predefined test accounts for quick testing:

| Role | Username | Password | Email |
|---|---|---|---|
| 👑 Admin | `admin` | `admin123` | admin@firma.pl |
| 💼 Employee | `jan.kowalski` | `pracownik1` | jan.kowalski@firma.pl |

*You can also register a new account via the **Registration** form (`rejestracja.php`).*

---

## 🔒 Security & Technical Features
- **Cryptography:** Passwords are encrypted using bcrypt hashing via PHP's `password_hash()` with `PASSWORD_DEFAULT`.
- **Session Management:** Secure page access control guarded by `$_SESSION` authentication tokens.
- **UI Design:** Dark Glassmorphism interface styled with CSS `backdrop-filter` and Google Fonts (*Inter*).
