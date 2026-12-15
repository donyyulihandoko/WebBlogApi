<?php

namespace App\Repositories\Impl;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;
use Override;

class CategoryRepositoryImpl implements CategoryRepository
{
    #[Override]
    public function getCategories()
    {
        return Category::withCount('posts')->get();
    }

    #[Override]
    public function create(array $data): Category
    {
        return Category::query()
            ->create($data);
    }

    #[Override]
    public function getCategory(Category $category): Category
    {
        return $category->loadCount('posts');
    }


    #[Override]
    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category->fresh();
    }

    #[Override]
    public function delete(Category $category): bool
    {
        return $category->delete();
    }
}
