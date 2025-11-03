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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->string('category')->nullable(); // Fast Food, Italian, etc.
            $table->string('image')->nullable(); // Shop/restaurant image
            $table->decimal('rating', 3, 2)->default(0.00); // Average rating
            $table->integer('total_reviews')->default(0);
            $table->string('opening_time')->nullable(); // e.g., "10:00 AM"
            $table->string('closing_time')->nullable(); // e.g., "10:00 PM"
            $table->string('delivery_time')->nullable(); // e.g., "15-20 min"
            $table->decimal('min_order_amount', 10, 2)->default(0.00);
            $table->decimal('delivery_fee', 10, 2)->default(0.00);
            $table->string('status')->default('active'); // active, inactive, suspended
            $table->text('address')->nullable(); // Full address text
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
