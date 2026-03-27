<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            ['code' => 'ITMU', 'name' => 'Information Technology Management Unit'],
            ['code' => 'PCMD', 'name' => 'Policy Coordination and Monitoring Division'],
            ['code' => 'HRMU', 'name' => 'Human Resources Management Unit'],
            ['code' => 'FAD', 'name' => 'Financial Accounting Division'],
        ];

        foreach ($divisions as $division) {
            Division::create($division);
        }
    }
}
