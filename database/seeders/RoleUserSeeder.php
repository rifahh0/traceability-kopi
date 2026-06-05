<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Petani
        User::create([
            'name' => 'Petani Kopi Gayo',
            'email' => 'petani@example.com',
            'password' => Hash::make('password'), // passwordnya: password
            'role' => 'petani',
        ]);

        // 2. Akun Roaster (Pabrik Sangrai)
        User::create([
            'name' => 'Roaster Artisan',
            'email' => 'roaster@example.com',
            'password' => Hash::make('password'),
            'role' => 'roaster',
        ]);

        // 3. Akun Toko / Kafe
        User::create([
            'name' => 'Kopi Kenangan Senja',
            'email' => 'toko@example.com',
            'password' => Hash::make('password'),
            'role' => 'toko',
        ]);

        // 4. Akun Admin (Opsional)
        User::create([
            'name' => 'Sistem Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}