@echo off
cd /d "%~dp0"
echo Uruchamiam lokalny serwer PHP (XAMPP) na http://localhost:8000/index.php...
start http://localhost:8000/index.php
C:\xampp\php\php.exe -S localhost:8000
