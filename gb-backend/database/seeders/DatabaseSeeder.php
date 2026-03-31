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
        Category::factory()->create(['name' => 'Supplies']);
        Category::factory()->create(['name' => 'Consumables']);
        Category::factory()->create(['name' => 'Personnel-Provided Items']);

        Semester::factory()->count(2)->create();
        Gobag::factory()->count(5)->create();

        $this->call(ItemSeeder::class);
        $this->call(DivisionSeeder::class);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
