<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class OwnerSeeder extends Seeder
{
    // Hanya untuk pengembangan lokal. Ganti kata sandi sebelum dipakai di server sungguhan.
    private const PASSWORD = 'password123';

    // [nama, email, nomor HP, nama usaha]
    private const OWNERS = [
        ['Budi Santoso',   'owner1@sobatjalan.test', '081234560001', 'Nusantara Wisata Budi'],
        ['Sari Wulandari', 'owner2@sobatjalan.test', '081234560002', 'Sari Tour dan Rekreasi'],
        ['Made Wirawan',   'owner3@sobatjalan.test', '081234560003', 'Wirawan Destinasi Lestari'],
    ];

    public function run(): void
    {
        $rows = [];

        foreach (self::OWNERS as [$name, $email, $phone, $business]) {
            $user = User::firstOrNew(['email' => $email]);

            $attributes = [
                'name'              => $name,
                'password'          => self::PASSWORD,   // di-hash otomatis oleh cast model
                'role'              => 'pemilik_wisata',
                'phone'             => $phone,
                'business_name'     => $business,
                'owner_status'      => 'approved',
                'email_verified_at' => now(),
            ];

            // Kolom yang tidak ada di tabelmu dilewati, supaya tidak error.
            foreach ($attributes as $column => $value) {
                if (in_array($column, ['name', 'password'], true) || Schema::hasColumn('users', $column)) {
                    $user->{$column} = $value;
                }
            }

            $user->save();
            $rows[] = [$user->id, $email, $name];
        }

        $this->command->table(['ID', 'Email', 'Nama'], $rows);
        $this->command->info('Kata sandi semua akun: ' . self::PASSWORD);
        $this->command->warn('Salin ID di atas ke OWNER_IDS di WisataSeeder (Backend), urut dari atas ke bawah.');
    }
}