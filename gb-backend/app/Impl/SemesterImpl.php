<?php

namespace App\Impl;

use App\DTOs\SemesterDTO;
use App\Models\Semester;
use App\Services\SemesterService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class SemesterImpl implements SemesterService
{
	public function index(string $search, int $entries): LengthAwarePaginator
	{
		return Semester::when($search, fn($query) => $query->where('name', 'LIKE', '%' . $search . '%'))
			->orderByDesc('year')
			->paginate($entries, ['id', 'name', 'year', 'start_date', 'end_date', 'created_at'])
			->through(fn (Semester $semester) => $this->convertToDTO($semester));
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

	private function convertToDTO(Semester $semester)
	{
		return [
			'id' => $semester->id,
			'name' => $semester->name,
			'year' => $semester->year,
			'start_date' => $semester->start_date,
			'end_date' => $semester->end_date,
			'created_at' => $semester->created_at,
		];
	}
}
