<?php

namespace App\Repositories;

use App\Models\Category;

interface CategoryRepository
{
    public function getCategories();

    public function create(array $data):Category;

    public  function getCategory(Category $category): Category;

    public function update(Category $category, array $data): Category;

    public function delete(Category $category);
}
