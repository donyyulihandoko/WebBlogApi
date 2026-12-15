<?php

use App\Services\CategoryService;

test('test service container not null', function(){
    $categoryService = app(CategoryService::class);
    $this->assertNotNull($categoryService);
});

test('test get all categories with count post', function(){
    $categoryService = app(CategoryService::class);
    $categories = $categoryService->getAllCategoriesWithCountPost();
    $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $categories);
});

test('test create category', function(){
    $categoryService = app(CategoryService::class);
    $data = [
        'name' => 'Test Category',
        'slug' => 'test-category',
        'description' => 'This is a test category.',
    ];

    $category = $categoryService->createCategory($data);

    $this->assertInstanceOf(\App\Models\Category::class, $category);
    $this->assertEquals($data['name'], $category->name);
    $this->assertEquals($data['description'], $category->description);
});

test('test get category with post count', function(){
    $categoryService = app(CategoryService::class);
    $category = \App\Models\Category::factory()->create();

    $categoryWithPostCount = $categoryService->getCategoryWithPostCount($category);

    $this->assertInstanceOf(\App\Models\Category::class, $categoryWithPostCount);
    $this->assertEquals(0, $categoryWithPostCount->posts_count);
});

test('test update category', function(){
    $categoryService = app(CategoryService::class);
    $category = \App\Models\Category::factory()->create();

    $data = [
        'name' => 'Updated Category',
        'slug' => 'updated-category',
        'description' => 'This is an updated category.',
    ];

    $updatedCategory = $categoryService->updateCategory($category, $data);

    $this->assertInstanceOf(\App\Models\Category::class, $updatedCategory);
    $this->assertEquals($data['name'], $updatedCategory->name);
    $this->assertEquals($data['description'], $updatedCategory->description);
});

test('test delete category', function(){
    $categoryService = app(CategoryService::class);
    $category = \App\Models\Category::factory()->create();

    $result = $categoryService->deleteCategory($category);

    $this->assertTrue($result);
});
