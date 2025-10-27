<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $customerRole = Role::where('name', 'customer')->first();
        $showOwnerRole = Role::where('name', 'show-owner')->first();
        $deliveryRole = Role::where('name', 'delivery')->first();

        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'phone' => '1234567890',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // Create customer user
        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'John Customer',
                'phone' => '1234567890',
                'password' => Hash::make('password'),
                'role_id' => $customerRole->id,
            ]
        );

        // Create show owner user
        User::updateOrCreate(
            ['email' => 'showowner@example.com'],
            [
                'name' => 'Jane Show Owner',
                'phone' => '1234567890',
                'password' => Hash::make('password'),
                'role_id' => $showOwnerRole->id,
            ]
        );

        // Create delivery user
        User::updateOrCreate(
            ['email' => 'delivery@example.com'],
            [
                'name' => 'Mike Delivery',
                'phone' => '1234567890',
                'password' => Hash::make('password'),
                'role_id' => $deliveryRole->id,
            ]
        );
    }
}
