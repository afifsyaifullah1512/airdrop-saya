<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Airdrop extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'project_name',
        'description',
        'project_image',
        'twitter_link',
        'discord_link',
        'telegram_link',
        'website_link',
        'status',
        'start_date',
        'end_date',
        'expected_reward',
        'reward_token',
        'requirements',
        'tasks_completed',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'expected_reward' => 'decimal:8',
    ];

    /**
     * Get the user that owns the airdrop.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the wallet associated with the airdrop.
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Get status options.
     */
    public static function getStatusOptions(): array
    {
        return [
            'active' => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'pending' => 'Pending',
        ];
    }

    /**
     * Get status label with color.
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'active' => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'pending' => 'Pending',
            default => $this->status,
        };
    }

    /**
     * Get status color for UI.
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'active' => 'success',
            'completed' => 'primary',
            'cancelled' => 'danger',
            'pending' => 'warning',
            default => 'secondary',
        };
    }


}
