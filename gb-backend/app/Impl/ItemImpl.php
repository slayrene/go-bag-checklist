<?php


namespace App\Impl;

use App\DTOs\ItemDTO;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class ItemImpl implements ItemService
{
    public function index(string $search, int $entries): LengthAwarePaginator
    {
        return Item::with('category')
            ->select('id', 'name', 'category_id', 'created_at')
            ->orderBy('name')
            ->paginate(10)
            ->through(fn (Item $item) => $this->convertToDTO($item));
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
            Item::findOrFail($id, ['id'])->delete();
        });
    }

    private function convertToDTO(Item $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name,
            'category' => $item->category ? [
                'id' => $item->category->id,
                'name' => $item->category->name,
            ] : null,
            'created_at' => $item->created_at,
        ];
    }
}