@echo off
echo ========================================
echo     MyAirdrop Installation Script
echo ========================================
echo.

echo [1/10] Checking PHP version...
php --version
if %errorlevel% neq 0 (
    echo ERROR: PHP not found! Please install Laragon first.
    pause
    exit /b 1
)
echo ✅ PHP found

echo.
echo [2/10] Checking Composer...
composer --version
if %errorlevel% neq 0 (
    echo ERROR: Composer not found! Please install Composer.
    pause
    exit /b 1
)
echo ✅ Composer found

echo.
echo [3/10] Installing PHP dependencies...
composer install --no-dev --optimize-autoloader
if %errorlevel% neq 0 (
    echo ERROR: Failed to install PHP dependencies!
    pause
    exit /b 1
)
echo ✅ Dependencies installed

echo.
echo [4/10] Copying environment file...
if not exist .env (
    copy .env.example .env
    echo ✅ Environment file created
) else (
    echo ⚠️  .env already exists, skipping...
)

echo.
echo [5/10] Generating application key...
php artisan key:generate --force
echo ✅ Application key generated

echo.
echo [6/10] Creating storage link...
php artisan storage:link
echo ✅ Storage link created

echo.
echo [7/10] Setting up database...
echo Please ensure MySQL is running in Laragon and create database 'myairdrop'
echo Then press any key to continue...
pause

echo.
echo [8/10] Running migrations...
php artisan migrate --force
if %errorlevel% neq 0 (
    echo ERROR: Migration failed! Please check database connection.
    pause
    exit /b 1
)
echo ✅ Database migrated

echo.
echo [9/10] Installing crypto libraries...
composer require kornrunner/secp256k1
composer require kornrunner/keccac  
composer require furqansiddiqui/bip39
composer require bitwasp/bitcoin
composer require simplito/elliptic-php
echo ✅ Crypto libraries installed

echo.
echo [10/10] Clearing caches...
php artisan config:clear
php artisan view:clear
php artisan cache:clear
echo ✅ Caches cleared

echo.
echo ========================================
echo     Installation Complete! 🚀
echo ========================================
echo.
echo Next steps:
echo 1. Add WALLET_ENCRYPTION_KEY to your .env file
echo 2. Create admin user: php artisan make:filament-user
echo 3. Start server: php artisan serve
echo.
echo Access your app at: http://127.0.0.1:8000/admin
echo.
pause
