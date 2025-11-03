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
        Schema::table('users', function (Blueprint $table) {
            // General profile fields
            $table->string('address')->nullable()->after('phone');
            $table->boolean('is_verified')->default(false)->after('address');

            // Restaurant/Shop specific
            $table->string('shop_name')->nullable()->after('is_verified');
            $table->string('shop_logo')->nullable()->after('shop_name');
            $table->string('category')->nullable()->after('shop_logo');
            $table->string('gst')->nullable()->after('category');
            $table->string('fssai_license')->nullable()->after('gst');

            // KYC / Identity
            $table->string('aadhar_number')->nullable()->after('fssai_license');
            $table->string('pan_card')->nullable()->after('aadhar_number');

            // Delivery specific
            $table->string('ride_type')->nullable()->after('pan_card'); // Cycle, Bike, Scooty
            $table->string('bike_rc')->nullable()->after('ride_type');
            $table->string('driving_licence')->nullable()->after('bike_rc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'is_verified',
                'shop_name',
                'shop_logo',
                'category',
                'gst',
                'fssai_license',
                'aadhar_number',
                'pan_card',
                'ride_type',
                'bike_rc',
                'driving_licence',
            ]);
        });
    }
};
