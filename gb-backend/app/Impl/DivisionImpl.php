<?php

namespace App\Impl;

use App\DTOs\DivisionDTO;
use App\Models\Division;
use App\Services\DivisionService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class DivisionImpl implements DivisionService
{
	public function index(): array
	{
		return Division::with('representative')->orderBy('name')->get()->toArray();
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
}
