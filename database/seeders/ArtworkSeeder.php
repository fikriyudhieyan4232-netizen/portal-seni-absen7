<?php

namespace Database\Seeders;

use App\Models\Artwork;
use Illuminate\Database\Seeder;

class ArtworkSeeder extends Seeder
{
    /**
     * Seed the artworks table with sample data from design/.
     */
    public function run(): void
    {
        $artworks = [
            [
                'title' => 'Senja di Pelabuhan Sunda',
                'slug' => 'senja-di-pelabuhan-sunda',
                'artist_name' => 'Raden Kusuma',
                'category' => 'Lukisan',
                'year' => 2025,
                'medium' => 'Cat minyak dan pigmen tanah liat di atas kanvas linen, 140 × 180 cm',
                'description' => "Karya ini merekam peralihan cahaya senja di dermaga kayu tradisional dengan sapuan kuas ekspresif berwarna merah terakota, oker emas, dan arang pekat. Raden Kusuma mengolah memori maritim Nusantara menjadi komposisi abstrak yang meditatif.\n\nSaat ini dipamerkan di Sayap Timur Galeri Utama Institut Seni dan Budaya Nusantara dan terbuka untuk kajian mahasiswa maupun kunjungan masyarakat umum.",
                'image_path' => 'images/karya_senja_sunda.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Kidung Tanah Merah',
                'slug' => 'kidung-tanah-merah',
                'artist_name' => 'Siti Aisyah Pratama',
                'category' => 'Patung',
                'year' => 2026,
                'medium' => 'Terakota bakar kayu suhu tinggi, 65 × 40 × 40 cm',
                'description' => 'Patung terakota yang terinspirasi dari tradisi gerabah Majapahit dan ritme kehidupan masyarakat agraris. Permukaan tanpa glasir menonjolkan tekstur asli tanah liat merah yang dibakar selama 18 jam di tungku Studio Keramik.',
                'image_path' => 'images/karya_patung_terakota.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Merangkai Benang Timor',
                'slug' => 'merangkai-benang-timor',
                'artist_name' => 'Maria Leki',
                'category' => 'Tekstil',
                'year' => 2025,
                'medium' => 'Tenun ikat katun pewarna alam (mengkudu, tarum, kunyit), 110 × 240 cm',
                'description' => 'Rekonstruksi motif tenun ikat tradisional Timor yang dipadukan dengan komposisi geometris kontemporer. Seluruh benang dipintal tangan dan diwarnai memakai ekstrak tanaman lokal dari kebun pewarna Laboratorium Tenun.',
                'image_path' => 'images/karya_tenun_ikat.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Anyam Cahaya Nusantara',
                'slug' => 'anyam-cahaya-nusantara',
                'artist_name' => 'Kolektif Studio Kriya',
                'category' => 'Instalasi',
                'year' => 2026,
                'medium' => 'Bambu apus, rotan, dan pencahayaan hangat terprogram, 320 × 280 × 250 cm',
                'description' => 'Instalasi ruang kolaboratif yang merayakan kearifan teknik anyaman bambu Nusantara. Cahaya hangat menembus sela-sela struktur lengkung sehingga menciptakan bayangan ritmis di seluruh dinding galeri.',
                'image_path' => 'images/karya_instalasi_bambu.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Ritme Kawung & Emas',
                'slug' => 'ritme-kawung-dan-emas',
                'artist_name' => 'Bagus Santoso',
                'category' => 'Lukisan',
                'year' => 2024,
                'medium' => 'Akrilik dan lembaran prada emas di atas kanvas, 120 × 150 cm',
                'description' => 'Eksplorasi visual terhadap motif klasik kawung dalam bahasa abstraksi modern. Kontras antara warna tanah liat gelap dan aksen prada emas menghadirkan ketenangan ruang arsip keraton.',
                'image_path' => 'images/poster_pameran_jejak.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Monumen Lempung Majapahit',
                'slug' => 'monumen-lempung-majapahit',
                'artist_name' => 'Hendro Wijaya',
                'category' => 'Patung',
                'year' => 2025,
                'medium' => 'Campuran lempung Trowulan dan batu andesit, 185 × 70 × 70 cm',
                'description' => 'Sebuah refleksi atas arsitektur bata merah era Majapahit yang disusun ulang menjadi bentuk monumental modern. Karya ini menjadi penanda utama pada ruang pamer tetap Sayap Timur.',
                'image_path' => 'images/hero_gallery.jpg',
                'is_published' => true,
            ],
        ];

        foreach ($artworks as $artwork) {
            Artwork::query()->updateOrCreate(
                ['slug' => $artwork['slug']],
                $artwork,
            );
        }
    }
}
