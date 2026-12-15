<?php

test('servce container not null', function () {
   $categoryRepository = app()->make(\App\Repositories\CategoryRepository::class);
   expect($categoryRepository)->not()->toBeNull();
});

test('test get categories', function () {
    $categoryRepository = app()->make(\App\Repositories\CategoryRepository::class);
    $categories = $categoryRepository->getCategories();

    expect($categories)->toBeInstanceOf(\Illuminate\Database\Eloquent\Collection::class);
});

test('test create category', function () {
    $categoryRepository = app()->make(\App\Repositories\CategoryRepository::class);
    $data = [
        'name' => 'Test Category',
        'slug' => 'test-category',
        'description' => 'This is a test category.',
    ];

    $category = $categoryRepository->create($data);

    expect($category)->toBeInstanceOf(\App\Models\Category::class);
    expect($category->name)->toBe($data['name']);
    expect($category->description)->toBe($data['description']);
});

test('test get category with post count', function () {
    $categoryRepository = app()->make(\App\Repositories\CategoryRepository::class);
    $category = \App\Models\Category::factory()->create();

    $categoryWithPostCount = $categoryRepository->getCategory($category);

    expect($categoryWithPostCount)->toBeInstanceOf(\App\Models\Category::class);
    expect($categoryWithPostCount->posts_count)->toBe(0);
});

test('test update category', function () {
    $categoryRepository = app()->make(\App\Repositories\CategoryRepository::class);
    $category = \App\Models\Category::factory()->create();

    $data = [
        'name' => 'Updated Category',
        'slug' => 'updated-category',
        'description' => 'This is an updated category.',
    ];

    $updatedCategory = $categoryRepository->update($category, $data);

    expect($updatedCategory)->toBeInstanceOf(\App\Models\Category::class);
    expect($updatedCategory->name)->toBe($data['name']);
    expect($updatedCategory->description)->toBe($data['description']);
});

test('test delete category', function () {
    $categoryRepository = app()->make(\App\Repositories\CategoryRepository::class);
    $category = \App\Models\Category::factory()->create();

    $result = $categoryRepository->delete($category);

    expect($result)->toBeTrue();
    expect(\App\Models\Category::find($category->id))->toBeNull();
});
