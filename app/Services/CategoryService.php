<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryService
{
    public function getAllCategoriesWithCountPost(): Collection;

    public function createCategory(array $data): Category;

    public function getCategoryWithPostCount(Category $category): Category;

    public function updateCategory(Category $category, array $data): Category;

    public function deleteCategory(Category $category): bool;
}
