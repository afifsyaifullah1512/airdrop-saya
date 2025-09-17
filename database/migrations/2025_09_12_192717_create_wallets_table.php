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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama wallet yang user berikan
            $table->enum('type', ['EVM', 'SOL', 'ALL']); // Jenis wallet
            $table->string('address'); // Alamat wallet
            $table->text('private_key')->nullable(); // Encrypted private key
            $table->text('mnemonic_phrase')->nullable(); // Encrypted mnemonic phrase
            $table->boolean('is_generated')->default(false); // Apakah wallet ini di-generate aplikasi
            $table->text('notes')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
