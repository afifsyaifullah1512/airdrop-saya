<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'address',
        'private_key',
        'mnemonic_phrase',
        'mnemonic',
        'evm_private_key',
        'solana_private_key',
        'evm_address',
        'solana_address',
        'is_generated',
        'notes',
    ];

    protected $casts = [
        'is_generated' => 'boolean',
    ];

    // Remove automatic accessors - data will stay encrypted in forms
    // Only decrypt when explicitly requested via methods

    /**
     * Get the user that owns the wallet.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all airdrops using this wallet.
     */
    public function airdrops(): HasMany
    {
        return $this->hasMany(Airdrop::class);
    }

    /**
     * Get decrypted private key (legacy method - kept for compatibility).
     */
    public function getDecryptedPrivateKey(): ?string
    {
        return $this->private_key ? Crypt::decryptString($this->private_key) : null;
    }

    /**
     * Set encrypted private key (legacy method).
     */
    public function setPrivateKey(string $privateKey): void
    {
        $this->private_key = Crypt::encryptString($privateKey);
    }

    /**
     * Get decrypted mnemonic phrase.
     */
    public function getDecryptedMnemonicPhrase(): ?string
    {
        return $this->mnemonic_phrase ? Crypt::decryptString($this->mnemonic_phrase) : null;
    }

    /**
     * Set encrypted mnemonic phrase.
     */
    public function setMnemonicPhraseAttribute($value)
    {
        if (!$value) {
            $this->attributes['mnemonic_phrase'] = null;
            return;
        }
        
        $this->attributes['mnemonic_phrase'] = Crypt::encryptString($value);
    }

    /**
     * Set encrypted mnemonic.
     */
    public function setMnemonicAttribute($value)
    {
        if (!$value) {
            $this->attributes['mnemonic'] = null;
            return;
        }
        
        $this->attributes['mnemonic'] = Crypt::encryptString($value);
    }

    /**
     * Set encrypted EVM private key.
     */
    public function setEvmPrivateKeyAttribute($value)
    {
        if (!$value) {
            $this->attributes['evm_private_key'] = null;
            return;
        }
        
        $this->attributes['evm_private_key'] = Crypt::encryptString($value);
    }

    /**
     * Set encrypted Solana private key.
     */
    public function setSolanaPrivateKeyAttribute($value)
    {
        if (!$value) {
            $this->attributes['solana_private_key'] = null;
            return;
        }
        
        $this->attributes['solana_private_key'] = Crypt::encryptString($value);
    }

    /**
     * Get decrypted mnemonic (new field).
     */
    public function getDecryptedMnemonic(): ?string
    {
        if (!$this->mnemonic) return null;
        
        try {
            return Crypt::decryptString($this->mnemonic);
        } catch (\Exception $e) {
            // If not encrypted, return as is
            return $this->mnemonic;
        }
    }

    /**
     * Get decrypted EVM private key.
     */
    public function getDecryptedEvmPrivateKey(): ?string
    {
        if (!$this->evm_private_key) return null;
        
        try {
            return Crypt::decryptString($this->evm_private_key);
        } catch (\Exception $e) {
            // If not encrypted, return as is
            return $this->evm_private_key;
        }
    }

    /**
     * Get decrypted Solana private key.
     */
    public function getDecryptedSolanaPrivateKey(): ?string
    {
        if (!$this->solana_private_key) return null;
        
        try {
            return Crypt::decryptString($this->solana_private_key);
        } catch (\Exception $e) {
            // If not encrypted, return as is
            return $this->solana_private_key;
        }
    }

    /**
     * Get wallet type options.
     */
    public static function getTypeOptions(): array
    {
        return [
            'EVM' => 'Ethereum Virtual Machine (ETH, BSC, Polygon, etc.)',
            'SOL' => 'Solana',
            'ALL' => 'Multi-Chain (Support All)',
        ];
    }

    /**
     * Get wallet type label.
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            'EVM' => 'Ethereum Virtual Machine',
            'SOL' => 'Solana',
            'ALL' => 'Multi-Chain',
            default => $this->type,
        };
    }
}
