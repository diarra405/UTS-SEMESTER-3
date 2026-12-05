@echo off
cd /d "%~dp0"

set "PHP_EXE=C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe"

if not exist "%PHP_EXE%" (
    echo PHP 8.1 tidak ditemukan di:
    echo   %PHP_EXE%
    echo.
    echo Jalankan lewat Terminal Laragon, lalu ketik: php artisan serve
    pause
    exit /b 1
)

echo Menjalankan Portal Biodata Mahasiswa...
echo Buka http://127.0.0.1:8000 di browser.
echo Tekan Ctrl+C untuk menghentikan server.
echo.

"%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000
pause
