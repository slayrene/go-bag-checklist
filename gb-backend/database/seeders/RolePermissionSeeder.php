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
            'dashboard'   => 'Access to Dashboard.',
            'pending checklist'   => 'Access to Pending Checklist page.',
            'validated checklist' => 'Access to Validated Checklist page.',
            'reports'       => 'Access to Reports page.',
            'master data'   => 'Access to Master data.',
        ])->each(function ($value, $key) {
            Permission::create([
                'name'        => $key,
                'description' => $value,
                'guard_name'  => 'sanctum'
            ]);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $personnel = Role::create([
            'name'       => 'Personnel',
            'guard_name' => 'sanctum'
        ]);

        $divisionRepresentative = Role::create([
            'name'       => 'Division Rep.',
            'guard_name' => 'sanctum'
        ]);

        $superAdmin = Role::create([
            'name'       => 'Super Admin',
            'guard_name' => 'sanctum'
        ]);

        $personnel->givePermissionTo(['browse', 'read']);
        $divisionRepresentative->givePermissionTo(['browse', 'read', 'edit', 'delete']);
        $superAdmin->givePermissionTo(Permission::all());
    }
}
