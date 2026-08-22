# 🗄️ Database Schemas — Visitor Counter & Registration

This directory contains MySQL database dump files and initialization scripts:

- **`init-db.sql`**: Consolidated startup script for Docker container initialization (creates `licznik` and `test` databases with tables).
- **`licznik.sql`**: Schema and `polaczenia` table (records unique visitor IP addresses).
- **`test.sql`**: Schema and `dane` table (records user registration submissions).

### How to Import in phpMyAdmin
1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Create database `licznik` and import `licznik.sql`.
3. Create database `test` and import `test.sql`.
