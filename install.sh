#!/bin/bash

# Laravel Crypto Airdrop Platform - Auto Installer
# Colors for better output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}"
echo "==============================================="
echo "   LARAVEL CRYPTO AIRDROP PLATFORM INSTALLER"
echo "==============================================="
echo -e "${NC}"

# Check if PHP is installed
echo -e "${YELLOW}[1/8] Checking PHP...${NC}"
if ! command -v php &> /dev/null; then
    echo -e "${RED}ERROR: PHP is not installed!${NC}"
    exit 1
fi
echo -e "${GREEN}✅ PHP found${NC}"

# Check if Composer is installed
echo -e "${YELLOW}[2/8] Checking Composer...${NC}"
if ! command -v composer &> /dev/null; then
    echo -e "${RED}ERROR: Composer is not installed!${NC}"
    exit 1
fi
echo -e "${GREEN}✅ Composer found${NC}"

# Install dependencies
echo -e "${YELLOW}[3/8] Installing PHP dependencies...${NC}"
composer install --no-dev --optimize-autoloader
if [ $? -ne 0 ]; then
    echo -e "${RED}ERROR: Failed to install dependencies!${NC}"
    exit 1
fi
echo -e "${GREEN}✅ Dependencies installed${NC}"

# Setup environment
echo -e "${YELLOW}[4/8] Setting up environment...${NC}"
if [ ! -f .env ]; then
    cp .env.example .env
    echo -e "${GREEN}✅ Environment file created${NC}"
else
    echo -e "${YELLOW}⚠️  .env already exists, skipping...${NC}"
fi

# Generate application key
echo -e "${YELLOW}[5/8] Generating application key...${NC}"
php artisan key:generate --force
echo -e "${GREEN}✅ Application key generated${NC}"

# Run migrations
echo -e "${YELLOW}[6/8] Running database migrations...${NC}"
echo -e "${BLUE}Please ensure database is ready (MySQL running + database created)${NC}"
read -p "Press Enter to continue..."
php artisan migrate --force
if [ $? -ne 0 ]; then
    echo -e "${RED}ERROR: Migration failed! Please check database connection.${NC}"
    exit 1
fi
echo -e "${GREEN}✅ Database migrated${NC}"

# Create admin user
echo -e "${YELLOW}[7/8] Creating admin user...${NC}"
echo -e "${BLUE}Creating default admin account...${NC}"
php artisan make:filament-user --name="Admin" --email="admin@airdrop.local" --password="admin123"
echo -e "${GREEN}✅ Admin user created${NC}"

# Optimize application
echo -e "${YELLOW}[8/8] Optimizing application...${NC}"
php artisan storage:link
chmod -R 755 storage
chmod -R 755 bootstrap/cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo -e "${GREEN}✅ Application optimized${NC}"

echo -e "${BLUE}"
echo "==============================================="
echo "           INSTALLATION COMPLETED! 🚀"
echo "==============================================="
echo -e "${NC}"
echo
echo -e "${GREEN}🔐 Default Admin Login:${NC}"
echo -e "   Email    : ${YELLOW}admin@airdrop.local${NC}"
echo -e "   Password : ${YELLOW}admin123${NC}"
echo
echo -e "${GREEN}🌐 Access URLs:${NC}"
echo -e "   Local    : ${BLUE}http://localhost/airdrop-saya/public${NC}"
echo -e "   Artisan  : ${BLUE}php artisan serve${NC} (then http://127.0.0.1:8000)"
echo -e "   ${YELLOW}(Auto-redirects to /admin)${NC}"
echo
echo -e "${RED}⚠️  SECURITY: Change admin password after first login!${NC}"
echo
