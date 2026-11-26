<?php

namespace App\Repositories\Impl;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;
use Override;

class CategoryRepositoryImpl implements CategoryRepository
{
    #[Override]
    public function getCategories(): Collection
    {
        return Category::all();
    }

    #[Override]
    public function create(array $data): Category
    {
        return Category::query()
            ->create($data);
    }

    #[Override]
    public function get(Category $category): Category
    {
        return $category;
    }

    #[Override]
    public function update(Category $category, array $data): bool
    {
        return $category->update($data);
    }

    #[Override]
    public function delete(Category $category): bool
    {
        return $category->delete();
    }
}
