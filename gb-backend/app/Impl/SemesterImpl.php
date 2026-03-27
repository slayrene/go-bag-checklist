<?php

namespace App\Impl;

use App\DTOs\SemesterDTO;
use App\Models\Semester;
use App\Services\SemesterService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class SemesterImpl implements SemesterService
{
	public function index(): array
	{
		return Semester::orderByDesc('year')
                        ->orderBy('name')
                        ->get()
                        ->toArray();
	}

	public function show($id): array
	{
		$semester = Semester::findOrFail($id);

		return $semester->toArray();
	}

	public function store(FormRequest $request): void
	{
		$dto = SemesterDTO::fromRequest($request->validated());

		DB::transaction(function () use ($dto) {
			Semester::create($dto->toArray());
		});
	}

	public function update(FormRequest $request, $id): void
	{
		$dto = SemesterDTO::fromRequest($request->validated());

		DB::transaction(function () use ($dto, $id) {
			$semester = Semester::findOrFail($id);
			$semester->update($dto->toArray());
		});
	}

	public function delete($id): void
	{
		DB::transaction(function () use ($id) {
			Semester::findOrFail($id)->delete();
		});
	}
}
