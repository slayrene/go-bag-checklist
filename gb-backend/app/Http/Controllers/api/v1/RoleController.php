<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    protected final $roleService;

    // DEPENDENCY INJECTION
    public function __construct(RoleService $service) {
        $this->roleService = $service;
    } 

    // ACCEPT REQUEST TO GET ALL ROLES
    public function index() {
        $roles = $this->roleService->index();

        return response()->json([
            'success' => true,
            'roles'   => $roles
        ]);
    }

    // ACCEPT REQUEST TO GET ALL PERMISSIONS
    public function permissions() {
        $permissions = Permission::query()
                                ->select(['id', 'name'])
                                ->orderBy('name')
                                ->get();

        return response()->json([
            'success' => true,
            'permissions' => $permissions,
        ]);
    }

    // ACCEPT REQUEST TO GET SINGLE ROLE
    public function show($id) {
        $role = $this->roleService->show($id);

        return response()->json([
            'success' => true,
            'role'    => $role
        ]);
    }

    // ACCEPT REQUEST TO STORE ROLE
    public function store(RoleRequest $request) {
        $this->roleService->store($request);

        return response()->json([
            'success' => true,
            'message' => 'Role Created Successfully'
        ], 201);
    }

    // ACCEPT REQUEST TO UPDATE ROLE
    public function update($id, RoleRequest $request) {
        $this->roleService->update($id, $request);

        return response()->json([
            'success' => true,
            'message' => 'Role Updated Successfully'
        ]);
    }

    // ACCEPT REQUEST TO DELETE ROLE
    public function destroy($id) {
        $this->roleService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Role Deleted Successfully'
        ]);
    }
}
