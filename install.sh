#!/bin/bash

echo "========================================"
echo "    MyAirdrop Installation Script"
echo "========================================"
echo

echo "[1/10] Checking PHP version..."
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP not found! Please install PHP 8.1 or higher."
    exit 1
fi
php --version
echo "✅ PHP found"

echo
echo "[2/10] Checking Composer..."
if ! command -v composer &> /dev/null; then
    echo "ERROR: Composer not found! Please install Composer."
    exit 1
fi
composer --version
echo "✅ Composer found"

echo
echo "[3/10] Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader
if [ $? -ne 0 ]; then
    echo "ERROR: Failed to install PHP dependencies!"
    exit 1
fi
echo "✅ Dependencies installed"

echo
echo "[4/10] Copying environment file..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✅ Environment file created"
else
    echo "⚠️  .env already exists, skipping..."
fi

echo
echo "[5/10] Generating application key..."
php artisan key:generate --force
echo "✅ Application key generated"

echo
echo "[6/10] Creating storage link..."
php artisan storage:link
echo "✅ Storage link created"

echo
echo "[7/10] Setting file permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache
echo "✅ Permissions set"

echo
echo "[8/10] Setting up database..."
echo "Please ensure MySQL is running and create database 'myairdrop'"
read -p "Press Enter to continue when ready..."

echo
echo "[9/10] Running migrations..."
php artisan migrate --force
if [ $? -ne 0 ]; then
    echo "ERROR: Migration failed! Please check database connection."
    exit 1
fi
echo "✅ Database migrated"

echo
echo "[10/10] Installing crypto libraries..."
composer require kornrunner/secp256k1
composer require kornrunner/keccac
composer require furqansiddiqui/bip39
composer require bitwasp/bitcoin
composer require simplito/elliptic-php
echo "✅ Crypto libraries installed"

echo
echo "[11/11] Clearing caches..."
php artisan config:clear
php artisan view:clear
php artisan cache:clear
echo "✅ Caches cleared"

echo
echo "========================================"
echo "    Installation Complete! 🚀"
echo "========================================"
echo
echo "Next steps:"
echo "1. Add WALLET_ENCRYPTION_KEY to your .env file"
echo "2. Create admin user: php artisan make:filament-user"
echo "3. Start server: php artisan serve"
echo
echo "Access your app at: http://127.0.0.1:8000/admin"
echo
