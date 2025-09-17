<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Http\Request;

class WalletSecurity extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    
    protected static bool $shouldRegisterNavigation = false; // Hide from navigation

    protected static string $view = 'filament.pages.wallet-security';

    public ?array $walletData = null;

    public function mount(): void
    {
        // Get wallet security data from session
        $this->walletData = session('wallet_security_data');
        
        // Clear session data for security
        session()->forget('wallet_security_data');
        
        // Redirect back if no data
        if (!$this->walletData) {
            $this->redirect(route('filament.admin.resources.wallets.index'));
        }
    }

    public function copyToClipboard(string $text): void
    {
        // This will be handled by JavaScript
        $this->dispatch('copy-to-clipboard', $text);
    }

    public function getTitle(): string
    {
        return 'Wallet Security Information';
    }
}
