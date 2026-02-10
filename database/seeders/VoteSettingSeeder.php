<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VoteSetting;

class VoteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VoteSetting::set('vote_start_time', '2026-02-09T10:15:00');
        VoteSetting::set('vote_end_time', '2026-02-10T15:00:00');
    }
}
