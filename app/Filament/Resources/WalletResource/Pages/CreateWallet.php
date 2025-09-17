<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Filament\Resources\WalletResource;
use App\Services\WalletGeneratorService;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Crypt;

class CreateWallet extends CreateRecord
{
    protected static string $resource = WalletResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Set default creation method based on query parameter
        if (request()->query('mode') === 'generate') {
            $data['creation_method'] = 'generate';
        } else if (request()->query('mode') === 'import') {
            $data['creation_method'] = 'import';
        } else {
            $data['creation_method'] = 'manual';
        }

        return $data;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        // Auto-generate wallet if creation method is 'generate'
        if (isset($data['creation_method']) && $data['creation_method'] === 'generate') {
            $generator = new WalletGeneratorService();
            
            try {
                $walletType = $data['type'] ?? 'EVM';
                $wallet = $generator->generateWallet($walletType);
                
                // Save to both old and new fields for compatibility
                $data['address'] = $wallet['address'];
                $data['private_key'] = $wallet['private_key']; // Old field
                $data['mnemonic_phrase'] = $wallet['mnemonic_phrase']; // Old field
                
                // Save to new multi-chain fields (will be auto-encrypted via mutators)
                $data['mnemonic'] = $wallet['mnemonic_phrase'];
                
                if ($walletType === 'EVM') {
                    $data['evm_private_key'] = $wallet['private_key'];
                    $data['evm_address'] = $wallet['address'];
                    $data['solana_private_key'] = null;
                    $data['solana_address'] = null;
                } else if ($walletType === 'SOL') {
                    $data['solana_private_key'] = $wallet['private_key'];
                    $data['solana_address'] = $wallet['address'];
                    $data['evm_private_key'] = null;
                    $data['evm_address'] = null;
                } else if ($walletType === 'ALL') {
                    // Generate both EVM and Solana from same mnemonic
                    $evmWallet = $generator->generateWalletFromMnemonic($wallet['mnemonic_phrase'], 'EVM');
                    $solWallet = $generator->generateWalletFromMnemonic($wallet['mnemonic_phrase'], 'SOL');
                    
                    $data['evm_private_key'] = $evmWallet['private_key'];
                    $data['evm_address'] = $evmWallet['address'];
                    $data['solana_private_key'] = $solWallet['private_key'];
                    $data['solana_address'] = $solWallet['address'];
                    
                    // For main address, use EVM as default
                    $data['address'] = $evmWallet['address'];
                    $data['private_key'] = $evmWallet['private_key'];
                }
                
                $data['is_generated'] = true;
                
                // Don't send notification here - will be handled in getCreatedNotification()
                    
            } catch (\Exception $e) {
                Notification::make()
                    ->title('Generation Failed')
                    ->body('Error: ' . $e->getMessage())
                    ->danger()
                    ->send();
                    
                throw $e;
            }
        }
        
        // Import wallet if creation method is 'import'
        else if (isset($data['creation_method']) && $data['creation_method'] === 'import') {
            $generator = new WalletGeneratorService();
            
            try {
                $importData = trim($data['import_data']);
                $walletType = $data['type'] ?? 'EVM';
                
                $wallet = $generator->importWallet($importData, $walletType);
                
                $data['address'] = $wallet['address'];
                $data['private_key'] = $wallet['private_key'];
                $data['mnemonic_phrase'] = $wallet['mnemonic_phrase'] ?? null;
                $data['is_generated'] = false;
                
                // Don't send notification here - will be handled in getCreatedNotification()
                    
            } catch (\Exception $e) {
                Notification::make()
                    ->title('Import Failed')
                    ->body('Error: ' . $e->getMessage())
                    ->danger()
                    ->send();
                    
                throw $e;
            }
        }

        // Remove creation_method and import_data as they're not database fields
        unset($data['creation_method'], $data['import_data']);

        // Encrypt sensitive data if provided
        if (!empty($data['private_key'])) {
            $data['private_key'] = Crypt::encryptString($data['private_key']);
        }

        if (!empty($data['mnemonic_phrase'])) {
            $data['mnemonic_phrase'] = Crypt::encryptString($data['mnemonic_phrase']);
        }
        
        // Encrypt new multi-chain fields
        if (!empty($data['mnemonic'])) {
            $data['mnemonic'] = Crypt::encryptString($data['mnemonic']);
        }
        
        if (!empty($data['evm_private_key'])) {
            $data['evm_private_key'] = Crypt::encryptString($data['evm_private_key']);
        }
        
        if (!empty($data['solana_private_key'])) {
            $data['solana_private_key'] = Crypt::encryptString($data['solana_private_key']);
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreateAnotherFormAction(): \Filament\Actions\Action
    {
        return parent::getCreateAnotherFormAction()
            ->hidden(); // Hide "Create Another" button untuk clean UX
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('💾 Create Wallet'),
            $this->getCancelFormAction()
                ->label('❌ Cancel'),
        ];
    }

    protected function getCreatedNotification(): ?\Filament\Notifications\Notification
    {
        $record = $this->record;
        
        if ($record->is_generated) {
            return Notification::make()
                ->success()
                ->title('🎉 New Wallet Generated Successfully!')
                ->body("Your new {$record->type} wallet '{$record->name}' has been created with full security features. Use the 🔐 Security Info button to view your private key and mnemonic phrase.")
                ->duration(8000);
        } else {
            return Notification::make()
                ->success()
                ->title('✅ Wallet Added Successfully!')
                ->body("Wallet '{$record->name}' has been added to your portfolio. Use the 🔐 Security Info button to view security details.")
                ->duration(5000);
        }
    }
}
