<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Division;
use App\Models\Gobag;
use App\Models\Item;
use App\Models\Position;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::factory(3)->create();
        Semester::factory(2)->create();
        Position::factory(7)->create();

        $this->call([
            ItemSeeder::class,
            DivisionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ])->assignRole('Super Admin');
    }
}
