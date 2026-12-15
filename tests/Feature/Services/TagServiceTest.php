<?php

test('service container not null', function () {
    $service = app()->make(\App\Services\TagService::class);
    expect($service)->not()->toBeNull();
});

test('get all tags with count post', function () {
    $service = app()->make(\App\Services\TagService::class);
    $tags = $service->getAllTagsWithCountPost();
    expect($tags)->toBeInstanceOf(\Illuminate\Database\Eloquent\Collection::class);
});

test('create tag', function () {
    $service = app()->make(\App\Services\TagService::class);
    $tag = $service->createTag([
        'name' => 'Test Tag',
        'slug' => 'test-tag'
    ]);
    expect($tag)->toBeInstanceOf(\App\Models\Tag::class);
});

test('get tag with count post', function () {
    $service = app()->make(\App\Services\TagService::class);
    $tag = \App\Models\Tag::factory()->create();
    $tagWithCount = $service->getTagWithCountPost($tag);
    expect($tagWithCount)->toBeInstanceOf(\App\Models\Tag::class);
});

test('update tag', function () {
    $service = app()->make(\App\Services\TagService::class);
    $tag = \App\Models\Tag::factory()->create();
    $updatedTag = $service->updateTag($tag, [
        'name' => 'Updated Tag',
        'slug' => 'updated-tag'
    ]);
    expect($updatedTag)->toBeInstanceOf(\App\Models\Tag::class);
});

test('delete tag', function () {
    $service = app()->make(\App\Services\TagService::class);
    $tag = \App\Models\Tag::factory()->create();
    $deleted = $service->deleteTag($tag);
    expect($deleted)->toBeTrue();
});