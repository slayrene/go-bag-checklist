<?php

namespace App\Impl;

use App\DTOs\PositionDTO;
use App\Models\Position;
use App\Services\PositionService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class PositionImpl implements PositionService
{
	public function index(string $search, int $entries): LengthAwarePaginator
	{
		return Position::when($search, fn($query) => $query->whereFullText(
			'name', $search . '*', ['mode' => 'boolean']
		))
		->orderByDesc('created_at')
		->paginate($entries, ['id', 'name', 'created_at'])
		->through(fn (Position $position) => $this->convertToDTO($position));
	}

	public function show($id): array
	{
		$position = Position::select('id', 'name')->findOrFail($id);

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

	private function convertToDTO(Position $position)
	{
		return [
			'id' => $position->id,
			'name' => $position->name,
			'created_at' => $position->created_at,
		];
	}
}
