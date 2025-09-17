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
        Schema::create('airdrops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('wallet_id')->nullable()->constrained()->onDelete('set null');
            $table->string('project_name'); // Nama project airdrop
            $table->text('description')->nullable(); // Deskripsi project
            $table->string('project_image')->nullable(); // Path ke gambar project
            $table->string('twitter_link')->nullable(); // Link Twitter
            $table->string('discord_link')->nullable(); // Link Discord
            $table->string('telegram_link')->nullable(); // Link Telegram
            $table->string('website_link')->nullable(); // Link Website
            $table->enum('status', ['active', 'completed', 'cancelled', 'pending'])->default('active');
            $table->date('start_date')->nullable(); // Tanggal mulai airdrop
            $table->date('end_date')->nullable(); // Tanggal berakhir airdrop
            $table->decimal('expected_reward', 15, 8)->nullable(); // Expected reward
            $table->string('reward_token')->nullable(); // Token yang akan diterima
            $table->text('requirements')->nullable(); // Requirements untuk join airdrop
            $table->text('tasks_completed')->nullable(); // Tasks yang sudah dikerjakan
            $table->text('notes')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airdrops');
    }
};
