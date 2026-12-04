@echo off
setlocal
cd /d "%~dp0"

if not exist "C:\xampp\php\php.exe" (
    echo PHP XAMPP tidak ditemukan di C:\xampp\php\php.exe.
    echo Periksa lokasi instalasi XAMPP Anda.
    exit /b 1
)

set "APP_BASE_URL=http://localhost:8001"
"C:\xampp\php\php.exe" -S localhost:8001 admin-router.php

endlocal
