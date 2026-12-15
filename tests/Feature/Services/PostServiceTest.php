<?php

use Laravel\Sanctum\Sanctum;

test('test service container not null', function(){
    $postRepository = app(\App\Repositories\PostRepository::class);
    $this->assertNotNull($postRepository);
});

test('test get all posts', function(){
    $postRepository = app(\App\Repositories\PostRepository::class);
    $posts = $postRepository->getPosts();
    $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $posts);
});

test('test create post', function(){
    $postRepository = app(\App\Repositories\PostRepository::class);
    $user = \App\Models\User::factory()->create();
    Sanctum::actingAs($user, ['*']);
    $data = [
        'title' => 'Test Post',
        'body' => 'This is a test post.',
        'category_id' => \App\Models\Category::factory()->create()->id,
        'cover_image' => null,
    ];

    $post = $postRepository->create($data);

    $this->assertInstanceOf(\App\Models\Post::class, $post);
    $this->assertEquals($data['title'], $post->title);
    $this->assertEquals($data['body'], $post->body);
});

test('test get post', function(){
    $postRepository = app(\App\Repositories\PostRepository::class);
    $post = \App\Models\Post::factory()->create();

    $retrievedPost = $postRepository->getPost($post);

    $this->assertInstanceOf(\App\Models\Post::class, $retrievedPost);
    $this->assertEquals($post->id, $retrievedPost->id);
});

test('test update post', function(){
    $postRepository = app(\App\Repositories\PostRepository::class);
    $post = \App\Models\Post::factory()->create();

    $data = [
        'title' => 'Updated Post',
        'body' => 'This is an updated post.',
        'category_id' => \App\Models\Category::factory()->create()->id,
        'cover_image' => null,
    ];

    $updatedPost = $postRepository->update($post, $data);

    $this->assertInstanceOf(\App\Models\Post::class, $updatedPost);
    $this->assertEquals($data['title'], $updatedPost->title);
    $this->assertEquals($data['body'], $updatedPost->body);
}); 

test('test delete post', function(){
    $postRepository = app(\App\Repositories\PostRepository::class);
    $post = \App\Models\Post::factory()->create();

     $deleted = $postRepository->delete($post);

    $this->assertTrue($deleted);
});
