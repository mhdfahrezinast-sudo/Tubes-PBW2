<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $alam   = Category::where('slug', 'wisata-alam')->first();
        $wahana = Category::where('slug', 'wahana')->first();
        $budaya = Category::where('slug', 'budaya-sejarah')->first();
        $pantai = Category::where('slug', 'pantai')->first();

        $destinations = [
            [
                'category_id'   => $alam?->id ?? 1,
                'name'          => 'Danau Toba',
                'description'   => 'Danau vulkanik terbesar di Indonesia dengan panorama Pulau Samosir di tengah perairan biru yang dikelilingi perbukitan hijau.',
                'address'       => 'Parapat, Kec. Girsang Sipangan Bolon',
                'city'          => 'Kabupaten Simalungun',
                'province'      => 'Sumatera Utara',
                'latitude'      => 2.68452000,
                'longitude'     => 98.87561000,
                'ticket_price'  => 50000,
                'quota_per_day' => 500,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $alam?->id ?? 1,
                'name'          => 'Gunung Bromo',
                'description'   => 'Kawasan pegunungan vulkanik aktif dengan pemandangan matahari terbit ikonik dan hamparan lautan pasir yang luas.',
                'address'       => 'Area Gn. Bromo, Podokoyo, Kec. Tosari',
                'city'          => 'Kabupaten Probolinggo',
                'province'      => 'Jawa Timur',
                'latitude'      => -7.94249300,
                'longitude'     => 112.95301200,
                'ticket_price'  => 35000,
                'quota_per_day' => 400,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $budaya?->id ?? 1,
                'name'          => 'Candi Borobudur',
                'description'   => 'Candi Buddha terbesar di dunia peninggalan Dinasti Syailendra dengan ratusan relief dan stupa bersejarah.',
                'address'       => 'Jl. Badrawati, Kw. Candi Borobudur, Kec. Borobudur',
                'city'          => 'Kabupaten Magelang',
                'province'      => 'Jawa Tengah',
                'latitude'      => -7.60787400,
                'longitude'     => 110.20375100,
                'ticket_price'  => 50000,
                'quota_per_day' => 600,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $pantai?->id ?? 1,
                'name'          => 'Pantai Pandawa',
                'description'   => 'Pantai berpasir putih di balik tebing kapur tinggi dengan patung tokoh Pandawa Lima serta ombak yang tenang.',
                'address'       => 'Jl. Pantai Pandawa, Kutuh, Kec. Kuta Selatan',
                'city'          => 'Kabupaten Badung',
                'province'      => 'Bali',
                'latitude'      => -8.84528000,
                'longitude'     => 115.18707300,
                'ticket_price'  => 15000,
                'quota_per_day' => 500,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $wahana?->id ?? 1,
                'name'          => 'Trans Studio Bandung',
                'description'   => 'Taman hiburan indoor berkelas internasional dengan puluhan wahana permainan seru dan pertunjukan keluarga.',
                'address'       => 'Jl. Gatot Subroto No. 289, Cibangkong, Kec. Batununggal',
                'city'          => 'Kota Bandung',
                'province'      => 'Jawa Barat',
                'latitude'      => -6.92507200,
                'longitude'     => 107.63653600,
                'ticket_price'  => 200000,
                'quota_per_day' => 350,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $alam?->id ?? 1,
                'name'          => 'Taman Nasional Tanjung Puting',
                'description'   => 'Kawasan konservasi hutan hujan tropis dan habitat alami orangutan yang dijelajahi menggunakan perahu klotok.',
                'address'       => 'Teluk Pulai, Kec. Kumai',
                'city'          => 'Kabupaten Kotawaringin Barat',
                'province'      => 'Kalimantan Tengah',
                'latitude'      => -2.74194400,
                'longitude'     => 111.77361100,
                'ticket_price'  => 45000,
                'quota_per_day' => 150,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $pantai?->id ?? 1,
                'name'          => 'Taman Nasional Bunaken',
                'description'   => 'Taman laut dengan keanekaragaman terumbu karang dan biota laut tropis yang menjadi destinasi menyelam kelas dunia.',
                'address'       => 'Pulau Bunaken, Kec. Bunaken Kepulauan',
                'city'          => 'Kota Manado',
                'province'      => 'Sulawesi Utara',
                'latitude'      => 1.62231600,
                'longitude'     => 124.75629400,
                'ticket_price'  => 50000,
                'quota_per_day' => 250,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $pantai?->id ?? 1,
                'name'          => 'Pantai Ora',
                'description'   => 'Pantai berair jernih dengan pemandangan tebing karst dan resor kayu terapung di teluk Pulau Seram.',
                'address'       => 'Desa Saleman, Kec. Seram Utara Barat',
                'city'          => 'Kabupaten Maluku Tengah',
                'province'      => 'Maluku',
                'latitude'      => -2.96694400,
                'longitude'     => 129.15583300,
                'ticket_price'  => 40000,
                'quota_per_day' => 150,
                'image'         => null,
                'status'        => true,
            ],
            [
                'category_id'   => $alam?->id ?? 1,
                'name'          => 'Kepulauan Raja Ampat',
                'description'   => 'Gugusan pulau karst ikonik di Wayag dan Piaynemo dengan perairan biru jernih serta kekayaan hayati laut tertinggi di dunia.',
                'address'       => 'Waisai, Kec. Kota Waisai',
                'city'          => 'Kabupaten Raja Ampat',
                'province'      => 'Papua Barat Daya',
                'latitude'      => -0.23333300,
                'longitude'     => 130.51666700,
                'ticket_price'  => 100000,
                'quota_per_day' => 200,
                'image'         => null,
                'status'        => true,
            ],
        ];

        foreach ($destinations as $item) {
            Destination::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                $item
            );
        }
    }
}
