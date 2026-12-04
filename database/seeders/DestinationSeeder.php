<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $sejarah   = Category::where('slug', 'wisata-sejarah')->first();
        $edukasi   = Category::where('slug', 'wisata-edukasi')->first();
        $rekreasi  = Category::where('slug', 'wisata-rekreasi')->first();
        $keluarga  = Category::where('slug', 'wisata-keluarga')->first();
        $alam      = Category::where('slug', 'wisata-alam')->first();

        $destinations = [
            [
                'category'      => $sejarah,
                'name'          => 'Monumen Nasional (Monas)',
                'description'   => 'Monumen Nasional atau yang lebih dikenal dengan nama Monas merupakan monumen peringatan setinggi 132 meter yang didirikan untuk mengenang perlawanan dan perjuangan rakyat Indonesia untuk merebut kemerdekaan dari pemerintahan kolonial Hindia Belanda.',
                'address'       => 'Gambir, Kecamatan Gambir, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10110',
                'opening_hours' => '08.00 – 22.00 WIB',
                'price_dewasa'  => 20000,
                'price_anak'    => 5000,
                'quota'         => 500,
            ],
            [
                'category'      => $sejarah,
                'name'          => 'Kota Tua Jakarta',
                'description'   => 'Kota Tua Jakarta, juga dikenal sebagai Batavia Lama atau Oud Batavia, adalah sebuah bagian di Jakarta, Indonesia, yang kini dijadikan sebagai objek wisata sejarah. Kawasan ini memiliki luas 1,3 km² dan terletak di antara Jakarta Utara dan Jakarta Barat.',
                'address'       => 'Pinangsia, Kecamatan Taman Sari, Kota Jakarta Barat, DKI Jakarta 11110',
                'opening_hours' => '09.00 – 18.00 WIB',
                'price_dewasa'  => 15000,
                'price_anak'    => 5000,
                'quota'         => 300,
            ],
            [
                'category'      => $keluarga,
                'name'          => 'Taman Mini Indonesia Indah',
                'description'   => 'Taman Mini Indonesia Indah (TMII) merupakan suatu kawasan taman wisata bertema budaya Indonesia di Jakarta Timur. Taman ini memiliki anjungan dari seluruh provinsi di Indonesia, disertai berbagai museum dan wahana wisata.',
                'address'       => 'Jl. Raya TMII, Cipayung, Kota Jakarta Timur, DKI Jakarta 13560',
                'opening_hours' => '07.30 – 18.00 WIB',
                'price_dewasa'  => 25000,
                'price_anak'    => 15000,
                'quota'         => 1000,
            ],
            [
                'category'      => $rekreasi,
                'name'          => 'Taman Impian Jaya Ancol',
                'description'   => 'Taman Impian Jaya Ancol adalah sebuah kawasan wisata terpadu dan resor yang terletak di Jakarta Utara, Indonesia. Kawasan ini mencakup berbagai wahana hiburan, taman bermain, pantai, dan fasilitas rekreasi lainnya.',
                'address'       => 'Jl. Lodan Timur No.7, Ancol, Kec. Pademangan, Kota Jkt Utara, DKI Jakarta 14430',
                'opening_hours' => '07.00 – 22.00 WIB',
                'price_dewasa'  => 30000,
                'price_anak'    => 20000,
                'quota'         => 800,
            ],
            [
                'category'      => $alam,
                'name'          => 'Taman Margasatwa Ragunan',
                'description'   => 'Taman Margasatwa Ragunan adalah sebuah kebun binatang yang terletak di daerah Ragunan, Pasar Minggu, Jakarta Selatan. Kebun binatang ini berdiri pada tahun 1864, dan merupakan kebun binatang pertama di Indonesia.',
                'address'       => 'Jl. Harsono RM No.1, Ragunan, Kec. Ps. Minggu, Kota Jakarta Selatan, DKI Jakarta 12550',
                'opening_hours' => '07.00 – 16.00 WIB',
                'price_dewasa'  => 4000,
                'price_anak'    => 3000,
                'quota'         => 2000,
            ],
            [
                'category'      => $edukasi,
                'name'          => 'Museum Nasional Indonesia',
                'description'   => 'Museum Nasional Indonesia adalah museum arkeologi, sejarah, etnografi, dan geografi yang terletak di Jakarta, Indonesia. Museum ini didirikan pada tahun 1778 dan merupakan museum pertama dan terbesar di Asia Tenggara.',
                'address'       => 'Jl. Medan Merdeka Barat No.12, Gambir, Kecamatan Gambir, Kota Jakarta Pusat, DKI Jakarta 10110',
                'opening_hours' => '08.00 – 16.00 WIB (Tutup Senin)',
                'price_dewasa'  => 15000,
                'price_anak'    => 5000,
                'quota'         => 400,
            ],
        ];

        foreach ($destinations as $data) {
            if (!$data['category']) {
                continue;
            }

            $destination = Destination::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id'   => $data['category']->id,
                    'name'          => $data['name'],
                    'description'   => $data['description'],
                    'address'       => $data['address'],
                    'image'         => null,
                    'opening_hours' => $data['opening_hours'],
                    'status'        => 'active',
                ]
            );

            // Tiket Dewasa
            Ticket::firstOrCreate(
                ['destination_id' => $destination->id, 'ticket_type' => 'dewasa'],
                [
                    'price'  => $data['price_dewasa'],
                    'quota'  => $data['quota'],
                    'status' => 'active',
                ]
            );

            // Tiket Anak
            Ticket::firstOrCreate(
                ['destination_id' => $destination->id, 'ticket_type' => 'anak'],
                [
                    'price'  => $data['price_anak'],
                    'quota'  => $data['quota'],
                    'status' => 'active',
                ]
            );
        }
    }
}
