<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryCreateRequest;
use App\Http\Resources\Categories\CategoryCollection;
use App\Http\Resources\Categories\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryUpdateRequest;

class CategoryController extends Controller
{
    use \App\Traits\IsNullValidation;

    public function __construct(private CategoryService $categoryService)
    {
        // 
    }
    
    public function index(): CategoryCollection|JsonResponse
    {
        $data = $this->categoryService->getAllCategories();
        return new CategoryCollection($data)->response();
    }
    
    public function show(Category $category): JsonResponse|CategoryResource
    {
        $category = $this->categoryService->showCategory($category);

        $this->isNullValidation($category);

        return new CategoryResource($category)->response()->setStatusCode(200);
    }

    public function create(CategoryCreateRequest $request): JsonResponse
    {
        $data = $this->categoryService->createCategory($request->validated());   
        return new CategoryResource($data)->response()->setStatusCode(201);
    }

    public function update(CategoryUpdateRequest $request, Category $category): JsonResponse
    {
        $this->isNullValidation($category);

        $data = $this->categoryService->updateCategory($category, $request->validated());
        return new CategoryResource($data)->response()->setStatusCode(200);
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->isNullValidation($category);

        $this->categoryService->deleteCategory($category);
        return response()->json(['message' => 'Category deleted successfully'], 200);
    }


}
