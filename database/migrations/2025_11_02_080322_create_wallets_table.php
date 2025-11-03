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
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade'); // Shop owner or delivery person
            $table->decimal('total_earnings', 10, 2)->default(0.00); // Total earnings from all time
            $table->decimal('available_balance', 10, 2)->default(0.00); // Available for withdrawal
            $table->decimal('pending_balance', 10, 2)->default(0.00); // Pending (not yet settled)
            $table->decimal('withdrawn_amount', 10, 2)->default(0.00); // Total withdrawn amount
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
