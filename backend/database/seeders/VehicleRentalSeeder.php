<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class VehicleRentalSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sobatjalan.local'],
            [
                'name' => 'Admin Sobat Jalan',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@sobatjalan.local'],
            [
                'name' => 'Wisatawan Sobat Jalan',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $firstDestinationId = Schema::hasTable('destinations')
            ? DB::table('destinations')->value('id')
            : null;

        Vehicle::firstOrCreate(
            ['plate_number' => 'D 1234 ABC'],
            [
                'destination_id' => $firstDestinationId,
                'name' => 'Honda Beat Deluxe',
                'type' => 'motor',
                'daily_price' => 85000,
                'stock' => 5,
                'is_available' => true,
                'description' => 'Cocok untuk perjalanan praktis di sekitar destinasi wisata.',
            ]
        );

        Vehicle::firstOrCreate(
            ['plate_number' => 'D 5678 XYZ'],
            [
                'destination_id' => $firstDestinationId,
                'name' => 'Toyota Avanza',
                'type' => 'mobil',
                'daily_price' => 350000,
                'stock' => 3,
                'is_available' => true,
                'description' => 'Nyaman untuk keluarga atau rombongan di jalur menanjak.',
            ]
        );
    }
}