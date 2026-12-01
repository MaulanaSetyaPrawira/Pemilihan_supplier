@echo off
title SPK Pemilihan Supplier Rumah Cue (TOPSIS)
color 0F

set "PHP_EXE=C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe"
set "MYSQL_EXE=C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe"
set "MYSQL_INI=C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini"
set "APP_DIR=C:\Skripsi_maul\app"

echo ========================================================
echo   SPK PEMILIHAN SUPPLIER RUMAH CUE (METODE TOPSIS)
echo ========================================================
echo.

if not exist "%PHP_EXE%" (
    echo [ERROR] PHP 8.3 tidak ditemukan di: %PHP_EXE%
    pause
    exit /b 1
)

if not exist "%APP_DIR%\artisan" (
    echo [ERROR] Folder aplikasi Laravel tidak ditemukan di: %APP_DIR%
    pause
    exit /b 1
)

:: Cek apakah MySQL sudah berjalan di port 3306
netstat -ano | findstr ":3306 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [1/3] Menjalankan layanan MySQL Laragon...
    if exist "%MYSQL_EXE%" (
        start /B "" "%MYSQL_EXE%" --defaults-file="%MYSQL_INI%" >nul 2>&1
        timeout /t 3 /nobreak >nul
    ) else (
        echo [PERINGATAN] mysqld.exe tidak ditemukan. Pastikan MySQL Laragon/XAMPP sudah aktif.
    )
) else (
    echo [1/3] Layanan MySQL sudah aktif.
)

echo [2/3] Membuka browser ke http://127.0.0.1:8000 ...
start "" cmd /c "timeout /t 2 /nobreak >nul && start http://127.0.0.1:8000"

echo [3/3] Menjalankan server Laravel...
echo.
echo --------------------------------------------------------
echo   URL Aplikasi : http://127.0.0.1:8000
echo   Akun Pemilik : pemilik@rumahcue.id  ^| Pass: password123
echo   Akun Admin   : admin@rumahcue.id    ^| Pass: password123
echo --------------------------------------------------------
echo   Tekan Ctrl+C untuk menghentikan server.
echo.

cd /d "%APP_DIR%"
"%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000
pause
