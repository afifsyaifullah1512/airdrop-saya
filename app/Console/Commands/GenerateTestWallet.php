<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WalletGeneratorService;
use App\Models\User;

class GenerateTestWallet extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wallet:generate-test {--type=EVM : Wallet type (EVM, SOL, ALL)} {--decrypt : Show decrypted data instead of encrypted}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a test wallet for verification';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get first user or create one for testing
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
                'pin' => bcrypt('123456')
            ]);
            $this->info('Created test user');
        }

        // Generate new wallet
        $generator = new WalletGeneratorService();
        $walletType = $this->option('type') ?? 'EVM'; // Get from command option, default EVM
        
        // Validate wallet type
        if (!in_array($walletType, ['EVM', 'SOL', 'ALL'])) {
            $this->error('Invalid wallet type. Use: EVM, SOL, or ALL');
            return 1;
        }
        
        $this->info("Generating {$walletType} wallet...");
        $wallet = $generator->generateWallet($walletType);
        
        // Prepare data based on wallet type
        $walletData = [
            'user_id' => $user->id,
            'name' => 'Test Wallet ' . date('Y-m-d H:i:s') . " ({$walletType})",
            'type' => $walletType,
            'address' => $wallet['address'],
            'private_key' => $wallet['private_key'], // Old field - will be auto-encrypted
            'mnemonic_phrase' => $wallet['mnemonic_phrase'], // Old field - will be auto-encrypted
            'mnemonic' => $wallet['mnemonic_phrase'], // New field - will be auto-encrypted via mutator
            'is_generated' => true,
        ];
        
        if ($walletType === 'EVM') {
            $walletData['evm_private_key'] = $wallet['private_key']; // Will be auto-encrypted
            $walletData['evm_address'] = $wallet['address'];
            $walletData['solana_private_key'] = null;
            $walletData['solana_address'] = null;
        } else if ($walletType === 'SOL') {
            $walletData['solana_private_key'] = $wallet['private_key']; // Will be auto-encrypted
            $walletData['solana_address'] = $wallet['address'];
            $walletData['evm_private_key'] = null;
            $walletData['evm_address'] = null;
        } else if ($walletType === 'ALL') {
            // Generate both EVM and Solana from same mnemonic
            $evmWallet = $generator->generateWalletFromMnemonic($wallet['mnemonic_phrase'], 'EVM');
            $solWallet = $generator->generateWalletFromMnemonic($wallet['mnemonic_phrase'], 'SOL');
            
            $walletData['evm_private_key'] = $evmWallet['private_key']; // Will be auto-encrypted
            $walletData['evm_address'] = $evmWallet['address'];
            $walletData['solana_private_key'] = $solWallet['private_key']; // Will be auto-encrypted
            $walletData['solana_address'] = $solWallet['address'];
            
            // For main address, use EVM as default
            $walletData['address'] = $evmWallet['address'];
            $walletData['private_key'] = $evmWallet['private_key'];
        }
        
        // Create wallet record in database
        $walletRecord = \App\Models\Wallet::create($walletData);

        // Display results (showing encrypted data by default, like in web forms)
        $this->info('=== NEW WALLET GENERATED ===');
        $this->line('Wallet ID: ' . $walletRecord->id);
        $this->line('Name: ' . $walletRecord->name);
        $this->line('Type: ' . $walletRecord->type);
        
        $this->newLine();
        $this->warn('🔐 Data Terenkripsi (seperti di web form):');
        $this->line('Mnemonic: ' . ($walletRecord->mnemonic ?: 'N/A'));
        
        if ($walletType === 'EVM' || $walletType === 'ALL') {
            $this->line('EVM Address: ' . $walletRecord->evm_address);
            $this->line('EVM Private Key: ' . ($walletRecord->evm_private_key ?: 'N/A'));
        }
        
        if ($walletType === 'SOL' || $walletType === 'ALL') {
            $this->line('Solana Address: ' . $walletRecord->solana_address);
            $this->line('Solana Private Key: ' . ($walletRecord->solana_private_key ?: 'N/A'));
        }

        $this->newLine();
        $this->info('💡 Tips: Gunakan --decrypt untuk melihat data yang readable');
        
        // Only show decrypted if explicitly requested
        if ($this->option('decrypt')) {
            $this->newLine();
            $this->warn('🔓 Data Ter-decrypt (hanya dengan --decrypt):');
            $this->line('Mnemonic: ' . ($walletRecord->getDecryptedMnemonic() ?: 'N/A'));
            
            if ($walletType === 'EVM' || $walletType === 'ALL') {
                $this->line('EVM Private Key: ' . ($walletRecord->getDecryptedEvmPrivateKey() ?: 'N/A'));
            }
            
            if ($walletType === 'SOL' || $walletType === 'ALL') {
                $this->line('Solana Private Key: ' . ($walletRecord->getDecryptedSolanaPrivateKey() ?: 'N/A'));
            }
        }

        $this->info('');
        $this->info('=== VERIFICATION STEPS ===');
        $this->line('1. Copy the mnemonic phrase above');
        $this->line('2. Import it to MetaMask using "Import using Secret Recovery Phrase"');
        $this->line('3. Check if the generated EVM address matches MetaMask');
        $this->info('');
        $this->info('=== VERIFICATION STEPS ===');
        $this->line('1. Copy the mnemonic phrase above');
        
        if ($walletType === 'EVM' || $walletType === 'ALL') {
            $this->line('2. Import it to MetaMask using "Import using Secret Recovery Phrase"');
            $this->line('3. Check if the generated EVM address matches MetaMask');
            $this->line('4. Expected EVM address: ' . $walletRecord->evm_address);
        }
        
        if ($walletType === 'SOL' || $walletType === 'ALL') {
            $this->line('2. Import it to Phantom Wallet using "Import using Secret Recovery Phrase"');
            $this->line('3. Check if the generated Solana address matches Phantom');
            $this->line('4. Expected Solana address: ' . $walletRecord->solana_address);
        }
        
        $this->info('');
        $this->info('=== UNTUK TEST JUGA ===');
        
        if ($walletType === 'EVM' || $walletType === 'ALL') {
            $this->line('- Bisa test di Ian Coleman BIP39 tool: https://iancoleman.io/bip39/');
            $this->line('- Paste mnemonic, pilih ETH - Ethereum, derivation path: m/44\'/60\'/0\'/0/0');
            $this->line('- Address harus sama dengan: ' . $walletRecord->evm_address);
        }
        
        if ($walletType === 'SOL' || $walletType === 'ALL') {
            $this->line('- Untuk Solana: pilih SOL - Solana, derivation path: m/44\'/501\'/0\'/0\'');
            if ($walletRecord->solana_address) {
                $this->line('- Address harus sama dengan: ' . $walletRecord->solana_address);
            }
        }

        return 0;
    }
}
