<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemRequest;
use App\Services\ItemService;

class ItemController extends Controller
{
    protected final $itemService;

    public function __construct(ItemService $service)
    {
        $this->itemService = $service;
    }

    public function index()
    {
        $items = $this->itemService->index();

        return response()->json([
            'success' => true,
            'items' => $items,
        ]);
    }

    public function store(ItemRequest $request)
    {
        $this->itemService->store($request);

        return response()->json([
            'success' => true,
            'message' => 'Item created successfully',
        ], 201);
    }

    public function show(string $id)
    {
        $item = $this->itemService->show($id);

        return response()->json([
            'success' => true,
            'item' => $item,
        ]);
    }

    public function update(ItemRequest $request, string $id)
    {
        $this->itemService->update($request, $id);

        return response()->json([
            'success' => true,
            'message' => 'Item updated successfully',
        ]);
    }

    public function destroy(string $id)
    {
        $this->itemService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Item deleted successfully',
        ]);
    }
}
