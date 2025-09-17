@echo off
title Laravel Crypto Airdrop Platform - Auto Installer
color 0A

echo.
echo ===============================================
echo   LARAVEL CRYPTO AIRDROP PLATFORM INSTALLER
echo ===============================================
echo.

echo [1/8] Checking PHP version...
php --version
if %errorlevel% neq 0 (
    echo ERROR: PHP not found! Please install Laragon first.
    pause
    exit /b 1
)
echo ✅ PHP found

echo.
echo [2/8] Checking Composer...
composer --version
if %errorlevel% neq 0 (
    echo ERROR: Composer not found! Please install Composer.
    pause
    exit /b 1
)
echo ✅ Composer found

echo.
echo [3/8] Installing PHP dependencies...
composer install --no-dev --optimize-autoloader
if %errorlevel% neq 0 (
    echo ERROR: Failed to install PHP dependencies!
    pause
    exit /b 1
)
echo ✅ Dependencies installed

echo.
echo [4/8] Setting up environment...
if not exist .env (
    copy .env.example .env
    echo ✅ Environment file created
) else (
    echo ⚠️  .env already exists, skipping...
)

echo.
echo [5/8] Generating application key...
php artisan key:generate --force
echo ✅ Application key generated

echo.
echo [6/8] Running database migrations...
echo Please ensure database is ready (MySQL running + database created)
echo Press any key to continue...
pause
php artisan migrate --force
if %errorlevel% neq 0 (
    echo ERROR: Migration failed! Please check database connection.
    pause
    exit /b 1
)
echo ✅ Database migrated

echo.
echo [7/8] Creating admin user...
echo Creating default admin account...
call php artisan make:filament-user --name="Admin" --email="admin@airdrop.local" --password="admin123"
echo ✅ Admin user created

echo.
echo [8/8] Optimizing application...
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo ✅ Application optimized

echo.
echo ===============================================
echo           INSTALLATION COMPLETED! 🚀
echo ===============================================
echo.
echo 🔐 Default Admin Login:
echo    Email    : admin@airdrop.local  
echo    Password : admin123
echo.
echo 🌐 Access URLs:
echo    Local    : http://localhost/airdrop-saya/public
echo    Artisan  : php artisan serve (then http://127.0.0.1:8000)
echo    (Auto-redirects to /admin)
echo.
echo ⚠️  SECURITY: Change admin password after first login!
echo.
pause
