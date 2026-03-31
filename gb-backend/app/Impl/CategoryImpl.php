<?php


namespace App\Impl;


use App\DTOs\CategoryDTO;
use App\Services\CategoryService;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class CategoryImpl implements CategoryService
{
    public function index(): array
    {
        return Category::with('items')->orderBy('name')->get()->toArray();
    }

    public function show($id): array
    {
        $category = Category::findOrFail($id);

        return $category->toArray();
    }

    public function store(FormRequest $request): void
    {
        $dto = CategoryDTO::fromRequest($request->validated());

        DB::transaction(function () use ($dto) {
            Category::create($dto->toArray());
        });
    }

    public function update(FormRequest $request, $id): void
    {
        $dto = CategoryDTO::fromRequest($request->validated());

        DB::transaction(function () use ($dto, $id) {
            $category = Category::findOrFail($id);
            $category->update($dto->toArray());
        });
    }

    public function delete($id): void
    {
        DB::transaction(function () use ($id) {
            Category::findOrFail($id)->delete();
        });
    }
}

