<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'System Administrator with full access',
            ],
            [
                'name' => 'Support Manager',
                'slug' => 'support-manager',
                'description' => 'Manages support agents and overrides SLAs',
            ],
            [
                'name' => 'Support Agent',
                'slug' => 'support-agent',
                'description' => 'Handles support tickets and interacts with customers',
            ],
            [
                'name' => 'Customer',
                'slug' => 'customer',
                'description' => 'End user who creates tickets',
            ],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
