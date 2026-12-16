<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Services\CommentService;
use Laravel\Sanctum\Sanctum;

test('test service container not null', function () {
    $commentService = app()->make(CommentService::class);
    expect($commentService)->not()->toBeNull();
});

test('test get comments with post', function () {
    $commentService = app()->make(CommentService::class);
    $post = Post::factory()->create();
    $comments = $commentService->getCommentByPost($post);
    expect($comments)->not()->toBeNull();
});

test('test create comment', function(){
    $service = app(CommentService::class);
    $post = Post::factory()->create();
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $data = [
        'user_id' => $user->id,
        'body' => 'test comment'
    ];
    
    $service->createComment($post, $data);

    $this->assertDatabaseHas('comments', [
        'user_id' => $user->id,
        'body' => 'test comment'
    ]);
});

test('test delete comment', function(){
    $service = app(CommentService::class);
    $comment = Comment::factory()->create();

    $service->deleteComment($comment);

    $this->assertDatabaseMissing('comments', [
        'id' => $comment->id
    ]);
});
