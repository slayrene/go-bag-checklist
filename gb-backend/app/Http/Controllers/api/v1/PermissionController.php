<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * GET ALL PERMISSIONS
     */
    public function index(Request $request)
    {
        $search  = trim($request->string('search') ?? '');
        $entries = $request->integer('entries', 10);

        $permissions = Permission::when($search, fn($query) => 
            $query->whereFulltext(['name', 'description'], $search . '*', ['mode' => 'boolean'])
        )
        ->orderBy('name')
        ->paginate($entries, [
            'id',
            'name',
            'description'
        ]);

        return response()->json([
            'success' => true,
            'permissions' => $permissions
        ]);
    }
}
