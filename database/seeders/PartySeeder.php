<?php

namespace Database\Seeders;

use App\Models\Party;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parties = [
            [
                'name' => 'BNP',
                'name_bn' => 'বাংলাদেশ জাতীয়তাবাদী দল (বিএনপি)',
                'symbol' => 'ধানের শীষ',
                'color' => '#E31837',
                'vote_count' => 0
            ],
            [
                'name' => 'Jamaat-e-Islami',
                'name_bn' => 'বাংলাদেশ জামায়াতে ইসলামী',
                'symbol' => 'দাঁড়িপাল্লা',
                'color' => '#228B22',
                'vote_count' => 0
            ],
        ];

        foreach ($parties as $party) {
            Party::create($party);
        }
    }
}
