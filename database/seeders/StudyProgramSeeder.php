<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Seed the study_programs table with sample data from design/.
     */
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Seni Rupa Murni',
                'degree' => 'Program Sarjana (S1)',
                'description' => 'Lukis, patung, seni grafis, dan instalasi ruang.',
            ],
            [
                'name' => 'Kriya Nusantara',
                'degree' => 'Program Sarjana (S1)',
                'description' => 'Tekstil batik-tenun, keramik terakota, logam, dan kayu.',
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'degree' => 'Program Sarjana (S1)',
                'description' => 'Tipografi editorial, ilustrasi buku, dan media pameran.',
            ],
            [
                'name' => 'Seni Pertunjukan',
                'degree' => 'Sarjana (S1) & Magister (S2)',
                'description' => 'Tari tradisional-kontemporer, karawitan, dan tata panggung.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['name' => $program['name']],
                $program,
            );
        }
    }
}
