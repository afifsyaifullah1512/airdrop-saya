# MyAirdrop - Development Guide

## Local Development Setup

### Prerequisites
- Laragon (includes PHP 8.1+, MySQL, Apache)
- Git
- Text Editor (VS Code recommended)

### Quick Setup
1. Download and install [Laragon](https://laragon.org/download/)
2. Clone this repository to `C:\laragon\www\`
3. Run `install.bat` (Windows) or `install.sh` (Linux/Mac)
4. Follow the prompts

### Manual Setup

#### 1. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate keys
php artisan key:generate

# Add to .env:
WALLET_ENCRYPTION_KEY=base64:your_32_byte_key_here
```

#### 2. Database Setup
```sql
-- Create database
CREATE DATABASE myairdrop;
```

```bash
# Run migrations
php artisan migrate

# Seed demo data (optional)
php artisan db:seed
```

#### 3. Create Admin User
```bash
php artisan make:filament-user
```

#### 4. Install Crypto Libraries
```bash
composer require kornrunner/secp256k1
composer require kornrunner/keccac
composer require furqansiddiqui/bip39
composer require bitwasp/bitcoin
composer require simplito/elliptic-php
```

#### 5. Storage Setup
```bash
php artisan storage:link
```

#### 6. Start Development Server
```bash
php artisan serve --host=127.0.0.1 --port=8000
```

## Project Structure

```
myairdrop/
├── app/
│   ├── Filament/           # Admin interface
│   │   ├── Pages/          # Custom pages
│   │   │   ├── MyAirdropGallery.php
│   │   │   ├── Profile.php
│   │   │   └── WalletSecurity.php
│   │   ├── Resources/      # CRUD resources
│   │   │   ├── AirdropResource.php
│   │   │   ├── UserResource.php
│   │   │   └── WalletResource.php
│   │   └── Widgets/        # Dashboard widgets
│   ├── Http/Controllers/   # Web controllers
│   ├── Models/            # Eloquent models
│   │   ├── User.php
│   │   ├── Wallet.php
│   │   └── Airdrop.php
│   └── Services/          # Business logic
│       └── WalletGeneratorService.php
├── database/
│   ├── migrations/        # Database schema
│   └── seeders/          # Demo data
├── resources/
│   ├── css/              # Stylesheets
│   └── views/            # Blade templates
│       └── filament/pages/
│           └── my-airdrop-gallery.blade.php
└── storage/
    └── app/public/       # File uploads
```

## Key Features Implementation

### 1. Wallet Generation
The `WalletGeneratorService` handles:
- BIP39 mnemonic generation (24 words)
- BIP32/BIP44 key derivation
- Ethereum address generation (secp256k1 + Keccac256)
- Solana keypair generation (Ed25519)
- Encryption/decryption of sensitive data

### 2. Database Encryption
Sensitive data is encrypted using Laravel's encryption:
```php
// In Wallet model
protected $casts = [
    'private_key' => 'encrypted',
    'mnemonic_phrase' => 'encrypted',
];
```

### 3. Filament Integration
- Custom pages for gallery and wallet security
- CRUD resources for data management
- File upload handling for project images
- Dark/light theme support

### 4. Gallery Design
3-column responsive grid with:
- Fixed image dimensions (200px height)
- Status indicators with animations
- Gradient social media buttons
- Hover effects and shadows

## Development Commands

### Cache Management
```bash
# Clear all caches
php artisan optimize:clear

# Individual cache clearing
php artisan config:clear
php artisan view:clear
php artisan route:clear
php artisan cache:clear
```

### Database Operations
```bash
# Fresh migration
php artisan migrate:fresh

# Rollback migration
php artisan migrate:rollback

# Seed database
php artisan db:seed

# Create new migration
php artisan make:migration create_table_name
```

### Filament Commands
```bash
# Create new resource
php artisan make:filament-resource ModelName

# Create new page
php artisan make:filament-page PageName

# Create new widget
php artisan make:filament-widget WidgetName
```

## Testing

### Crypto Functions
```bash
php artisan tinker

# Test wallet generation
$service = new App\Services\WalletGeneratorService();
$wallet = $service->generateWallet('EVM');
dd($wallet);

# Test address validation
$service->isValidEvmAddress('0x...');
```

### Database Testing
```bash
# Test relationships
$user = User::first();
$wallets = $user->wallets;
$airdrops = $user->airdrops;
```

## Deployment Notes

### Production Environment
```env
APP_ENV=production
APP_DEBUG=false
DB_PASSWORD=secure_password
WALLET_ENCRYPTION_KEY=secure_key
```

### Optimization Commands
```bash
# Production optimization
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### File Permissions
```bash
# Linux/Mac
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Windows
icacls storage /grant Everyone:F /T
icacls bootstrap\cache /grant Everyone:F /T
```

## Security Considerations

1. **Environment Variables**: Never commit `.env` files
2. **Encryption Keys**: Use strong, unique keys for production
3. **Database**: Use strong passwords and restricted access
4. **File Uploads**: Validate file types and sizes
5. **HTTPS**: Always use SSL in production
6. **Backups**: Regular database and file backups

## Contributing

1. Fork the repository
2. Create feature branch
3. Make changes
4. Test thoroughly
5. Submit pull request

## Troubleshooting

### Common Issues

1. **Permission Errors**: Check storage and cache permissions
2. **Database Connection**: Verify credentials in `.env`
3. **Crypto Library Errors**: Ensure all required libraries are installed
4. **Memory Issues**: Increase PHP memory limit if needed

### Debug Mode
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

### Log Files
Check `storage/logs/laravel.log` for errors and debugging information.
