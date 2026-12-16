<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\Comments\CommentsCollection;
use App\Http\Resources\Comments\CommentsResource;
use App\Models\Comment;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(private CommentService $commentService)
    {
        //
    }
    
    public function index(Post $post): JsonResponse
    {
        $comments = $this->commentService->getCommentByPost($post);
        return (new CommentsCollection($comments))->response()->setStatusCode(200);
    }

   
    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        $comment = $this->commentService->createComment($post, $request->validated());

        return response()->json([
            'message' => "Comments created successfully",
            '$comment' => new CommentsResource($comment)
        ], 201);
    }

    public function destroy(Comment $comment)
    {
        $this->commentService->deleteComment($comment);
        return response()->json([
            'message' => 'Comment deleted'
        ], 200);
    }
}
