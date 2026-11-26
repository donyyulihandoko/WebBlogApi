<?php

namespace App\Repositories;

use App\Models\Category;

interface CategoryRepository
{
    public function getCategories();

    public function create(array $data);

    public function get(Category $category);

    public function update(Category $category, array $data);

    public function delete(Category $category);
}
