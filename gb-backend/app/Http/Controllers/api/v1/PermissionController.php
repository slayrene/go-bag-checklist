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
        $permissions = Permission::all();

        return response()->json([
            'success' => true,
            'permissions' => $permissions
        ]);
    }
}
