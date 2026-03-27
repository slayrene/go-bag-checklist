<?php

namespace App\Http\Controllers\api\v1;

use App\DTOs\CategoryDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    protected final $categoryService;

	public function __construct(CategoryService $service)
	{
        $this->categoryService = $service;
	}

	public function index()
	{
        $categories = $this->categoryService->index();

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

	public function show(string $id)
	{
		$category = $this->categoryService->show($id);

		return response()->json([
			'success' => true,
			'category' => $category
		]);
	}

	public function update(CategoryRequest $request, string $id)
	{
		$this->categoryService->update($request, $id);

		return response()->json([
			'success' => true,
			'message' => 'Category updated successfully'
		]);
	}

	public function destroy(string $id)
	{
		$result = $this->categoryService->delete($id);

		return response()->json([
			'success' => true,
			'message' => 'Category deleted successfully'
		]);
	}
}
