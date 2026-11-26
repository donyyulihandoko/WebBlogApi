<?php

namespace App\Services\Impl;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use App\Services\CategoryService;
use Illuminate\Database\Eloquent\Collection;
use Override;

class CategoryServiceImpl implements CategoryService
{
    
    public function __construct(private CategoryRepository $categoryRepository)
    {
        //
    }

    #[Override]
    public function getAllCategories(): Collection
    {
        return $this->categoryRepository->getCategories();
    }

    #[Override]
    public function createCategory(array $data): Category
    {
        return $this->categoryRepository->create($data);
    }

    #[Override]
    public function showCategory(Category $category): Category
    {
        return $this->categoryRepository->get($category);
    }

    #[Override]
    public function updateCategory(Category $category, array $data): bool
    {
        return $this->categoryRepository->update($category, $data);
    }

    #[Override]
    public function deleteCategory(Category $category): bool
    {
        return $this->categoryRepository->delete($category);
    }
}
