<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = \App\Models\Role::where('slug', 'admin')->first();

        // Create Admin User
        $admin = \App\Models\User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@smartdesk.ai',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        $admin->roles()->attach($adminRole);

        // Create some dummy users for the list
        \App\Models\User::factory(5)->create(); 
    }
}
