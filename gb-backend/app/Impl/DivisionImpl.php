<?php

namespace App\Impl;

use App\DTOs\DivisionDTO;
use App\Models\Division;
use App\Services\DivisionService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class DivisionImpl implements DivisionService
{
	public function index(string $search, int $entries): LengthAwarePaginator
	{
		return Division::with('representative')
			->orderBy('name')
			->when($search, fn($query) => $query->whereFullText(
				['code', 'name'], $search . '*', ['mode' => 'boolean']
			))
			->paginate($entries, [
				'id',
				'code',
				'name',
				'user_id',
				'created_at'
			])
			->through(fn (Division $division) => $this->convertToDTO($division));
	}

	public function show($id): array
	{
		$division = Division::with('representative')->findOrFail($id);

		return $division->toArray();
	}

	public function store(FormRequest $request): void
	{
		$dto = DivisionDTO::fromRequest($request->validated());

		DB::transaction(function () use ($dto) {
			Division::create($dto->toArray());
		});
	}

	public function update(FormRequest $request, $id): void
	{
		$dto = DivisionDTO::fromRequest($request->validated());

		DB::transaction(function () use ($dto, $id) {
			$division = Division::findOrFail($id);
			$division->update($dto->toArray());
		});
	}

	public function delete($id): void
	{
		DB::transaction(function () use ($id) {
			Division::findOrFail($id)->delete();
		});
	}

	private function convertToDTO(Division $division): array
	{
		return [
			'id' => $division->id,
			'code' => $division->code,
			'name' => $division->name,
			'representative' => $division->representative ? [
				'id' => $division->representative->id,
				'name' => $division->representative->name,
			] : null,
			'created_at' => $division->created_at,
		];
	}
}
