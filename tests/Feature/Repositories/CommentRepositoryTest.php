<?php

use App\Models\Comment;
use App\Models\Post;
use App\Repositories\CommentRepository;

test('test service container not null', function () {
    $commentRepository = app()->make(\App\Repositories\CommentRepository::class);
    expect($commentRepository)->not()->toBeNull();
});

test('test get comments with post', function () {
    $commentRepository = app()->make(\App\Repositories\CommentRepository::class);
    $post = Post::factory()->create();

    $comments = $commentRepository->getCommentByPost($post);
    expect($comments)->not()->toBeNull();
});

test('create comment', function(){
    $repo = app(CommentRepository::class);

    $post = Post::factory()->create();
    $data = [
        'user_id' => 1,
        'body' => 'test comment'
    ];

    $repo->create($post, $data);

    $this->assertDatabaseHas('comments', [
        'user_id' => 1,
        'body' => 'test comment',
        'post_id' => $post->id
    ]);

});

test('test delete comment', function(){
    $repo = app(CommentRepository::class);
    $comment = Comment::factory()->create();

    $repo->delete($comment);

    $this->assertDatabaseMissing('comments', [
        'id' => $comment->id
    ]);
});