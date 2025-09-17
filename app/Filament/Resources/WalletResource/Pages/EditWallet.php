<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Filament\Resources\WalletResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Crypt;

class EditWallet extends EditRecord
{
    protected static string $resource = WalletResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Decrypt sensitive data for editing
        if (!empty($data['private_key'])) {
            try {
                $data['private_key'] = Crypt::decryptString($data['private_key']);
            } catch (\Exception $e) {
                $data['private_key'] = ''; // If decryption fails, show empty
            }
        }

        if (!empty($data['mnemonic_phrase'])) {
            try {
                $data['mnemonic_phrase'] = Crypt::decryptString($data['mnemonic_phrase']);
            } catch (\Exception $e) {
                $data['mnemonic_phrase'] = ''; // If decryption fails, show empty
            }
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Encrypt sensitive data before saving
        if (!empty($data['private_key'])) {
            $data['private_key'] = Crypt::encryptString($data['private_key']);
        }

        if (!empty($data['mnemonic_phrase'])) {
            $data['mnemonic_phrase'] = Crypt::encryptString($data['mnemonic_phrase']);
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->label('💾 Save Changes'),
            $this->getCancelFormAction()
                ->label('❌ Cancel'),
        ];
    }

    protected function getSavedNotification(): ?\Filament\Notifications\Notification
    {
        return \Filament\Notifications\Notification::make()
            ->success()
            ->title('✅ Wallet Updated!')
            ->body("Wallet '{$this->record->name}' has been updated successfully.");
    }
}
