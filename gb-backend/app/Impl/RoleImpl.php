<?php

namespace App\Impl;

use App\DTOs\RoleDTO;
use App\Services\RoleService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleImpl implements RoleService
{
    // FETCH ALL ROLES
    public function index(string $search = '', int $entries = 10): LengthAwarePaginator 
    {
        /**
         * GET 10 ROLES PER PAGE 
         * THEN CONVERT TO DTO
         */ 
        return Role::when($search, fn($query) => $query->whereFullText(
            'name', $search . '*',
            ['mode' => 'boolean']
        ))->paginate($entries, [
            'id',
            'name',
        ])->through(fn($role) => $this->convertToDTO($role));
    }

    // FETCH PERMISSIONS
    public function permissions(): array 
    {
        /**
         * GET ALL PERMISSIONS AND RETURN AS ARRAY
         */
        return Permission::select('id', 'name')->orderBy('name')->get()->toArray();
    }

    // FETCH SINGLE ROLE
    public function show($id): array 
    {
        /**
         * 1. FIND ROLE VIA GIVEN ID
         * 2. GET IF FOUND
         * 3. ABORT REQUEST IF NOT
         */
        $role = Role::findOrFail($id, [
            'id',
            'name',
        ]);

        return $this->convertToDTO($role);
    }

    // STORE ROLE
    public function store($request): void 
    {
        // VALIDATE USER INPUT
        $dto = RoleDTO::formData($request->validated());

        /**
         * 1. START TRANSACTION
         * 2. STORE NEW ROLE TO DB
         */ 
        DB::transaction(function() use($dto) {
            $role = Role::create(['name' => $dto->name]);

            // ASSING PERMISSION TO THE ROLE
            $role->givePermissionTo(Permission::whereIn('id', $dto->permissionId)->get());
        });
    }

    // UPDATE ROLE
    public function update($id, $request): void 
    {
        // VALIDATE USER INPUT
        $dto = RoleDTO::formData($request->validated());

        /**
         * 1. START TRANSACTION
         * 2. GET THE ROLE IF FOUND, ABORT THE 
         *    REQUEST IF NOT
         * 3. UPDATE THE ROLE
         */ 
        DB::transaction(function() use($id, $dto) {
            $role = Role::findOrFail($id, ['id', 'guard_name']);
            $role->update(['name' => $dto->name]);

            // SYNC ROLE AND PERMISSION
            $role->syncPermissions(Permission::whereIn('id', $dto->permissionId)->get());
        });
    }

    // DELETE ROLE
    public function delete($id): void 
    {
        /**
         * 1. START TRANSACTION
         * 2. GET THE ROLE IF FOUND, ABORT THE 
         *    REQUEST IF NOT
         * 3. DELETE THE ROLE
         */ 
        DB::transaction(function() use($id) {
            Role::findOrFail($id, ['id'])->delete();
        });
    }

    // CONVERT ROLE OBJECT TO DTO
    private function convertToDTO(Role $role) {
        return [
            'id'   => $role->id,
            'name' => $role->name,
            'permissions' => $role->permissions->map(fn($permission) => [
                'id'   => $permission->id,
                'name' => $permission->name,
            ])
        ];
    }
}