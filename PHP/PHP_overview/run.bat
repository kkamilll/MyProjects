@echo off
cd /d "%~dp0"
echo Uruchamiam lokalny serwer PHP: http://localhost:8000/index.php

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
