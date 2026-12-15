<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@educhain.test'], [
            'name' => 'System Admin', 'password' => Hash::make('Admin@12345'),
            'role' => 'admin', 'is_active' => true,
        ]);
        User::updateOrCreate(['email' => 'teacher@educhain.test'], [
            'name' => 'Demo Teacher', 'password' => Hash::make('Teacher@12345'),
            'role' => 'teacher', 'is_active' => true,
        ]);
    }
}
