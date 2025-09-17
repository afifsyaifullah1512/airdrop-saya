<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            // Add new columns for multi-chain support
            $table->text('mnemonic')->nullable()->after('address');
            $table->text('evm_private_key')->nullable()->after('mnemonic');
            $table->text('solana_private_key')->nullable()->after('evm_private_key');
            $table->text('evm_address')->nullable()->after('solana_private_key');
            $table->text('solana_address')->nullable()->after('evm_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->dropColumn([
                'mnemonic',
                'evm_private_key', 
                'solana_private_key',
                'evm_address',
                'solana_address'
            ]);
        });
    }
};
