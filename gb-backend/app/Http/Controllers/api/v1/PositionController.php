<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PositionRequest;
use App\Services\PositionService;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    protected $positionService;

    public function __construct(PositionService $service)
    {
        $this->positionService = $service;
    }

    public function index(Request $request)
    {
        $search  = trim($request->string('search') ?? '');
        $entries = $request->integer('entries', 10);

        $positions = $this->positionService->index($search, $entries);

        return response()->json([
            'success' => true,
            'positions' => $positions
        ]);
    }

    public function show(int $id)
    {
        $position = $this->positionService->show($id);

        return response()->json([
            'success' => true,
            'position' => $position
        ]);
    }

    public function store(PositionRequest $request)
    {
        $this->positionService->store($request);

        return response()->json([
            'success' => true,
            'message' => 'Position created successfully'
        ]);
    }

    public function update(PositionRequest $request, int $id)
    {
        $this->positionService->update($request, $id);

        return response()->json([
            'success' => true,
            'message' => 'Position updated successfully'
        ]);
    }

    public function delete(int $id)
    {
        $this->positionService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Position deleted successfully'
        ]);
    }

    
}
