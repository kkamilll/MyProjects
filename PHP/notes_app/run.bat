@echo off
cd /d "%~dp0"
echo ===================================================
echo   Notes App (PHP + MySQL CRUD)
echo   Upewnij sie, ze MySQL w XAMPP jest wlaczony!
echo   Baza 'notes_db' powinna byc zaimportowana (init.sql).
echo   Adres: http://localhost:8000/login.php
echo ===================================================

where php >nul 2>nul
if %errorlevel% equ 0 (
    start http://localhost:8000/login.php
    php -S localhost:8000
    goto end
)

if exist "C:\xampp\php\php.exe" (
    start http://localhost:8000/login.php
    "C:\xampp\php\php.exe" -S localhost:8000
    goto end
)

echo [BLAD] Nie znaleziono interpretera PHP w systemie ani w C:\xampp\php\php.exe
echo Zainstaluj PHP lub pakiet XAMPP.
pause

:end
