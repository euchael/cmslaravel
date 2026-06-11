@echo off
echo ================================================
echo    Sneat Laravel 12 - Setup Script
echo ================================================
echo.

REM Cek apakah PHP tersedia
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP tidak ditemukan!
    echo Silakan install Laragon terlebih dahulu dari: https://laragon.org/download/
    pause
    exit /b 1
)

REM Cek apakah Composer tersedia
composer -V >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Composer tidak ditemukan!
    echo Silakan install Composer dari: https://getcomposer.org/download/
    pause
    exit /b 1
)

echo [1/5] Menginstall dependencies Composer...
composer install
if %errorlevel% neq 0 ( echo [ERROR] Composer install gagal! & pause & exit /b 1 )

echo.
echo [2/5] Menyalin .env.example ke .env...
if not exist .env copy .env.example .env

echo.
echo [3/5] Generate APP_KEY...
php artisan key:generate

echo.
echo [4/5] Membuat database dan menjalankan migrasi...
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate --seed

echo.
echo [5/5] Membuat symlink storage...
php artisan storage:link

echo.
echo ================================================
echo    Setup selesai!
echo    Jalankan: php artisan serve
echo    Buka browser: http://localhost:8000
echo ================================================
echo.
pause
