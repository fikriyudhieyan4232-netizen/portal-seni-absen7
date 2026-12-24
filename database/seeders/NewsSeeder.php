<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Seed the news table with sample data from design/.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Simposium Keramik & Tanah Liat Nusantara Digelar di Studio Utama',
                'slug' => 'simposium-keramik-tanah-liat-nusantara-digelar-di-studio-utama',
                'body' => "Institut Seni dan Budaya Nusantara resmi membuka Simposium Keramik dan Tanah Liat Nusantara 2026 yang berlangsung selama tiga hari di Studio Keramik Kampus Pusat. Acara ini mempertemukan 14 perupa keramik, peneliti material, dan mahasiswa dari berbagai daerah di Asia Tenggara.\n\nDalam pidato pembukaannya, Dekan Fakultas Seni Rupa dan Desain menekankan pentingnya riset lempung lokal yang berkelanjutan. Berbagai wilayah di Nusantara memiliki karakter tanah liat yang unik—mulai dari terakota Trowulan hingga gerabah Bayat—yang perlu didokumentasikan secara ilmiah sekaligus diolah menjadi karya kontemporer.\n\nSelain sesi diskusi panel, simposium ini juga membuka akses publik untuk menyaksikan uji pembakaran tungku kayu serta pameran pendamping \"Jejak Terakota: Dialog Tanah & Api\" di Galeri Pamer Utama hingga pertengahan Januari 2027.",
                'image_path' => 'images/berita_simposium.jpg',
                'published_at' => '2026-12-18 09:00:00',
            ],
            [
                'title' => 'Hibah Riset Digitalisasi Motif Tenun Ikat Timur',
                'slug' => 'hibah-riset-digitalisasi-motif-tenun-ikat-timor',
                'body' => "Laboratorium Kriya meluncurkan katalog terbuka 120 pola tenun pewarna alam hasil dokumentasi lapangan bersama komunitas penenun di Nusa Tenggara Timur.\n\nProgram digitalisasi ini bertujuan menjaga keberlanjutan arsip motif tradisional sekaligus membuka akses belajar bagi peneliti, desainer tekstil, dan generasi muda.",
                'image_path' => 'images/karya_tenun_ikat.jpg',
                'published_at' => '2026-12-04 10:00:00',
            ],
            [
                'title' => 'Mahasiswa Kriya Raih Penghargaan Instalasi Bambu',
                'slug' => 'mahasiswa-kriya-raih-penghargaan-instalasi-bambu',
                'body' => "Karya kolaboratif \"Anyam Cahaya\" terpilih mewakili Indonesia di pameran desain regional setelah melalui seleksi kuratorial yang diikuti lebih dari 80 perguruan tinggi seni.\n\nKarya ini memadukan konstruksi bambu apus tradisional dengan tata cahaya hemat energi yang dirancang secara lintas disiplin bersama mahasiswa Desain Komunikasi Visual.",
                'image_path' => 'images/karya_instalasi_bambu.jpg',
                'published_at' => '2026-12-02 14:00:00',
            ],
            [
                'title' => 'Sayap Timur Galeri Utama Dibuka untuk Kunjungan Sekolah',
                'slug' => 'sayap-timur-galeri-utama-dibuka-untuk-kunjungan-sekolah',
                'body' => "Program tur edukasi gratis tersedia setiap Selasa hingga Jumat dengan pendampingan kurator muda Institut Seni dan Budaya Nusantara.\n\nSekolah dan komunitas dapat menjadwalkan kunjungan rombongan untuk mengenal koleksi patung terakota, lukisan kontemporer, dan arsip kriya Nusantara secara langsung.",
                'image_path' => 'images/hero_gallery.jpg',
                'published_at' => '2026-12-01 08:30:00',
            ],
        ];

        foreach ($articles as $article) {
            News::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article,
            );
        }
    }
}
