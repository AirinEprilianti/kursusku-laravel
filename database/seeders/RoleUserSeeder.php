<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator KursusKu',
                'email' => 'admin@kursusku.com',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Membuat akun Operator
        User::firstOrCreate(
            ['username' => 'operator'],
            [
                'name' => 'Operator KursusKu',
                'email' => 'operator@kursusku.com',
                'password' => Hash::make('Operator12345'),
                'role' => 'operator',
                'is_active' => true,
            ]
        );
    }
}
