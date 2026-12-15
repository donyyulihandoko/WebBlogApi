<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\Posts\PostCollection;
use App\Http\Resources\Posts\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{

    public function __construct(private PostService $postService)
    {
        // 
    }
    
    public function index(): JsonResponse
    {
        $posts = $this->postService->getAllPosts();
        return (new PostCollection($posts))->response()->setStatusCode(200);
       
    }

    
    public function store(StorePostRequest $request): JsonResponse
    {
        $store = $this->postService->createPost($request->validated());
        return response()->json([
            'message' => 'Post created successfully',
            'post' => new PostResource($store)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): JsonResponse
    {
        $post = $this->postService->getOnePost($post);
        return response()->json([
            'message' => 'Post retrieved successfully',
            'post' => new PostResource($post)
        ], 200);
    }

   
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $update = $this->postService->updatePost($post, $request->validated());
        return response()->json([
            'message' => 'Post updated successfully',
            'post' => new PostResource($update)
        ], 200);
    }

    
    public function destroy(Post $post): JsonResponse
    {
        $this->postService->deletePost($post);
        return response()->json([
            'message' => 'Post deleted successfully'
        ]);
    }
}
