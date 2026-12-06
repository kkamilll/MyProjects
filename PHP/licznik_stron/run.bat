@echo off
cd /d "%~dp0"
echo ===================================================
echo   Licznik Odwiedzin i Rejestracja (PHP + MySQL)
echo   Upewnij sie, ze MySQL w XAMPP jest wlaczony!
echo   Bazy 'licznik' i 'test' powinny byc zaimportowane.
echo   Adres: http://localhost:8000/index.php
echo ===================================================

where php >nul 2>nul
if %errorlevel% equ 0 (
    start http://localhost:8000/index.php
    php -S localhost:8000
    goto end
)

if exist "C:\xampp\php\php.exe" (
    start http://localhost:8000/index.php
    "C:\xampp\php\php.exe" -S localhost:8000
    goto end
)

echo [BLAD] Nie znaleziono interpretera PHP w systemie ani w C:\xampp\php\php.exe
echo Zainstaluj PHP lub pakiet XAMPP.
pause

:end
