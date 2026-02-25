<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the wallets table. Each wallet belongs to a user
     * and maintains a running balance derived from its transactions.
     */
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')             // Owner of the wallet
                  ->constrained()
                  ->onDelete('cascade');              // Remove wallets when user is deleted
            $table->string('name');                  // Wallet name (e.g. "Cash", "Bank")
            $table->decimal('balance', 15, 2)        // Current balance (calculated from transactions)
                  ->default(0.00);
            $table->timestamps();                     // created_at & updated_at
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
