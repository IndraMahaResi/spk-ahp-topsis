<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@spk.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
        
        // Create sample user
        User::create([
            'name' => 'User Demo',
            'email' => 'user@spk.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);
    }
}