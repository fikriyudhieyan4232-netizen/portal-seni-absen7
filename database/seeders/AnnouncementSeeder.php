<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Seed the announcements table with sample data from design/.
     */
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Jadwal Uji Portofolio Tahun 2027',
                'body' => 'Penerimaan Mahasiswa Baru — Batas Unggah: 31 Januari 2027. Calon mahasiswa wajib mengunggah minimal 5 karya asli sesuai program studi pilihan.',
                'published_at' => '2026-12-20 08:00:00',
            ],
            [
                'title' => 'Beasiswa Residensi Studio Seniman Muda Nusantara',
                'body' => 'Beasiswa — Dibuka hingga 15 Februari 2027. Program residensi tiga bulan mencakup akses penuh studio, material riset, dan pameran akhir.',
                'published_at' => '2026-12-16 09:00:00',
            ],
            [
                'title' => 'Jam Kunjungan Umum Galeri Utama Selama Pameran',
                'body' => 'Layanan Galeri — Selasa–Minggu, 09.00–17.00 WIB. Senin dan Hari Libur Nasional tutup. Kunjungan tidak dipungut biaya.',
                'published_at' => '2026-12-10 08:00:00',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::query()->updateOrCreate(
                ['title' => $announcement['title']],
                $announcement,
            );
        }
    }
}
