<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Division;
use App\Models\Gobag;
use App\Models\Item;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Category::factory()->count(5)->create();
        Division::factory()->count(3)->create();
        Semester::factory()->count(2)->create();
        Item::factory()->count(10)->create();
        Gobag::factory()->count(5)->create();

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
