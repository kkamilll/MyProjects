@echo off
cd /d "%~dp0"
echo ========================================================
echo   Uruchamianie Systemu Logowania Pracownikow (PHP)
echo   Adres: http://localhost:8000/login.php
echo ========================================================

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

echo [BLAD] Nie znaleziono interpretera PHP. Zainstaluj PHP lub XAMPP.
pause

:end
