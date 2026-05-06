<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\DivisionRequest;
use App\Services\DivisionService;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    protected final $divisionService;

    public function __construct(DivisionService $service)
    {
        $this->divisionService = $service;
    }

    public function index(Request $request)
    {
        $search  = $request->string('search') ?? '';
        $entries = $request->integer('entries') ?? 10;
        
        $divisions = $this->divisionService->index($search, $entries);

        return response()->json([
            'success' => true,
            'divisions' => $divisions,
        ]);
    }

    public function store(DivisionRequest $request)
    {
        $this->divisionService->store($request);

        return response()->json([
            'success' => true,
            'message' => 'Division created successfully',
        ], 201);
    }

    public function show(int $id)
    {
        $division = $this->divisionService->show($id);

        return response()->json([
            'success' => true,
            'division' => $division,
        ]);
    }

    public function update(DivisionRequest $request, int $id)
    {
        $this->divisionService->update($request, $id);

        return response()->json([
            'success' => true,
            'message' => 'Division updated successfully',
        ]);
    }

    public function destroy(int $id)
    {
        $this->divisionService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Division deleted successfully',
        ]);
    }
}
