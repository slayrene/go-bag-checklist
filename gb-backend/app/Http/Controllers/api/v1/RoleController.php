<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    protected final $roleService;

    // DEPENDENCY INJECTION
    public function __construct(RoleService $service) {
        $this->roleService = $service;
    } 

    // ACCEPT REQUEST TO GET ALL ROLES
    public function index(Request $request) {
        $search  = trim($request->string('search') ?? '');
        $entries = $request->integer('entries', 10);

        $roles = $this->roleService->index($search, $entries);

        return response()->json([
            'success' => true,
            'roles'   => $roles
        ]);
    }

    // ACCEPT REQUEST TO GET SINGLE ROLE
    public function show(int $id) {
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
    public function destroy(int $id) {
        $this->roleService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Role Deleted Successfully'
        ]);
    }
}
