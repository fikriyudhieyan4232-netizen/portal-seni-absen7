<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Seed the facilities table with sample data from design/.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Galeri Pamer Utama',
                'description' => 'Ruang pamer berstandar museum seluas 1.800 m² terbuka untuk publik.',
                'image_path' => 'images/hero_gallery.jpg',
            ],
            [
                'name' => 'Studio Keramik & Terakota',
                'description' => 'Dilengkapi tungku pembakaran gas dan kayu bersuhu tinggi.',
                'image_path' => 'images/karya_patung_terakota.jpg',
            ],
            [
                'name' => 'Laboratorium Tenun',
                'description' => 'Alat tenun gedogan, ATBM, dan kebun pewarna alam Nusantara.',
                'image_path' => 'images/karya_tenun_ikat.jpg',
            ],
            [
                'name' => 'Pendopo Pertunjukan',
                'description' => 'Panggung akustik kayu jati berkapasitas 450 penonton.',
                'image_path' => 'images/karya_instalasi_bambu.jpg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }
    }
}
