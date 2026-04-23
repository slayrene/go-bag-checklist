<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * GET ALL PERMISSIONS
     */
    public function index()
    {
        $permissions = Permission::select('id', 'name', 'description')->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'permissions' => $permissions
        ]);
    }
}
