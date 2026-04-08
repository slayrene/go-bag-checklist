<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $personnel = Role::create([
            'name'       => 'Personnel',
            'guard_name' => 'api'
        ]);

        $divisionRepresentative = Role::create([
            'name'       => 'Division Rep.',
            'guard_name' => 'api'
        ]);

        $superAdmin = Role::create([
            'name'       => 'Super Admin',
            'guard_name' => 'api'
        ]);

        $personnel->givePermissionTo(['browse', 'read']);
        $divisionRepresentative->givePermissionTo(['browse', 'read', 'edit', 'delete']);
        $superAdmin->givePermissionTo(Permission::all());
    }
}
