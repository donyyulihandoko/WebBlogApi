<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\Categories\CategoryCollection;
use App\Http\Resources\Categories\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categoryService)
    {
        // 
    }
    
    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getAllCategoriesWithCountPost();
        return (new CategoryCollection($categories))->response()->setStatusCode(200);
    }

    
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $store = $this->categoryService->createCategory($request->validated());
        return response()->json([
            'message' => 'Category created successfully',
            'category' => new CategoryResource($store)
        ], 201);
    }


    public function show(Category $category)
    {
        $category = $this->categoryService->getCategoryWithPostCount($category);
        return (new CategoryResource($category))->response()->setStatusCode(200);
    }

   
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $update = $this->categoryService->updateCategory($category, $request->validated());
        return response()->json([
            'message' => 'Category updated successfully',
            'category' => new CategoryResource($update)
        ], 201);
    }

   
    public function destroy(Category $category)
    {
        $this->categoryService->deleteCategory($category);

        return response()->json([
            'message' => 'Category deleted successfully'
        ], 200);
    }
}
