<?php

namespace App\Services\Impl;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use App\Services\CategoryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Override;
use Illuminate\Http\Exceptions\HttpResponseException;

class CategoryServiceImpl implements CategoryService
{
    
    public function __construct(private CategoryRepository $categoryRepository)
    {
        //
    }

    #[Override]
    public function getAllCategoriesWithCountPost(): Collection
    {
        return $this->categoryRepository->getCategories();
    }

    #[Override]
    public function createCategory(array $data): Category
    {
        $data['slug'] ??= Str::slug($data['name']);
        $category = $this->categoryRepository->create($data);
        return $category->loadCount('posts');
    }

    #[Override]
    public function getCategoryWithPostCount(Category $category): Category
    {
        return $this->categoryRepository->getCategory($category);
    }

    #[Override]
    public function updateCategory(Category $category, array $data): Category
    {
        $data['slug'] ??= Str::slug($data['name']);
        $category = $this->categoryRepository->update($category, $data);
        return $category->loadCount('posts');
    }

    #[Override]
    public function deleteCategory(Category $category): bool
    {
        return $this->categoryRepository->delete($category);
    }

}
