<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user@sobatjalan.com'],
            [
                'name' => 'Pengguna SobatJalan',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@sobatjalan.com'],
            [
                'name' => 'Admin SobatJalan',
                'phone' => '081234567891',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemilik@sobatjalan.test'],
            [
                'name'     => 'Budi Pemilik Wisata',
                'phone'    => '081234567892',
                'password' => Hash::make('password123'),
                'role'     => 'pemilik_wisata',
            ]
        );
    }
}
