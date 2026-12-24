<?php

namespace Database\Seeders;

use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Database\Seeder;

class ExhibitionSeeder extends Seeder
{
    /**
     * Seed the exhibitions table and pivot relations with sample data from design/.
     */
    public function run(): void
    {
        $exhibitions = [
            [
                'data' => [
                    'title' => 'Jejak Terakota: Dialog Tanah & Api',
                    'slug' => 'jejak-terakota-dialog-tanah-dan-api',
                    'description' => "Pameran tahunan Program Studi Kriya Nusantara yang menghimpun 32 karya keramik, patung tanah liat, dan instalasi terakota kontemporer.\n\nPameran ini menelusuri jejak material tanah liat dari tradisi gerabah Majapahit hingga ekspresi patung kontemporer. Pengunjung dapat menyaksikan proses pembakaran terbuka serta mengikuti tur kuratorial setiap akhir pekan.",
                    'location' => 'Galeri Pamer Utama, Sayap Timur',
                    'start_date' => '2026-12-15',
                    'end_date' => '2027-01-15',
                    'poster_path' => 'images/poster_pameran_jejak.jpg',
                    'is_published' => true,
                ],
                'artwork_slugs' => [
                    'kidung-tanah-merah',
                    'monumen-lempung-majapahit',
                    'anyam-cahaya-nusantara',
                ],
            ],
            [
                'data' => [
                    'title' => 'Benang Merah: Retrospektif Tenun Nusantara',
                    'slug' => 'benang-merah-retrospektif-tenun-nusantara',
                    'description' => 'Menampilkan koleksi tenun ikat pewarna alam dari Nusa Tenggara, Kalimantan, dan Sulawesi beserta demonstrasi alat tenun tradisional.',
                    'location' => 'Paviliun Kriya Lantai 2',
                    'start_date' => '2027-02-10',
                    'end_date' => '2027-02-28',
                    'poster_path' => 'images/karya_tenun_ikat.jpg',
                    'is_published' => true,
                ],
                'artwork_slugs' => [
                    'merangkai-benang-timor',
                    'ritme-kawung-dan-emas',
                ],
            ],
            [
                'data' => [
                    'title' => 'Pameran Tugas Akhir Angkatan LXII',
                    'slug' => 'pameran-tugas-akhir-angkatan-lxii',
                    'description' => 'Eksposisi karya tugas akhir sarjana seni rupa dan desain komunikasi visual yang mengulas ruang kota, ekologi, dan memori budaya.',
                    'location' => 'Aula Seni Rupa & Taman Patung',
                    'start_date' => '2026-11-02',
                    'end_date' => '2026-11-20',
                    'poster_path' => 'images/karya_instalasi_bambu.jpg',
                    'is_published' => true,
                ],
                'artwork_slugs' => [
                    'senja-di-pelabuhan-sunda',
                    'anyam-cahaya-nusantara',
                ],
            ],
        ];

        foreach ($exhibitions as $item) {
            $exhibition = Exhibition::query()->updateOrCreate(
                ['slug' => $item['data']['slug']],
                $item['data'],
            );

            $artworkIds = Artwork::query()
                ->whereIn('slug', $item['artwork_slugs'])
                ->pluck('id')
                ->all();

            $exhibition->artworks()->sync($artworkIds);
        }
    }
}
