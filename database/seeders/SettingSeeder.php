<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed the settings table with institutional profile and contact data from design/.
     */
    public function run(): void
    {
        $missions = [
            [
                'title' => 'Pelestarian Kritis',
                'description' => 'Mendokumentasikan dan mengkaji teknik kriya, karawitan, serta seni rupa tradisi secara ilmiah.',
            ],
            [
                'title' => 'Penciptaan Inovatif',
                'description' => 'Mendorong eksplorasi lintas disiplin antara medium tradisional dan praktik seni kontemporer.',
            ],
            [
                'title' => 'Galeri Terbuka',
                'description' => 'Menghadirkan pameran kuratorial berkala yang dapat diakses gratis oleh pelajar dan masyarakat umum.',
            ],
            [
                'title' => 'Jejaring Budaya',
                'description' => 'Membangun kolaborasi residensi seniman, pertukaran mahasiswa, dan pameran internasional.',
            ],
        ];

        $settings = [
            'site_name' => 'Institut Seni dan Budaya Nusantara',
            'hero_eyebrow' => 'Galeri & Akademi Seni',
            'hero_title' => 'Merawat Warisan, Mencipta Masa Depan',
            'hero_description' => 'Ruang temu bagi calon mahasiswa, perupa, dan masyarakat umum untuk menyelami kekayaan seni rupa, kriya, dan pertunjukan Nusantara dalam perspektif modern.',
            'hero_image' => 'images/hero_gallery.jpg',
            'hero_caption' => 'Sayap Timur Galeri Utama — Pameran Tetap Nusantara',
            'hero_year' => '2026',

            'rector_name' => 'Prof. Dr. Ratna Kusumawardhani, M.Sn.',
            'rector_title' => 'Rektor Institut Seni dan Budaya Nusantara',
            'rector_quote' => 'Seni adalah jembatan ingatan kolektif sekaligus laboratorium masa depan bangsa.',
            'rector_message' => 'Selamat datang di Institut Seni dan Budaya Nusantara. Kami percaya bahwa pendidikan seni tidak berhenti di ruang kelas, melainkan hidup melalui pameran terbuka, riset material tradisi, dan dialog aktif bersama masyarakat.',
            'rector_photo' => 'images/rektor_portrait.jpg',

            'vision' => 'Menjadi pusat unggulan pendidikan, penciptaan, dan pengkajian seni budaya Nusantara yang berakar pada kearifan lokal serta relevan di panggung global.',
            'mission' => json_encode($missions, JSON_UNESCAPED_UNICODE),

            'contact_address' => 'Jl. Kawung Raya No. 18, Yogyakarta 55141. Pusat pendidikan seni tinggi dan galeri pamer publik.',
            'contact_phone' => '(0274) 551-820',
            'contact_email' => 'humas@isb.ac.id',
            'gallery_hours' => 'Selasa – Minggu: 09.00 – 17.00 WIB',
            'gallery_closed' => 'Senin & Hari Libur Nasional Tutup',
            'social_instagram' => 'https://instagram.com/isbnusantara',
            'social_youtube' => 'https://youtube.com/@isbnusantara',
            'social_facebook' => 'https://facebook.com/isbnusantara',
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }
}
