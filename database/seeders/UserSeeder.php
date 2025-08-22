<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // User admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@123.com',
            'password' => Hash::make('237'), // Ganti password sesuai kebutuhan
            'role' => 'admin',
        ]);

        // User petugas
        User::create([
            'name' => 'Petugas Satu',
            'email' => 'lawuk@gmail.com',
            'password' => Hash::make('222'),
            'role' => 'petugas',
        ]);
    }
}
