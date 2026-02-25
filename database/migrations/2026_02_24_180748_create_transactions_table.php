<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the transactions table. Each transaction belongs to a wallet.
     * Type must be either 'income' or 'expense', which determines
     * whether the amount is added to or subtracted from the wallet balance.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')           // The wallet this transaction belongs to
                  ->constrained()
                  ->onDelete('cascade');              // Remove transactions when wallet is deleted
            $table->enum('type', ['income', 'expense']); // Transaction type
            $table->decimal('amount', 15, 2);        // Must be a positive value
            $table->string('description')->nullable(); // Optional note about the transaction
            $table->timestamps();                     // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
