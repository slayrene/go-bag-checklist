<?php

namespace App\Impl;

use App\DTOs\PositionDTO;
use App\Models\Position;
use App\Services\PositionService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class PositionImpl implements PositionService
{
	public function index(): array
	{
		return Position::select('id', 'name', 'created_at')
			->orderByDesc('created_at')
			->get()
			->toArray();
	}

	public function show($id): array
	{
		$position = Position::findOrFail($id);

		return $position->toArray();
	}

	public function store(FormRequest $request): void
	{
		$dto = PositionDTO::fromRequest($request->validated());

		DB::transaction(function () use ($dto) {
			Position::create($dto->toArray());
		});
	}

	public function update(FormRequest $request, $id): void
	{
		$dto = PositionDTO::fromRequest($request->validated());

		DB::transaction(function () use ($dto, $id) {
			$position = Position::findOrFail($id);
			$position->update($dto->toArray());
		});
	}

	public function delete($id): void
	{
		DB::transaction(function () use ($id) {
			Position::findOrFail($id)->delete();
		});
	}
}
