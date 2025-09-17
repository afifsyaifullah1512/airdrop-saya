# 🚀 MyAirdrop - Crypto Wallet & Airdrop Management System

![Laravel](https://img.shields.io/badge/Laravel-10.x-red?style=flat-square&logo=laravel)
![Filament](https://img.shields.io/badge/Filament-3.0-orange?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue?style=flat-square&logo=php)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

A comprehensive crypto wallet management and airdrop tracking system built with Laravel 10 and Filament 3.0. Features real cryptographic security with proper BIP39/BIP32/BIP44 implementation for Ethereum and Solana wallets.

## ✨ Features

### 🔐 Crypto Wallet Management
- **Real Cryptographic Security** - Proper secp256k1 + Keccac256 for Ethereum
- **Multi-Chain Support** - Ethereum (EVM) and Solana wallets
- **BIP39/BIP32/BIP44 Standard** - Industry-standard wallet derivation
- **Encrypted Storage** - Private keys and mnemonics securely encrypted
- **Import/Export** - Support for MetaMask, Phantom wallet formats
- **Mnemonic Generation** - 24-word BIP39 seed phrases

### 📊 Airdrop Tracking
- **Project Gallery** - Beautiful 3-column responsive design
- **Status Management** - Active, Pending, Completed tracking
- **Social Links** - Website, Discord, Twitter integration
- **File Uploads** - Project images and documentation
- **Dark/Light Theme** - Adaptive UI design

### 🛡️ Security Features
- **Encrypted Database** - All sensitive data encrypted at rest
- **Secure Key Derivation** - PBKDF2 with proper salt
- **Real Crypto Libraries** - kornrunner/secp256k1, elliptic-php
- **MetaMask Compatible** - 100% compatible address generation

## 🎯 Screenshots

### Airdrop Gallery
![Airdrop Gallery](https://via.placeholder.com/800x400/1f2937/ffffff?text=Professional+3-Column+Airdrop+Gallery)

### Wallet Security
![Wallet Security](https://via.placeholder.com/800x400/1f2937/ffffff?text=Encrypted+Wallet+Management)

## 🚀 Quick Start

### One-Click Installation 🎯

**Windows (Laragon):**
```cmd
# 1. Download repository to C:\laragon\www\airdrop-saya
# 2. Right-click install.bat -> Run as Administrator  
# 3. Done! Access http://localhost/airdrop-saya/public
```

**Linux/Mac:**
```bash
# 1. Clone repository
# 2. chmod +x install.sh && ./install.sh
# 3. Done! Access http://localhost/airdrop-saya/public
```

**Default Admin Login:**
- Email: `admin@airdrop.local`
- Password: `admin123`  
- **⚠️ Change password after first login!**

---

### Manual Installation (If needed)

### Prerequisites
- Windows 10/11
- 4GB+ RAM
- 2GB+ free disk space

### Step 1: Download & Install Laragon
1. Download Laragon from [https://laragon.org/download/](https://laragon.org/download/)
2. Install Laragon Full version (includes PHP 8.1+, MySQL, Apache)
3. Start Laragon and verify installation

### Step 2: Clone Repository
```bash
# Open Laragon Terminal (Right-click Laragon -> Terminal)
cd C:\laragon\www
git clone https://github.com/afifsyaifullah1512/airdrop-saya.git
cd airdrop-saya
```

### Step 3: Install Dependencies
```bash
# Install PHP dependencies (crypto libraries included)
composer install --no-dev --optimize-autoloader
```

### Step 4: Environment Setup
```bash
# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### Step 5: Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myairdrop
DB_USERNAME=root
DB_PASSWORD=

# Add wallet encryption key (IMPORTANT!)
# Generate with: php -r "echo 'WALLET_ENCRYPTION_KEY=base64:' . base64_encode(random_bytes(32)) . PHP_EOL;"
WALLET_ENCRYPTION_KEY=base64:YourSecure32ByteRandomKeyGeneratedAbove==
```

### Step 6: Create Database
```bash
# Open MySQL in Laragon or use phpMyAdmin
# Create database: myairdrop

# Or via command line:
mysql -u root -p
CREATE DATABASE myairdrop;
```

### Step 7: Run Migrations
```bash
# Run database migrations
php artisan migrate

# Seed demo data (optional)
php artisan db:seed
```

### Step 8: Install Crypto Libraries
```bash
# Install required cryptographic libraries
composer require kornrunner/secp256k1
composer require kornrunner/keccac
composer require furqansiddiqui/bip39
composer require bitwasp/bitcoin
composer require simplito/elliptic-php
```

### Step 9: Configure Storage
```bash
# Create storage link
php artisan storage:link

# Set permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### Step 10: Build Assets (if modified)
```bash
# Compile assets
npm run build
# or for development
npm run dev
```

### Step 11: Launch Application
```bash
# Start Laravel server
php artisan serve --host=127.0.0.1 --port=8000

# Or use Laragon's Auto Virtual Host
# Access via: http://myairdrop.test
```

## 🔧 Configuration

### Filament Admin Setup
```bash
# Create admin user
php artisan make:filament-user

# Follow prompts to create your admin account
```

### Crypto Libraries Verification
```bash
# Test crypto functionality
php artisan tinker

# Test wallet generation
$service = new App\Services\WalletGeneratorService();
$wallet = $service->generateWallet('EVM');
dd($wallet);
```

## 📁 Project Structure

```
myairdrop/
├── app/
│   ├── Filament/           # Filament admin panels
│   │   ├── Pages/          # Custom pages (Gallery, Profile, WalletSecurity)
│   │   ├── Resources/      # CRUD resources
│   │   └── Widgets/        # Dashboard widgets
│   ├── Http/Controllers/   # Controllers
│   ├── Models/            # Eloquent models (User, Wallet, Airdrop)
│   └── Services/          # Business logic (WalletGeneratorService)
├── database/
│   ├── migrations/        # Database schema
│   └── seeders/          # Demo data
├── resources/
│   ├── css/              # Stylesheets
│   └── views/            # Blade templates
└── storage/
    └── app/public/       # Uploaded files
```

## 🔐 Security Best Practices

### Environment Variables for Local Development
```env
# Required for wallet encryption
WALLET_ENCRYPTION_KEY=base64:your_32_byte_key_here

# Database (Laragon defaults)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myairdrop
DB_USERNAME=root
DB_PASSWORD=

# App settings for local development
APP_KEY=base64:your_app_key_here
APP_DEBUG=true
APP_ENV=local
APP_URL=http://127.0.0.1:8000
```

### File Permissions (Windows with Laragon)
```bash
# Windows - Set storage permissions (in PowerShell as Administrator)
icacls storage /grant Everyone:F /T
icacls bootstrap\cache /grant Everyone:F /T

# Or just ignore permission warnings in local development
# Laragon usually handles permissions automatically
```

## 🚀 Local Development

### For Local Development with Laragon
```bash
# Start Laravel server
php artisan serve --host=127.0.0.1 --port=8000

# Or use Laragon's Auto Virtual Host
# Just rename folder to match your desired URL
# Example: rename to 'myairdrop' → access via http://myairdrop.test
```

### Performance Optimization for Local
```bash
# Clear all caches during development
php artisan optimize:clear

# For faster development (optional)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

## 🔍 API Documentation

### Wallet Generation
```php
use App\Services\WalletGeneratorService;

$service = new WalletGeneratorService();

// Generate new wallet
$wallet = $service->generateWallet('EVM'); // or 'SOL'

// Import existing wallet
$imported = $service->importWallet($privateKeyOrMnemonic, 'EVM');

// Convert Solana JSON to Base58
$base58Key = $service->convertJsonArrayToBase58($jsonString);
```

### Models
```php
// Create user wallet
$wallet = Wallet::create([
    'user_id' => auth()->id(),
    'name' => 'My Wallet',
    'address' => $walletData['address'],
    'type' => 'EVM',
    'private_key' => $walletData['private_key'], // Auto-encrypted
    'mnemonic_phrase' => $walletData['mnemonic_phrase'] // Auto-encrypted
]);

// Create airdrop project
$airdrop = Airdrop::create([
    'user_id' => auth()->id(),
    'wallet_id' => $wallet->id,
    'project_name' => 'Project Name',
    'description' => 'Project description',
    'status' => 'active',
    'website_link' => 'https://project.com',
    'discord_link' => 'https://discord.gg/project',
    'twitter_link' => 'https://twitter.com/project'
]);
```

## 🛠️ Troubleshooting

### Common Issues

#### 1. Crypto Library Errors
```bash
# If secp256k1 extension missing
# Install from: https://github.com/Bit-Wasp/secp256k1-php

# For Windows with Laragon:
# Download php_secp256k1.dll to php/ext/
# Add to php.ini: extension=secp256k1
```

#### 2. Storage Permission Errors (Windows)
```bash
# Usually not needed with Laragon, but if you get permission errors:
icacls storage /grant Everyone:F /T
icacls bootstrap\cache /grant Everyone:F /T

# Or just run Laravel as Administrator once to fix permissions
```

#### 3. Database Connection Issues (Laragon)
```bash
# Check if MySQL is running in Laragon
# Right-click Laragon tray → MySQL → Start

# Default Laragon MySQL credentials:
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myairdrop
DB_USERNAME=root
DB_PASSWORD=          # Usually empty for Laragon

# Create database via phpMyAdmin or Laragon Terminal:
mysql -u root -p
CREATE DATABASE myairdrop;
```

#### 4. Encryption Key Issues
```bash
# Generate new encryption key
php artisan key:generate

# Generate wallet encryption key
php artisan tinker
echo base64_encode(random_bytes(32));
```

### Performance Optimization
```bash
# Clear all caches
php artisan optimize:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

## 📋 Requirements

### System Requirements
- PHP 8.1 or higher
- MySQL 5.7+ / PostgreSQL 9.6+ / SQLite 3.8.8+
- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- GD PHP Extension

### PHP Extensions
```ini
extension=openssl
extension=pdo_mysql
extension=mbstring
extension=tokenizer
extension=xml
extension=gd
extension=curl
extension=fileinfo
extension=sodium
```

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

### Development Setup
```bash
# Clone for development
git clone https://github.com/yourusername/myairdrop.git
cd myairdrop

# Install dev dependencies
composer install
npm install

# Run in development mode
npm run dev
php artisan serve
```

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework
- [Filament](https://filamentphp.com) - Admin Panel Framework
- [kornrunner/secp256k1](https://github.com/kornrunner/secp256k1) - Secp256k1 PHP Implementation
- [kornrunner/keccac](https://github.com/kornrunner/keccac) - Keccac Hashing
- [BitWasp/bitcoin](https://github.com/Bit-Wasp/bitcoin-php) - Bitcoin Library
- [simplito/elliptic-php](https://github.com/simplito/elliptic-php) - Elliptic Curve Cryptography

## 📞 Support

- 📧 Email: your-email@domain.com
- 💬 Discord: [Join our server](https://discord.gg/yourserver)
- 🐛 Issues: [GitHub Issues](https://github.com/yourusername/myairdrop/issues)
- 📖 Wiki: [Documentation](https://github.com/yourusername/myairdrop/wiki)

---

**⭐ Star this repo if it helped you!**

Made with ❤️ for the crypto community
