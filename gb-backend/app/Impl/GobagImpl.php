<?php

namespace App\Impl;

use App\DTOs\GobagDTO;
use App\Models\Gobag;
use App\Services\GobagService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class GobagImpl implements GobagService
{
    // RETURNS PAGINATED GOBAG
    public function index()
    {
        return Gobag::paginate(10, [
            'id',
            'user_id',
            'semester_id',
            'created_at'
        ])->through(fn($gobag) => $this->convertToDTO($gobag));
    }

    public function show($id): array
    {
        $gobag = Gobag::with(['user', 'semester', 'items'])->findOrFail($id);

        return $gobag->toArray();
    }

    public function getCount(): int
    {   
        return Gobag::count();
    }

    // STORE GOBAG TO DATABASE
    public function store(FormRequest $request): void
    {
        // CONVERT INPUT REQUEST TO DTO
        $dto = GobagDTO::fromRequest($request->validated());

        // START TRANSACTION
        DB::transaction(function() use($dto) {
            // CREATE GOBAG USING DTO
            $gobag = Gobag::create($dto->toArray());

            // MAP ITEMS BEFORE ATTACHING TO GOBAG
            $items = $this->mapItems($dto);

            // ATTACH ITEMS TO NEWLY CREATED GOBAG
            $gobag->items()->attach($items);
        });
    }

    public function update(FormRequest $request, $id): void
    {
    }

    public function delete($id): void
    {
        DB::transaction(function () use ($id) {
            Gobag::findOrFail($id)->delete();
        });
    }

    // MAP (FLAT) ITEMS, QUANTITY, AND REMARKS
    private function mapItems(GobagDTO $dto) {
        $items = collect($dto->item_id)->mapWithKeys(fn($itemId, $index) => [
            $itemId => [
                'initial'  => $dto->initial[$index],
                'current'  => $dto->current[$index],
                // 'quantity' => $dto->quantity[$index],
                'remarks'  => $dto->remarks[$index] ?? null,
            ]
        ])->toArray();

        return $items;
    }

    // CONVERT GOBAG OBJECT TO DTO
    private function convertToDTO(Gobag $gobag) {
        return [
            'user'         => $gobag->user->only('name'),
            'items'        => $gobag->items->map(fn($item) => [
                'name'     => $item->name,
                'initial'  => $item->pivot->initial,
                'current'  => $item->pivot->current,
                'quantity' => $item->pivot->quantity,
                'remarks'  => $item->pivot->remarks,
            ]),
            'semester'     => $gobag->semester->only('name'),
            'created_at'   => $gobag->created_at,
        ];
    }
}

