<?php

namespace Database\Seeders;

use App\Models\OffenseMatrix;
use Illuminate\Database\Seeder;

class OffenseMatrixSeeder extends Seeder
{
    public function run(): void
    {
        $matrices = [
            ['category' => 'Academic', 'type' => 'Minor', 'offense_number' => '1st', 'sanction' => 'Verbal Warning with Counseling'],
            ['category' => 'Academic', 'type' => 'Minor', 'offense_number' => '2nd', 'sanction' => 'Written Warning and Parent Notification'],
            ['category' => 'Academic', 'type' => 'Minor', 'offense_number' => '3rd', 'sanction' => 'Community Service (4 Hours)'],
            ['category' => 'Academic', 'type' => 'Minor', 'offense_number' => '4th', 'sanction' => 'Disciplinary Probation'],
            ['category' => 'Academic', 'type' => 'Minor', 'offense_number' => '5th+', 'sanction' => 'Referral to Discipline Committee'],

            ['category' => 'Academic', 'type' => 'Major', 'offense_number' => '1st', 'sanction' => 'Written Reprimand and Zero on Activity'],
            ['category' => 'Academic', 'type' => 'Major', 'offense_number' => '2nd', 'sanction' => 'Suspension (1-3 Days)'],
            ['category' => 'Academic', 'type' => 'Major', 'offense_number' => '3rd', 'sanction' => 'Suspension (5 Days)'],
            ['category' => 'Academic', 'type' => 'Major', 'offense_number' => '4th', 'sanction' => 'Non-readmission Recommendation'],
            ['category' => 'Academic', 'type' => 'Major', 'offense_number' => '5th+', 'sanction' => 'Expulsion (subject to due process)'],

            ['category' => 'College', 'type' => 'Minor', 'offense_number' => '1st', 'sanction' => 'Verbal Warning'],
            ['category' => 'College', 'type' => 'Minor', 'offense_number' => '2nd', 'sanction' => 'Written Warning'],
            ['category' => 'College', 'type' => 'Minor', 'offense_number' => '3rd', 'sanction' => 'Community Service'],
            ['category' => 'College', 'type' => 'Minor', 'offense_number' => '4th', 'sanction' => 'Disciplinary Probation'],
            ['category' => 'College', 'type' => 'Minor', 'offense_number' => '5th+', 'sanction' => 'Referral to Discipline Committee'],

            ['category' => 'College', 'type' => 'Major', 'offense_number' => '1st', 'sanction' => 'Suspension'],
            ['category' => 'College', 'type' => 'Major', 'offense_number' => '2nd', 'sanction' => 'Extended Suspension'],
            ['category' => 'College', 'type' => 'Major', 'offense_number' => '3rd', 'sanction' => 'Final Warning'],
            ['category' => 'College', 'type' => 'Major', 'offense_number' => '4th', 'sanction' => 'Non-readmission'],
            ['category' => 'College', 'type' => 'Major', 'offense_number' => '5th+', 'sanction' => 'Expulsion'],
        ];

        foreach ($matrices as $matrix) {
            OffenseMatrix::create($matrix);
        }
    }
}
