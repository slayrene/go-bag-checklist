<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SemesterRequest;
use App\Services\SemesterService;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    protected final $semesterService;

    public function __construct(SemesterService $service)
    {
        $this->semesterService = $service;
    }

    public function index(Request $request)
    {
        $search  = $request->string('search') ?? '';
        $entries = $request->integer('entries') ?? 10;

        $semesters = $this->semesterService->index($search, $entries);

        return response()->json([
            'success' => true,
            'semesters' => $semesters,
        ]);
    }

    public function store(SemesterRequest $request)
    {
        $this->semesterService->store($request);

        return response()->json([
            'success' => true,
            'message' => 'Semester created successfully',
        ], 201);
    }

    public function show(int $id)
    {
        $semester = $this->semesterService->show($id);

        return response()->json([
            'success' => true,
            'semester' => $semester,
        ]);
    }

    public function update(SemesterRequest $request, int $id)
    {
        $this->semesterService->update($request, $id);

        return response()->json([
            'success' => true,
            'message' => 'Semester updated successfully',
        ]);
    }

    public function destroy(int $id)
    {
        $this->semesterService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Semester deleted successfully',
        ]);
    }
}
