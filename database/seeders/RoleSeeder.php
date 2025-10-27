<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'status' => 'active',
                'description' => 'Administrator with full system access'
            ],
            [
                'name' => 'customer',
                'status' => 'active',
                'description' => 'Customer role for regular users'
            ],
            [
                'name' => 'show-owner',
                'status' => 'active',
                'description' => 'Show owner with management privileges'
            ],
            [
                'name' => 'delivery',
                'status' => 'active',
                'description' => 'Delivery personnel role'
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
