<?php


namespace App\Impl;

use App\DTOs\ItemDTO;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class ItemImpl implements ItemService
{
    public function index(): array
    {
        return Item::with('category')->orderBy('name')->get()->toArray();
    }

    public function show($id): array
    {
        $item = Item::with('category')->findOrFail($id);

        return $item->toArray();
    }

    public function store(FormRequest $request): void
    {
        $dto = ItemDTO::fromRequest($request->validated());

        DB::transaction(function () use ($dto) {
            Item::create($dto->toArray());
        });
    }

    public function update(FormRequest $request, $id): void
    {
        $dto = ItemDTO::fromRequest($request->validated());

        DB::transaction(function () use ($dto, $id) {
            $item = Item::findOrFail($id);
            $item->update($dto->toArray());
        });
    }

    public function delete($id): void
    {
        DB::transaction(function () use ($id) {
            Item::findOrFail($id)->delete();
        });
    }
}