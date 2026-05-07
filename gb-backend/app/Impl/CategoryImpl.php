<?php


namespace App\Impl;


use App\DTOs\CategoryDTO;
use App\Services\CategoryService;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class CategoryImpl implements CategoryService
{
    public function index(string $search = '', int $entries = 10): LengthAwarePaginator
    {
        return Category::when($search, fn($query) => $query->whereFullText(
            'name', $search . '*', ['mode' => 'boolean']
        ))
        ->with(['items' => fn($query) => $query->where('name', 'like', "%$search%")])
        ->orderBy('name')
        ->paginate($entries, ['id', 'name', 'created_at'])
        ->through(fn (Category $category) => $this->convertToDTO($category));
    }

    public function getAll(string $search = '', int $entries = 10): array
    {
        return Category::when($search !== '', function ($q) use ($search) {
            $q->whereRelation('items', fn($q2) => $q2->whereFullText('name', $search . '*', ['mode' => 'boolean']))
            ->with(['items' => fn($q2) => $q2->whereFullText('name', $search . '*', ['mode' => 'boolean'])]);
        }, function ($q) {
            $q->with('items');
        })
        ->select('id', 'name', 'created_at')
        ->orderBy('name')
        ->paginate($entries)
        ->through(fn (Category $category) => $this->convertToDTO($category));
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

    private function convertToDTO(Category $category)
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'created_at' => $category->created_at,
            'items' => $category->items ?? [],
        ];
    }
}

