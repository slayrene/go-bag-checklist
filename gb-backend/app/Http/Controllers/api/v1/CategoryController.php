<?php

namespace App\Http\Controllers\api\v1;

use App\DTOs\CategoryDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected final $categoryService;

	public function __construct(CategoryService $service)
	{
        $this->categoryService = $service;
	}

	public function index(Request $request)
	{
		$search  = trim($request->string('search') ?? '');
        $entries = $request->integer('entries') ?? 10;

        $categories = $this->categoryService->index($search, $entries);

        return response()->json([
            'success'    => true,
            'categories' => $categories
        ]);
	}

	public function withItems(Request $request)
	{
		$search  = trim($request->string('search') ?? '');
        $entries = $request->integer('entries') ?? 10;

        $categories = $this->categoryService->withItems($search, $entries);

        return response()->json([
            'success'    => true,
            'categories' => $categories
        ]);
	}

	public function store(CategoryRequest $request)
	{
		$this->categoryService->store($request);

		return response()->json([
			'success' => true,
			'message' => 'Category created successfully'
		], 201);
	}

	public function show(int $id)
	{
		$category = $this->categoryService->show($id);

		return response()->json([
			'success' => true,
			'category' => $category
		]);
	}

	public function update(CategoryRequest $request, int $id)
	{
		$this->categoryService->update($request, $id);

		return response()->json([
			'success' => true,
			'message' => 'Category updated successfully'
		]);
	}

	public function destroy(int $id)
	{
		$result = $this->categoryService->delete($id);

		return response()->json([
			'success' => true,
			'message' => 'Category deleted successfully'
		]);
	}
}
