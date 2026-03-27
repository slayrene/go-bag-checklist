<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\DivisionRequest;
use App\Services\DivisionService;

class DivisionController extends Controller
{
    protected final $divisionService;

    public function __construct(DivisionService $service)
    {
        $this->divisionService = $service;
    }

    public function index()
    {
        $divisions = $this->divisionService->index();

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

    public function show(string $id)
    {
        $division = $this->divisionService->show($id);

        return response()->json([
            'success' => true,
            'division' => $division,
        ]);
    }

    public function update(DivisionRequest $request, string $id)
    {
        $this->divisionService->update($request, $id);

        return response()->json([
            'success' => true,
            'message' => 'Division updated successfully',
        ]);
    }

    public function destroy(string $id)
    {
        $this->divisionService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Division deleted successfully',
        ]);
    }
}
