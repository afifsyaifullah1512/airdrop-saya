<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Services\WalletGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class WalletSecurityController extends Controller
{
    public function show($id)
    {
        // Check if user has verified their PIN for this wallet
        $verifiedWalletId = session('wallet_security_verified');
        if ($verifiedWalletId != $id) {
            return redirect()->route('filament.admin.resources.wallets.index')
                ->with('error', 'PIN verification required.');
        }

        // Get the wallet
        $wallet = Wallet::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Decrypt sensitive information
        $privateKey = $wallet->private_key ? Crypt::decryptString($wallet->private_key) : null;
        $mnemonic = $wallet->mnemonic_phrase ? Crypt::decryptString($wallet->mnemonic_phrase) : null;

        // For Solana wallets, ensure private key is in Base58 format
        if ($wallet->type === 'SOL' && $privateKey) {
            // Check if private key is in JSON array format (old format)
            if (str_starts_with($privateKey, '[') && str_ends_with($privateKey, ']')) {
                try {
                    $walletService = new WalletGeneratorService();
                    $privateKey = $walletService->convertJsonArrayToBase58($privateKey);
                    
                    // Update database with new Base58 format
                    $wallet->update(['private_key' => Crypt::encryptString($privateKey)]);
                } catch (\Exception $e) {
                    // If conversion fails, keep original
                    // Log error if needed
                }
            }
        }

        // Clear the session verification (one-time use)
        session()->forget('wallet_security_verified');

        return view('wallet-security', compact('wallet', 'privateKey', 'mnemonic'));
    }
}
