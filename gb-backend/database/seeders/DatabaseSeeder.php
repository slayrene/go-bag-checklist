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

        // CREATE PERMISSIONS
        collect([
            'browse'      => 'Ability to view the list of resources.',
            'read'        => 'Ability to view detailed information of a specific resource.',
            'edit'        => 'Ability to modify existing records.',
            'add'         => 'Ability to create new records in the system.',
            'delete'      => 'Ability to remove records from the database.',
        ])->each(function ($value, $key) {
            Permission::create([
                'name'        => $key,
                'description' => $value,
                'guard_name'  => 'api'
            ]);
        });

        // CREATE ROLE
        $divisionRepresentative = Role::create([
            'name'       => 'Division Rep.',
            'guard_name' => 'api'
        ]);

        /**
         * ASSIGN PERMISSION
         * TO A ROLE
         */ 
        $divisionRepresentative->givePermissionTo(Permission::all());
    }
}
