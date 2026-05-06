<?php


namespace App\Http\Controllers\api\v1;


use App\Http\Controllers\Controller;
use App\Http\Requests\GobagRequest;
use App\Http\Requests\ValidateChecklistRequest;
use App\Services\GobagService;
use Illuminate\Http\Request;

class GobagController extends Controller
{
    protected final $gobagService;

    public function __construct(GobagService $service)
    {
        $this->gobagService = $service;
    }

    public function index(Request $request)
    {
        $search  = $request->string('search') ?? '';
        $entries = $request->integer('entries') ?? 10;

        $gobags  = $this->gobagService->index($search, $entries);

        return response()->json([
            'success' => true,
            'gobags' => $gobags
        ]);
    }

    public function validatedGobags()
    {
        $gobags = $this->gobagService->validatedGobags();

        return response()->json([
            'success' => true,
            'gobags' => $gobags
        ]);
    }

    public function getCount()
    {
        $count = $this->gobagService->getCount();

        return response()->json([
            'success' => true,
            'count'   => $count
        ]);
    }

    public function getGobagsCount()
    {
        $count = $this->gobagService->getGobagsCount();

        return response()->json([
            'success' => true,
            'count'   => $count
        ]);
    }

    public function getValidatedCount()
    {
        $count = $this->gobagService->getValidatedCount();

        return response()->json([
            'success' => true,
            'count'   => $count
        ]);
    }

    public function show(string $id)
    {
        $gobag = $this->gobagService->show($id);

        return response()->json([
            'success' => true,
            'gobag' => $gobag
        ]);
    }

    public function userGobags(int $id)
    {
        $gobags = $this->gobagService->userGobags($id);

        return response()->json([
            'success' => true,
            'gobags'  => $gobags
        ]);
    }

    public function store(GobagRequest $request)
    {
        $this->gobagService->store($request);

        return response()->json([
            'success' => true,
            'message' => 'Gobag Successfully Submitted'
        ]);
    }

    public function validateGobag($id, ValidateChecklistRequest $request)
    {
        $status = $this->gobagService->validateGobag($id, $request);

        return response()->json([
            'success' => true,
            'message' => 'Gobag Successfully ' . ucfirst($status)
        ]);
    }

    public function update(GobagRequest $request, string $id)
    {
        $this->gobagService->update($request, $id);

        return response()->json([
            'success' => true,
            'message' => 'Gobag Successfully Updated'
        ]);
    }

    public function delete(int $id)
    {
        $this->gobagService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Gobag deleted successfully'
        ]);
    }
}

