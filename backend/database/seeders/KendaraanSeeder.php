<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KendaraanSeeder extends Seeder
{
    /**
     * Kunci = slug destinasi. Destinasi yang tidak tercantum sengaja tanpa kendaraan.
     * [nama, jenis, plat, harga/hari, stok, tersedia, deskripsi]
     */
    private const VEHICLES = [
        'danau-toba-parapat' => [
            ['Honda Vario 160', 'motor', 'BK 1101 TA', 85000, 6, true, 'Termasuk 2 helm SNI dan jas hujan.'],
            ['Toyota Avanza', 'mobil', 'BK 2202 TB', 450000, 2, true, 'Kapasitas 7 penumpang. Bahan bakar ditanggung penyewa.'],
        ],
        'jam-gadang' => [
            ['Honda Beat', 'motor', 'BA 3303 JG', 75000, 8, true, 'Cocok untuk berkeliling kota. Termasuk 2 helm.'],
        ],
        'kawah-putih-ciwidey' => [
            ['Toyota Hiace', 'mobil', 'D 4404 KP', 900000, 1, true, 'Kapasitas 14 penumpang untuk rombongan.'],
            ['Toyota Avanza', 'mobil', 'D 4505 KQ', 450000, 3, true, 'Kapasitas 7 penumpang.'],
        ],
        'candi-borobudur' => [
            ['Yamaha NMAX', 'motor', 'AA 5606 BR', 100000, 5, true, 'Termasuk 2 helm SNI dan jas hujan.'],
            ['Toyota Innova', 'mobil', 'AA 5707 BS', 550000, 2, true, 'Kapasitas 7 penumpang dengan AC.'],
        ],
        'garuda-wisnu-kencana' => [
            ['Honda Scoopy', 'motor', 'DK 6808 GW', 90000, 8, true, 'Termasuk 2 helm SNI.'],
            ['Honda Brio', 'mobil', 'DK 6909 GX', 400000, 3, true, 'Kapasitas 5 penumpang.'],
        ],
        'laguna-senja-resort' => [
            ['Honda Vario 160', 'motor', 'DK 7010 LS', 95000, 4, true, 'Untuk tamu resort. Termasuk 2 helm.'],
            ['Toyota Innova', 'mobil', 'DK 7111 LT', 575000, 2, true, 'Kapasitas 7 penumpang dengan AC.'],
        ],
        'kete-kesu-toraja' => [
            ['Honda CRF150L', 'motor', 'DP 8212 KK', 110000, 3, true, 'Motor trail untuk medan perbukitan.'],
            ['Toyota Avanza', 'mobil', 'DP 8313 KL', 475000, 2, true, 'Kapasitas 7 penumpang.'],
        ],
        'pantai-ngurbloat' => [
            ['Honda Beat', 'motor', 'DE 9414 NB', 80000, 5, true, 'Termasuk 2 helm.'],
        ],
        'danau-sentani' => [
            ['Toyota Avanza', 'mobil', 'DS 1515 SN', 500000, 2, true, 'Kapasitas 7 penumpang.'],
            ['Honda Vario 125', 'motor', 'DS 1616 SO', 80000, 2, false, 'Sedang dalam perawatan, belum bisa disewa.'],
        ],
    ];

    public function run(): void
    {
        $total = 0;

        foreach (self::VEHICLES as $slug => $vehicles) {
            $destinationId = DB::table('destinations')->where('slug', $slug)->value('id');

            if (!$destinationId) {
                $this->command->warn("Destinasi '{$slug}' tidak ditemukan. Jalankan WisataSeeder lebih dulu.");
                continue;
            }

            foreach ($vehicles as [$name, $type, $plate, $price, $stock, $available, $description]) {
                $row = [
                    'destination_id' => $destinationId,
                    'name'           => $name,
                    'type'           => $type,
                    'plate_number'   => $plate,
                    'daily_price'    => $price,
                    'stock'          => $stock,
                    'is_available'   => $available,
                    'description'    => $description,
                    'updated_at'     => now(),
                ];

                // Plat dipakai sebagai kunci, jadi seeder aman dijalankan berulang.
                if (DB::table('vehicles')->where('plate_number', $plate)->exists()) {
                    DB::table('vehicles')->where('plate_number', $plate)->update($row);
                } else {
                    DB::table('vehicles')->insert($row + ['created_at' => now()]);
                }

                $total++;
            }
        }

        $this->command->info($total . ' kendaraan pada ' . count(self::VEHICLES) . ' destinasi siap.');
    }
}   