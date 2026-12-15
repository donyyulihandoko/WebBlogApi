<?php

test('service container not null', function () {
    $repo = app()->make(\App\Services\TagService::class);
    expect($repo)->not()->toBeNull();
});

test('get all tags with count post', function () {
    $repo = app()->make(\App\Services\TagService::class);
    $tags = $repo->getAllTagsWithCountPost();
    expect($tags)->toBeInstanceOf(\Illuminate\Database\Eloquent\Collection::class);
});

test('create tag', function () {
    $repo = app()->make(\App\Services\TagService::class);
    $tag = $repo->createTag([
        'name' => 'Test Tag',
        'slug' => 'test-tag'
    ]);
    expect($tag)->toBeInstanceOf(\App\Models\Tag::class);
});

test('get tag with count post', function () {
    $repo = app()->make(\App\Services\TagService::class);
    $tag = \App\Models\Tag::factory()->create();
    $tagWithCount = $repo->getTagWithCountPost($tag);
    expect($tagWithCount)->toBeInstanceOf(\App\Models\Tag::class);
});

test('update tag', function () {
    $repo = app()->make(\App\Services\TagService::class);
    $tag = \App\Models\Tag::factory()->create();
    $updatedTag = $repo->updateTag($tag, [
        'name' => 'Updated Tag',
        'slug' => 'updated-tag'
    ]);
    expect($updatedTag)->toBeInstanceOf(\App\Models\Tag::class);
});

test('delete tag', function () {
    $repo = app()->make(\App\Services\TagService::class);
    $tag = \App\Models\Tag::factory()->create();
    $deleted = $repo->deleteTag($tag);
    expect($deleted)->toBeTrue();
});