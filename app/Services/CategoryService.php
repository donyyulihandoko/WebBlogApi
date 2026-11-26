<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryService
{
    public function getAllCategories(): Collection;

    public function createCategory(array $data): Category;

    public function showCategory(Category $category): Category;

    public function updateCategory(Category $category, array $data): bool;

    public function deleteCategory(Category $category): bool;
}
