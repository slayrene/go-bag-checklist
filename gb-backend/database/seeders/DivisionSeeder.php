<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\User;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = User::query()->value('id') ?? User::factory()->create()->id;

        $divisions = [
            ['code' => 'ITDD',      'name' => 'Industrial Technology Development Division (ITDD)'],
            ['code' => 'OED',       'name' => 'Office of the Executive Director'],
            ['code' => 'ODED',      'name' => 'Office of the Deputy Executive Director'],
            ['code' => 'OED-IG',    'name' => 'Office of the Executive Director - Information Group'],
            ['code' => 'EUSTDD',    'name' => 'Energy and Utilities Systems Technology Development Division (EUSTDD)'],
            ['code' => 'ETDD',      'name' => 'Emerging Technology Development Division (ETDD)'],
            ['code' => 'PCMD',      'name' => 'Policy Coordination and Monitoring Division (PCMD)'],
            ['code' => 'HRIDD',     'name' => 'Human Resources and Institution Development Division (HRIDD)'],
            ['code' => 'RITTD',     'name' => 'Research Information and Technology Transfer Division (RITTD)'],
            ['code' => 'FAD',       'name' => 'Finance and Administrative Division (FAD)'],
        ];

        foreach ($divisions as $division) {
            Division::create(array_merge($division, ['user_id' => $userId]));
        }
    }
}
