<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'pin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'pin',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get all airdrops for the user.
     */
    public function airdrops(): HasMany
    {
        return $this->hasMany(Airdrop::class);
    }

    /**
     * Get all wallets for the user.
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    /**
     * Check if user has set a PIN.
     */
    public function hasPin(): bool
    {
        return !empty($this->pin);
    }

    /**
     * Verify PIN.
     */
    public function verifyPin(string $pin): bool
    {
        return hash('sha256', $pin) === $this->pin;
    }

    /**
     * Set PIN (hashed).
     */
    public function setPin(string $pin): void
    {
        $this->pin = hash('sha256', $pin);
        $this->save();
    }
}
