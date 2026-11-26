<?php

test('servce container not null', function () {
   $categoryRepository = app()->make(\App\Repositories\CategoryRepository::class);
   expect($categoryRepository)->not()->toBeNull();
});
