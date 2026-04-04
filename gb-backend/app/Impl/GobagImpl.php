<?php

namespace App\Impl;

use App\DTOs\GobagDTO;
use App\Models\Gobag;
use App\Services\GobagService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class GobagImpl implements GobagService
{
    public function index(): array
    {
        return Gobag::with(['user', 'semester', 'items'])
                    ->get()
                    ->toArray();
    }

    public function show($id): array
    {
        $gobag = Gobag::with(['user', 'semester', 'items'])->findOrFail($id);

        return $gobag->toArray();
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
                'quantity' => $dto->quantity[$index],
                'remarks'  => $dto->remarks[$index] ?? null,
            ]
        ])->toArray();

        return $items;
    }
}

