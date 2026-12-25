<?php

namespace Database\Seeders;

use App\Models\JobOpening;
use Illuminate\Database\Seeder;

/**
 * SAMPLE DATA ONLY. Replace these with Black Gold's real, current openings
 * (or manage them from an admin panel) before going live.
 */
class JobOpeningSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            ['title' => 'Derrickman', 'trade' => 'Drilling', 'country' => 'Qatar', 'industry' => 'Drilling & Workover', 'vacancies' => 10],
            ['title' => 'Floorman / Roughneck', 'trade' => 'Drilling', 'country' => 'Iraq', 'industry' => 'Drilling & Workover', 'vacancies' => 20],
            ['title' => 'HSE Officer (NEBOSH)', 'trade' => 'HSE', 'country' => 'Qatar', 'industry' => 'Production', 'vacancies' => 4],
            ['title' => 'Instrument Technician', 'trade' => 'Instrumentation', 'country' => 'Libya', 'industry' => 'Production', 'vacancies' => 6],
            ['title' => 'Coded Welder (6G)', 'trade' => 'Welding', 'country' => 'Qatar', 'industry' => 'Construction', 'vacancies' => 15],
            ['title' => 'Crane Operator', 'trade' => 'Lifting', 'country' => 'Iraq', 'industry' => 'Offshore', 'vacancies' => 3],
        ];

        foreach ($jobs as $job) {
            JobOpening::updateOrCreate(
                ['title' => $job['title'], 'country' => $job['country']],
                $job + ['closing_date' => now()->addDays(30), 'is_active' => true],
            );
        }
    }
}
