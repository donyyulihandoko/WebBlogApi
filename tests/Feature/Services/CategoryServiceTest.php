<?php

use App\Services\CategoryService;

test('test service container not null', function(){
    $categoryService = app(CategoryService::class);
    $this->assertNotNull($categoryService);
});