<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Http\Resources\Categories\CategoryCollection;
use App\Http\Resources\Tags\TagCollection;
use App\Http\Resources\Tags\TagResource;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;

class TagController extends Controller
{
    public function __construct(private TagService $tagService)
    {
            // 
    }


    public function index(): JsonResponse
    {
        $tag = $this->tagService->getAllTagsWithCountPost();
        return (new CategoryCollection($tag))->response()->setStatusCode(200);
    }

   
    public function store(StoreTagRequest $request)
    {
        $store = $this->tagService->createTag($request->validated());

        return response()->json([
            'message' => 'Tag created successfully',
            'tag' => new TagResource($store)
        ], 201);
    }

   
    public function show(Tag $tag):JsonResponse
    {
        $tag = $this->tagService->getTagWithCountPost($tag);
        return (new TagResource($tag))->response()->setStatusCode(200);
    }

   
    public function update(UpdateTagRequest $request, Tag $tag)
    {
        $update = $this->tagService->updateTag($tag, $request->validated());

        return response()->json([
            'message' => 'Tag updated successfully',
            'tag' => new TagResource($update)
        ]);
    }

   
    public function destroy(Tag $tag)
    {
        $this->tagService->deleteTag($tag);
        return response()->json([
            'message' => 'Tag deleted successfully'
        ]);
    }
}
