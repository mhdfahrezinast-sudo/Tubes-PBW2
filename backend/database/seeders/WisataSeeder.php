<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class WisataSeeder extends Seeder
{
    /**
     * ID pemilik wisata di tabel users milik FRONTEND (hasil OwnerSeeder).
     * GANTI dengan ID yang dicetak OwnerSeeder.
     */
    private const OWNER_IDS = [8, 9, 10];

    private const CATEGORIES = ['Wahana', 'Resort', 'Wisata Alam', 'Pantai', 'Budaya dan Sejarah', 'Edukasi'];

    /**
     * Data contoh. Koordinat dan harga hanya perkiraan; Laguna Senja Resort adalah nama rekaan.
     * [nama, kategori, kota, provinsi, wilayah, lat, lng, harga, kuota, alamat, deskripsi, fasilitas]
     */
    private const DESTINATIONS = [
        ['Danau Toba Parapat', 'Wisata Alam', 'Kabupaten Simalungun', 'Sumatera Utara', 'sumatra', 2.6667, 98.9333, 25000, 400,
            'Kawasan Danau Toba, Parapat', 'Danau vulkanik terbesar di dunia dengan pemandangan perbukitan dan budaya Batak di sekitarnya.',
            'Area Parkir, Toilet Umum, Musholla, Spot Foto'],
        ['Jam Gadang', 'Budaya dan Sejarah', 'Kota Bukittinggi', 'Sumatera Barat', 'sumatra', -0.3055, 100.3692, 10000, 600,
            'Jl. Raya Bukittinggi, Pusat Kota', 'Menara jam ikonik di jantung Kota Bukittinggi yang dikelilingi taman kota dan pusat jajanan.',
            'Area Parkir, Toilet Umum, Pusat Oleh-oleh'],
        ['Kawah Putih Ciwidey', 'Wisata Alam', 'Kabupaten Bandung', 'Jawa Barat', 'jawa', -7.1662, 107.4021, 30000, 500,
            'Jl. Raya Ciwidey - Patenggang', 'Danau kawah berwarna hijau toska di dataran tinggi Ciwidey dengan udara sejuk.',
            'Area Parkir, Toilet Umum, Musholla, Spot Foto'],
        ['Candi Borobudur', 'Budaya dan Sejarah', 'Kabupaten Magelang', 'Jawa Tengah', 'jawa', -7.6079, 110.2038, 50000, 800,
            'Jl. Badrawati, Borobudur', 'Candi Buddha peninggalan abad ke-8 sampai ke-9 yang menjadi warisan dunia UNESCO.',
            'Area Parkir, Toilet Umum, Pemandu Wisata, Pusat Oleh-oleh'],
        ['Taman Pintar Yogyakarta', 'Edukasi', 'Kota Yogyakarta', 'DI Yogyakarta', 'jawa', -7.8003, 110.3665, 20000, 500,
            'Jl. Panembahan Senopati, Kota Yogyakarta', 'Taman sains interaktif untuk anak dan keluarga dengan ruang peraga dan planetarium.',
            'Area Parkir, Toilet Umum, Musholla, Kantin'],
        ['Trans Studio Bandung', 'Wahana', 'Kota Bandung', 'Jawa Barat', 'jawa', -6.9254, 107.6358, 250000, 700,
            'Jl. Gatot Subroto, Kota Bandung', 'Taman bermain indoor dengan wahana ekstrem dan pertunjukan untuk segala usia.',
            'Area Parkir, Toilet Umum, Musholla, Restoran'],
        ['Garuda Wisnu Kencana', 'Budaya dan Sejarah', 'Kabupaten Badung', 'Bali', 'bali-nusa-tenggara', -8.8105, 115.1675, 125000, 600,
            'Jl. Raya Uluwatu, Ungasan', 'Taman budaya dengan patung Garuda Wisnu Kencana setinggi 121 meter dan pertunjukan seni Bali.',
            'Area Parkir, Toilet Umum, Restoran, Spot Foto'],
        ['Laguna Senja Resort', 'Resort', 'Kabupaten Badung', 'Bali', 'bali-nusa-tenggara', -8.7900, 115.1700, 150000, 80,
            'Jl. Pantai Pecatu, Kuta Selatan', 'Resort tepi pantai dengan kolam renang, restoran, dan pemandangan matahari terbenam.',
            'Area Parkir, Kolam Renang, Restoran, Wi-Fi'],
        ['Pantai Pink Komodo', 'Pantai', 'Kabupaten Manggarai Barat', 'Nusa Tenggara Timur', 'bali-nusa-tenggara', -8.6500, 119.4333, 40000, 200,
            'Kawasan Taman Nasional Komodo, Labuan Bajo', 'Pantai berpasir merah muda di kawasan Taman Nasional Komodo, cocok untuk snorkeling.',
            'Penyewaan Alat Snorkeling, Toilet Umum, Spot Foto'],
        ['Taman Nasional Tanjung Puting', 'Wisata Alam', 'Kabupaten Kotawaringin Barat', 'Kalimantan Tengah', 'kalimantan', -2.7333, 111.9167, 25000, 150,
            'Kumai, Pangkalan Bun', 'Taman nasional habitat orangutan yang dijelajahi dengan perahu klotok menyusuri sungai.',
            'Perahu Klotok, Pemandu Wisata, Toilet Umum'],
        ['Kepulauan Derawan', 'Pantai', 'Kabupaten Berau', 'Kalimantan Timur', 'kalimantan', 2.2833, 118.2333, 35000, 200,
            'Pulau Derawan, Berau', 'Gugusan pulau dengan perairan jernih, penyu hijau, dan spot menyelam yang terkenal.',
            'Penyewaan Alat Snorkeling, Penginapan, Toilet Umum'],
        ['Taman Nasional Bunaken', 'Wisata Alam', 'Kota Manado', 'Sulawesi Utara', 'sulawesi', 1.6167, 124.7667, 50000, 250,
            'Pulau Bunaken, Manado', 'Taman laut dengan terumbu karang dan dinding laut yang populer untuk menyelam dan snorkeling.',
            'Penyewaan Alat Selam, Pemandu Wisata, Toilet Umum'],
        ['Kete Kesu Toraja', 'Budaya dan Sejarah', 'Kabupaten Toraja Utara', 'Sulawesi Selatan', 'sulawesi', -3.0000, 119.8833, 20000, 300,
            'Kete Kesu, Rantepao', 'Desa adat Toraja dengan rumah tongkonan dan situs pemakaman tebing yang berusia ratusan tahun.',
            'Area Parkir, Pemandu Wisata, Pusat Oleh-oleh'],
        ['Benteng Belgica Banda Neira', 'Budaya dan Sejarah', 'Kabupaten Maluku Tengah', 'Maluku', 'maluku', -4.5222, 129.8975, 15000, 150,
            'Banda Neira, Kepulauan Banda', 'Benteng peninggalan masa VOC di Banda Neira dengan pemandangan Gunung Api Banda.',
            'Pemandu Wisata, Toilet Umum, Spot Foto'],
        ['Pantai Ngurbloat', 'Pantai', 'Kabupaten Maluku Tenggara', 'Maluku', 'maluku', -5.6500, 132.7333, 10000, 250,
            'Pulau Kei Kecil, Langgur', 'Pantai berpasir putih halus di Kepulauan Kei dengan air laut yang sangat jernih.',
            'Toilet Umum, Warung Makan, Spot Foto'],
        ['Piaynemo Raja Ampat', 'Wisata Alam', 'Kabupaten Raja Ampat', 'Papua Barat Daya', 'papua', -0.5667, 130.2667, 100000, 100,
            'Pulau Piaynemo, Raja Ampat', 'Gugusan pulau karst dengan laguna biru yang menjadi ikon wisata Raja Ampat.',
            'Dermaga, Pemandu Wisata, Spot Foto'],
        ['Danau Sentani', 'Wisata Alam', 'Kabupaten Jayapura', 'Papua', 'papua', -2.6167, 140.5167, 20000, 300,
            'Sentani, Kabupaten Jayapura', 'Danau luas dengan pulau-pulau kecil dan perkampungan di atas air.',
            'Area Parkir, Perahu Wisata, Toilet Umum'],
    ];

    public function run(): void
    {
        $categoryIds = $this->seedCategories();
        $this->seedDestinations($categoryIds);

        $this->command->info(count($categoryIds) . ' kategori dan ' . count(self::DESTINATIONS) . ' destinasi siap.');
    }

    private function seedCategories(): array
    {
        $ids = [];

        foreach (self::CATEGORIES as $name) {
            $slug = Str::slug($name);
            $id = DB::table('categories')->where('slug', $slug)->value('id');

            if (!$id) {
                $id = DB::table('categories')->insertGetId([
                    'name'       => $name,
                    'slug'       => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $ids[$name] = $id;
        }

        return $ids;
    }

    private function seedDestinations(array $categoryIds): void
    {
        $hasRegion = Schema::hasColumn('destinations', 'region');

        // Kolom facilities bisa bertipe json atau teks, dan isinya disesuaikan.
        $facilityColumn = collect(Schema::getColumns('destinations'))->firstWhere('name', 'facilities');
        $facilitiesAsJson = in_array($facilityColumn['type_name'] ?? 'text', ['json', 'jsonb'], true);

        foreach (self::DESTINATIONS as $i => $d) {
            [$name, $category, $city, $province, $region, $lat, $lng, $price, $quota, $address, $description, $facilities] = $d;

            $list = array_map('trim', explode(',', $facilities));
            $slug = Str::slug($name);

            $row = [
                'category_id'   => $categoryIds[$category],
                'owner_id'      => self::OWNER_IDS[$i % count(self::OWNER_IDS)],
                'name'          => $name,
                'slug'          => $slug,
                'description'   => $description,
                'address'       => $address,
                'city'          => $city,
                'province'      => $province,
                'latitude'      => $lat,
                'longitude'     => $lng,
                'ticket_price'  => $price,
                'quota_per_day' => $quota,
                'status'        => true,
                'facilities'    => $facilitiesAsJson ? json_encode($list) : implode(', ', $list),
                'updated_at'    => now(),
            ];

            if ($hasRegion) {
                $row['region'] = $region;
            }

            if (DB::table('destinations')->where('slug', $slug)->exists()) {
                DB::table('destinations')->where('slug', $slug)->update($row);
            } else {
                DB::table('destinations')->insert($row + ['created_at' => now()]);
            }
        }
    }
}